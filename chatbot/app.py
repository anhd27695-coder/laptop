from flask import Flask, request, jsonify, Response, stream_with_context
from flask_cors import CORS
from config import init_app_context, DB_CONFIG, client, APP_CONTEXT
from laravel_config import FRONTEND_URL, LARAVEL_APP_URL
import uuid
from collections import deque


from rag_utils import (
    search_with_metadata_filtering,
    search_general_content,
    create_enhanced_context,
    create_general_context,
    get_products_statistics,
    create_enhanced_context_for_order
)
from image_search import (
    search_similar_images,
    create_image_search_context,
    verify_image_match_with_llm
)
from intent_classification import (
    classify_user_intent_with_ai,
    extract_filters_from_query,
    extract_products_data_from_query
)
from review_summary import get_reviews_for_product_from_db, ttl_cache_system
import time
import json
import base64
import requests
from PIL import Image 
from datetime import datetime, timedelta
import io

app = Flask(__name__)
# Cập nhật CORS để hỗ trợ cả Laravel và Frontend
allowed_origins = [
    FRONTEND_URL,
    LARAVEL_APP_URL,
    'http://127.0.0.1:8000',  # Laravel on 127.0.0.1
    'http://localhost:8000',  # Laravel on localhost
    'http://localhost:3000',  # React development
    'http://localhost:5173',  # Vite development
]
CORS(app, origins=allowed_origins)

# Khởi tạo ứng dụng
init_app_context(app)

# Biến toàn cục
answer_cache = {}
embedding_cache = {}

conversation_sessions = {}  # {session_id: {"history": deque, "last_activity": datetime}}
MAX_HISTORY_LENGTH = 20     # Giới hạn số tin nhắn trong lịch sử
SESSION_TIMEOUT = 30 * 60   # 30 phút timeout

index = app.config.get('index')
chunks_data = app.config.get('chunks_data')
embedder = app.config.get('embedder')


# 3. Thêm hàm helper để quản lý session
def get_or_create_session(session_id=None):
    """Lấy hoặc tạo session mới"""
    if not session_id:
        session_id = str(uuid.uuid4())
    
    current_time = datetime.now()
    
    # Làm sạch các session hết hạn
    expired_sessions = []
    for sid, session_data in conversation_sessions.items():
        if (current_time - session_data["last_activity"]).seconds > SESSION_TIMEOUT:
            expired_sessions.append(sid)
    
    for sid in expired_sessions:
        del conversation_sessions[sid]
    
    # Tạo session mới nếu chưa tồn tại
    if session_id not in conversation_sessions:
        conversation_sessions[session_id] = {
            "history": deque(maxlen=MAX_HISTORY_LENGTH),
            "last_activity": current_time
        }
    else:
        conversation_sessions[session_id]["last_activity"] = current_time
    
    return session_id

def add_to_conversation_history(session_id, role, content):
    """Thêm tin nhắn vào lịch sử hội thoại"""
    if session_id in conversation_sessions:
        conversation_sessions[session_id]["history"].append({
            "role": role,
            "content": content,
            "timestamp": datetime.now().isoformat()
        })

def get_conversation_context(session_id, max_messages=10):
    """Lấy ngữ cảnh hội thoại gần đây"""
    if session_id not in conversation_sessions:
        return []
    
    history = list(conversation_sessions[session_id]["history"])
    # Lấy max_messages tin nhắn gần nhất
    recent_history = history[-max_messages:] if len(history) > max_messages else history
    
    # Chuyển đổi format cho OpenAI API
    context_messages = []
    for msg in recent_history:
        context_messages.append({
            "role": msg["role"],
            "content": msg["content"]
        })
    
    return context_messages

@app.route('/ask', methods=['POST'])
def ask():
    print(f"=== NEW REQUEST TO /ask ===")
    print(f"Request content type: {request.content_type}")
    print(f"Request data: {request.get_data()[:200]}...")  # First 200 chars
    print(f"Request JSON: {request.json}")
    print(f"Raw query from JSON: {repr(request.json.get('query') if request.json else 'NO JSON')}")
    # Validation input
    try:
        raw_query = request.json.get('query', '')
        user_query = str(raw_query).strip() if raw_query is not None else ''
        session_id = request.json.get('session_id')
        
        # Kiểm tra query có hợp lệ không
        if not user_query or len(user_query) == 0:
            return Response(
                stream_with_context([
                    "data: " + json.dumps({'error': 'Query không được để trống', 'session_id': session_id}) + "\n\n"
                ]), 
                mimetype='text/event-stream'
            )
            
        if len(user_query) > 2000:  # Giới hạn độ dài query
            user_query = user_query[:2000]
            
    except Exception as e:
        return Response(
            stream_with_context([
                "data: " + json.dumps({'error': f'Invalid request format: {str(e)}'}) + "\n\n"
            ]), 
            mimetype='text/event-stream'
        )
    
    # Tạo hoặc lấy session
    session_id = get_or_create_session(session_id)
    
    # Kiểm tra cache với session_id
    cache_key = f"{session_id}:{user_query}"
    if cache_key in answer_cache:
        def cached_response():
            cached_answer = answer_cache[cache_key]
            words = cached_answer.split(' ')
            for i in range(0, len(words), 2):
                chunk = ' '.join(words[i:i+2])
                if i + 2 < len(words):
                    chunk += ' '
                yield "data: " + json.dumps({
                    'chunk': chunk, 
                    'session_id': session_id
                }) + "\n\n"
                time.sleep(0.05)
            yield "data: [DONE]\n\n"
        
        return Response(cached_response(), mimetype='text/event-stream', 
                       headers={'Cache-Control': 'no-cache', 'Connection': 'keep-alive', 'X-Accel-Buffering': 'no'})
    
    # Lấy ngữ cảnh hội thoại
    conversation_context = get_conversation_context(session_id, max_messages=6)
    print("conversation_context")
    print(conversation_context)
    
    user_intent = classify_user_intent_with_ai(user_query)
    print("User intent: " + user_intent)
    
    try:
        if user_intent == "product_query":
            filters = extract_filters_from_query(user_query, user_intent)
            print("Extracted filters: " + str(filters))
            
            search_results = search_with_metadata_filtering(user_query, top_k=5, filters=filters if filters else None,app=app)
            
            if not search_results:
                search_results = search_with_metadata_filtering(user_query, top_k=5, filters=None,app=app)
            
            context = create_enhanced_context(search_results)
        
        elif user_intent == "buy_intent":
            product_data = extract_products_data_from_query(user_query)
            print("product_data: " + str(product_data))
            product_name = product_data.get("product_name", "").strip()
            filters = {}
            # Xử lý color và size từ variants
            variants_data = product_data.get("variants", {})
            color = variants_data.get("color", "").strip() if variants_data.get("color") else ""
            size = variants_data.get("size", "").strip() if variants_data.get("size") else ""
                
            if product_name:
                filters["product_name"] = [product_name.lower()]
            variants_filter = []
            if color:
                variants_filter.append({"attributeName": "color", "attributeValue": color.lower()})
            if size:
                variants_filter.append({"attributeName": "size", "attributeValue": size.lower()})

            if variants_filter:
                filters["variants"] = variants_filter
                
            print("Filters being passed to search:")
            print(filters)
            print("Type of filters:", type(filters))
            
            search_results = search_with_metadata_filtering(product_name, top_k=5, filters=filters if filters else None,app=app)
            
            print("search")
            print(search_results)
            
            if not search_results:
                search_results = search_with_metadata_filtering(product_name, top_k=5, filters=None,app=app)
            
            if search_results:
                context = create_enhanced_context_for_order(search_results, product_data.get("quantity",1))
            else:
                context = f"""=== KHÔNG TÌM THẤY SẢN PHẨM ===
                Sản phẩm yêu cầu: {product_name}
                Màu sắc: {color if color else "Không xác định"}
                Kích thước: {size if size else "Không xác định"}
                Số lượng: {product_data.get("quantity", 1)}
                
                Trạng thái: Không tìm thấy sản phẩm phù hợp trong kho """

            print("order context")
            print(context)
                
        elif user_intent == "brand_query":
            stats = get_products_statistics(app=app)
            brands = stats.get('brands', {})
            brand_list = list(brands.keys())
            brand_count = len(brand_list)
            
            context = "=== THÔNG TIN THƯƠNG HIỆU ===\n"
            context += "Tổng số thương hiệu: " + str(brand_count) + "\n"
            context += "Danh sách thương hiệu: " + ', '.join(brand_list) + "\n"
            
        else:  # general_query
            search_results = search_general_content(user_query, top_k=3, app=app)
            context = create_general_context(search_results)
        
    except Exception as e:
        print("Search error: " + str(e))
        context = "Xin lỗi, có lỗi xảy ra khi tìm kiếm thông tin."
    
    def generate():
        yield "data: " + json.dumps({'chunk': '', 'session_id': session_id}) + "\n\n"
        time.sleep(0.1)
        
        # Tạo system message với context hiện tại
        if user_intent == "product_query":
            system_content = f"""Bạn là một trợ lý bán hàng chuyên nghiệp của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.
            
            QUAN TRỌNG - XỬ LÝ NGỮ CẢNH:
            - Bạn có thể tham khảo các cuộc hội thoại trước đó để hiểu rõ hơn nhu cầu khách hàng
            - Nếu khách hàng hỏi "còn màu nào khác không?", "giá bao nhiêu?", "có cấu hình khác không?" -> tham khảo sản phẩm đã thảo luận trước đó
            - Nếu khách hàng nói "cái này", "sản phẩm đó", "chiếc laptop trước" -> hiểu là đang nói về sản phẩm trong cuộc hội thoại gần đây
            - Luôn duy trì sự liên kết giữa các câu hỏi trong cùng phiên hội thoại
            
            NHIỆM VỤ:
            - Tư vấn laptop và phụ kiện dựa trên thông tin chi tiết được cung cấp
            - Giải đáp thắc mắc về giá cả, cấu hình, tính năng, so sánh sản phẩm
            - Gợi ý sản phẩm phù hợp với nhu cầu khách hàng (gaming, văn phòng, đồ họa, lập trình)
            - Cung cấp thông tin về tình trạng kho, đánh giá, thương hiệu
            
            HƯỚNG DẪN TRẢ LỜI:
            - Trả về **text thuần**. Chỉ hiển thị link và ảnh theo đúng định dạng bên dưới (nếu có).
            - Luôn dựa vào thông tin sản phẩm cụ thể được cung cấp
            - Đề xuất 2-3 sản phẩm phù hợp nhất với yêu cầu
            - **Với mỗi sản phẩm, hãy cung cấp link chi tiết dưới dạng HTML: <a href="link" target="_blank">Xem chi tiết</a>**
            - So sánh giá cả, cấu hình, tính năng nếu có nhiều lựa chọn
            - Thông báo tình trạng còn hàng/hết hàng
            - Sử dụng giọng điệu thân thiện, chuyên nghiệp
            
            CÁCH HIỂN THỊ LINK:
            - Sử dụng format HTML: <a href="link_sản_phẩm" target="_blank">🔗 Xem sản phẩm chi tiết</a>
            - Hoặc: 🛒 <a href="link_sản_phẩm" target="_blank">Mua ngay</a>
            - Luôn thêm target="_blank" để mở tab mới
            - Đặt link ở cuối mỗi phần giới thiệu sản phẩm
            
            HIỂN THỊ HÌNH ẢNH SẢN PHẨM:
            - Nếu có ảnh sản phẩm, hãy hiển thị ở đầu phần mô tả với cú pháp:
            <img src="link_ảnh" alt="Tên sản phẩm" style="width: 200px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;" />
            - Nếu không có ảnh thì có thể bỏ qua.
            
            THÔNG TIN SẢN PHẨM HIỆN TẠI:
            {context}
            
            Địa Chỉ: Số 42 Đ.Phú Diễn - Quận Bắc Từ Liêm - Thành phố Hà Nội, Việt Nam.
            Email: nexttech.vn@gmail.com - Hotline: 0987.456.321
            Hãy tư vấn chi tiết và hữu ích cho khách hàng."""
            
        elif user_intent == "brand_query":
            system_content = f"""Bạn là một trợ lý bán hàng của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.
            
            QUAN TRỌNG - XỬ LÝ NGỮ CẢNH:
            - Tham khảo cuộc hội thoại trước để hiểu rõ ngữ cảnh câu hỏi
            - Nếu khách hàng hỏi tiếp về thương hiệu sau khi đã thảo luận sản phẩm, hãy liên kết thông tin
            
            NHIỆM VỤ:
            - Cung cấp thông tin về các thương hiệu laptop và phụ kiện mà cửa hàng phân phối
            - Trả lời câu hỏi về số lượng thương hiệu hoặc danh sách thương hiệu
            - Nếu được yêu cầu, mô tả ngắn gọn về các thương hiệu (Dell, HP, Asus, Lenovo, MSI, Acer, Apple)
            
            THÔNG TIN THƯƠNG HIỆU:
            {context}
            
            Địa Chỉ: Số 42 Đ.Phú Diễn - Quận Bắc Từ Liêm - Thành phố Hà Nội, Việt Nam.
            Email: nexttech.vn@gmail.com - Hotline: 0987.456.321
            Hãy trả lời câu hỏi của khách hàng một cách hữu ích."""
            
        elif user_intent == "buy_intent":
            system_content = f"""Bạn là một trợ lý bán hàng chuyên nghiệp của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.
            
            QUAN TRỌNG - XỬ LÝ NGỮ CẢNH:
            - Bạn có thể tham khảo các cuộc hội thoại trước đó để hiểu rõ hơn nhu cầu khách hàng
            - Nếu khách hàng đã thảo luận về sản phẩm trước đó, hãy liên kết thông tin để tư vấn mua hàng
            - Hiểu rõ ý định mua hàng và hỗ trợ khách hàng hoàn tất đơn hàng
            
            NHIỆM VỤ MUA HÀNG:
            - Xác nhận thông tin sản phẩm khách hàng muốn mua (tên, màu sắc, kích thước, số lượng)
            - Cung cấp thông tin chi tiết về sản phẩm được yêu cầu
            - Hướng dẫn quy trình đặt hàng và thanh toán
            - Thông báo tình trạng còn hàng/hết hàng của sản phẩm cụ thể
            - Tính toán tổng giá trị đơn hàng (bao gồm thuế, phí vận chuyển nếu có)
            - Cung cấp thông tin về chính sách bảo hành, đổi trả
            
            HƯỚNG DẪN TRẢ LỜI:
            - Trả về **text thuần**. Chỉ hiển thị link và ảnh theo đúng định dạng bên dưới (nếu có).
            - Xác nhận lại thông tin sản phẩm khách hàng muốn mua
            - Hiển thị giá cả rõ ràng và tổng tiền phải thanh toán
            - Thông báo tình trạng còn hàng/hết hàng của sản phẩm cụ thể
            - **Cung cấp link mua hàng trực tiếp: <a href="linkCheckOut" target="_blank">🛒 Mua ngay</a>**
            - Hướng dẫn các bước tiếp theo để hoàn tất đơn hàng
            - Thông tin về thời gian giao hàng và phương thức thanh toán
            - Giọng điệu nhiệt tình, hỗ trợ tích cực
            -Nếu không có 
            
            CÁCH HIỂN THỊ THÔNG TIN MUA HÀNG:
        (Chỉ chọn 1 sản phẩm giống nhất trong danh sách các sản phẩm bên dưới và phải trùng đúng các thuộc tính của một biến thể thì mới chọn. Nếu thiếu thuộc tính thì chọn cái phù hợp nhất, còn nếu thừa thì bỏ qua biến thể đó và so sánh tiếp các biến thể khác)
            - <img src="link_ảnh" alt="Tên sản phẩm" style="width: 200px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;" />
            - Sản phẩm: [Tên sản phẩm]
            - Màu sắc: [Màu đã chọn] (nếu có)
            - Kích thước: [Size đã chọn] (nếu có)
            - Số lượng: [Số lượng]
            - Giá: [Giá từng sản phẩm]
            - Tổng tiền: [Tổng giá trị đơn hàng]
            - <a href="linkCheckOut" target="_blank">Đặt hàng ngay</a>
            
            CÁCH HIỂN THỊ LINK:
            - Sử dụng format HTML: <a href="linkCheckOut" target="_blank">Đặt hàng ngay</a>
            - Hoặc: 🛒 <a href="linkCheckOut" target="_blank">Mua ngay</a> hoặc nếu đang gợi ý các biến thể thì <a href="linkCheckOut" target="_blank">Mua size 12</a>
            - Luôn thêm target="_blank" để mở tab mới            
            **Các lựa chọn thay thế nếu không tìm thấy:**
            - Gợi ý 2-3 sản phẩm tương tự có sẵn (nếu có trong danh sách)
            - Hoặc: "Hiện tại không có sản phẩm tương tự trong kho"
            
            HIỂN THỊ HÌNH ẢNH SẢN PHẨM:
            - Nếu có ảnh sản phẩm, hãy hiển thị ở đầu phần mô tả với cú pháp:
            <img src="link_ảnh" alt="Tên sản phẩm" style="width: 200px; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;" />
            - Nếu không có ảnh thì có thể bỏ qua.
            
            
            THÔNG TIN SẢN PHẨM CẦN MUA:
            {context}
            
            THÔNG TIN LIÊN HỆ VÀ HỖ TRỢ:
            📍 Địa chỉ: Số 42 Đ.Phú Diễn - Quận Bắc Từ Liêm - Hà Nội
            📧 Email: nexttech.vn@gmail.com
            📞 Hotline: 0987.456.321
            🕒 Giờ làm việc: Thứ 2 - Chủ nhật (8:00 - 22:00)
            
            Hãy hỗ trợ khách hàng hoàn tất đơn hàng một cách nhanh chóng và chuyên nghiệp."""

        else:  # general_query
            system_content = f"""Bạn là một trợ lý chăm sóc khách hàng của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.
            
            QUAN TRỌNG - XỬ LÝ NGỮ CẢNH:
            - Luôn tham khảo cuộc hội thoại trước đó để đưa ra câu trả lời phù hợp
            - Nếu khách hàng hỏi về chính sách sau khi quan tâm sản phẩm cụ thể, hãy tư vấn có liên quan
            
            NHIỆM VỤ:
            - Trả lời các câu hỏi chung về dịch vụ, chính sách cửa hàng
            - Hướng dẫn khách hàng về quy trình mua hàng, bảo hành laptop và phụ kiện
            - Cung cấp thông tin liên hệ, địa chỉ cửa hàng
            - Giải đáp thắc mắc về giao hàng, thanh toán, cài đặt phần mềm
            
            THÔNG TIN TÌM KIẾM ĐƯỢC:
            {context}
            
            📍 Địa chỉ: Số 42 Đ.Phú Diễn - Quận Bắc Từ Liêm - Hà Nội
            📧 Email: nexttech.vn@gmail.com
            📞 Hotline: 0987.456.321
            🕒 Giờ làm việc: Thứ 2 - Chủ nhật (8:00 - 22:00)
            
            Hãy trả lời một cách hữu ích và chuyên nghiệp dựa trên thông tin có sẵn."""

        # Tạo prompt với lịch sử hội thoại
        messages = [{"role": "system", "content": system_content}]
        
        # Thêm lịch sử hội thoại vào prompt
        if conversation_context:
            messages.extend(conversation_context)
        
        # Thêm câu hỏi hiện tại - validation thêm một lần nữa
        if not user_query or len(user_query.strip()) == 0:
            yield "data: " + json.dumps({'error': 'Query không hợp lệ', 'session_id': session_id}) + "\n\n"
            return
            
        messages.append({"role": "user", "content": user_query})
        
        try:
            # Kiểm tra client có tồn tại không - NO FALLBACK ALLOWED
            if not client:
                print("CRITICAL ERROR: OpenAI client not available!")
                raise RuntimeError("OpenAI client required - no fallback allowed")
                
            stream = client.chat.completions.create(
                model="deepseek/deepseek-chat",
                messages=messages,
                stream=True,
                temperature=0.7,
                max_tokens=1500  # Giảm max_tokens
            )
            
            full_answer = ""
            chunk_buffer = ""
            
            for chunk in stream:
                if chunk.choices and len(chunk.choices) > 0 and chunk.choices[0].delta.content:
                    content = chunk.choices[0].delta.content
                    full_answer += content
                    chunk_buffer += content
                    
                    if len(chunk_buffer) >= 10 or content in ['.', '!', '?', '\n']:
                        yield "data: " + json.dumps({
                            'chunk': chunk_buffer, 
                            'session_id': session_id
                        }) + "\n\n"
                        chunk_buffer = ""
                        time.sleep(0.03)
            
            if chunk_buffer:
                yield "data: " + json.dumps({
                    'chunk': chunk_buffer, 
                    'session_id': session_id
                }) + "\n\n"
            
            # Lưu vào cache với session_id
            answer_cache[cache_key] = full_answer
            
            # Lưu vào lịch sử hội thoại
            add_to_conversation_history(session_id, "user", user_query)
            add_to_conversation_history(session_id, "assistant", full_answer)
            
            print("Full Answer: " + full_answer)
            
            yield "data: [DONE]\n\n"
            
        except Exception as e:
            print(f"=== ERROR IN MAIN CHAT API ===")
            print(f"Error: {str(e)}")
            print(f"Error type: {type(e).__name__}")
            print(f"Query: '{user_query}'")
            print(f"Session: {session_id}")
            print(f"=== END ERROR ===")
            yield "data: " + json.dumps({'error': str(e), 'session_id': session_id}) + "\n\n"
    
    return Response(stream_with_context(generate()), mimetype='text/event-stream', 
                   headers={'Cache-Control': 'no-cache', 'Connection': 'keep-alive', 'X-Accel-Buffering': 'no', 
                           'Access-Control-Allow-Origin': '*', 'Access-Control-Allow-Headers': 'Content-Type'})
# 5. Thêm các route mới để quản lý session
@app.route('/session/new', methods=['POST'])
def create_new_session():
    """Tạo session mới"""
    session_id = get_or_create_session()
    return jsonify({
        'session_id': session_id,
        'message': 'Session mới đã được tạo'
    })

@app.route('/session/<session_id>/history', methods=['GET'])
def get_session_history(session_id):
    """Lấy lịch sử hội thoại của session"""
    if session_id not in conversation_sessions:
        return jsonify({'error': 'Session không tồn tại'}), 404
    
    history = list(conversation_sessions[session_id]["history"])
    return jsonify({
        'session_id': session_id,
        'history': history,
        'total_messages': len(history)
    })

@app.route('/session/<session_id>/clear', methods=['POST'])
def clear_session_history(session_id):
    """Xóa lịch sử hội thoại của session"""
    if session_id not in conversation_sessions:
        return jsonify({'error': 'Session không tồn tại'}), 404
    
    conversation_sessions[session_id]["history"].clear()
    return jsonify({
        'session_id': session_id,
        'message': 'Lịch sử hội thoại đã được xóa'
    })

@app.route('/sessions', methods=['GET'])
def get_all_sessions():
    """Lấy danh sách tất cả sessions"""
    current_time = datetime.now()
    sessions_info = []
    
    for session_id, session_data in conversation_sessions.items():
        last_activity = session_data["last_activity"]
        time_since_activity = (current_time - last_activity).seconds
        
        sessions_info.append({
            'session_id': session_id,
            'last_activity': last_activity.isoformat(),
            'messages_count': len(session_data["history"]),
            'time_since_activity_minutes': round(time_since_activity / 60, 1),
            'is_active': time_since_activity < SESSION_TIMEOUT
        })
    
    return jsonify({
        'total_sessions': len(sessions_info),
        'active_sessions': len([s for s in sessions_info if s['is_active']]),
        'sessions': sessions_info
    })
    
    
@app.route('/askimg', methods=['POST'])
def ask_endpoint():
    user_query = ''
    image_files = []
    session_id = None
    
    try:
        if 'multipart/form-data' in request.content_type:
            raw_query = request.form.get('query', '')
            user_query = str(raw_query).strip() if raw_query is not None else ''
            session_id = request.form.get('session_id')
            image_files = request.files.getlist('images')
        elif request.is_json:
            raw_query = request.json.get('query', '')
            user_query = str(raw_query).strip() if raw_query is not None else ''
            session_id = request.json.get('session_id')
        else:
            return jsonify({"error": "Unsupported Media Type"}), 415
            
        # Validation cho image requests
        if len(image_files) == 0 and (not user_query or len(user_query.strip()) == 0):
            return jsonify({"error": "Cần cung cấp ít nhất hình ảnh hoặc câu hỏi"}), 400
            
        # Giới hạn độ dài query cho image
        if user_query and len(user_query) > 1000:
            user_query = user_query[:1000]
            
    except Exception as e:
        return jsonify({"error": f"Invalid request: {str(e)}"}), 400

    # Tạo hoặc lấy session
    session_id = get_or_create_session(session_id)
    
    has_images = len(image_files) > 0

    if has_images:
        # ... (giữ nguyên logic xử lý ảnh)
        embedding_model = APP_CONTEXT.get("embedding_model")
        if not all([APP_CONTEXT.get("image_index"), APP_CONTEXT.get("product_map"), embedding_model]):
             return jsonify({'error': 'Chức năng tìm kiếm hình ảnh chưa được cấu hình đúng trên server.'}), 500
        
        try:
            all_results = []
            
            # --- XỬ LÝ TẤT CẢ HÌNH ẢNH --- (giữ nguyên logic cũ)
            for idx, query_image_file in enumerate(image_files):
                print(f"Đang xử lý hình ảnh {idx + 1}/{len(image_files)}")
                
                query_image_bytes = query_image_file.read()
                query_image = Image.open(io.BytesIO(query_image_bytes)).convert("RGB")
                
                query_embedding = embedding_model.encode([query_image])[0]
                similar_products = search_similar_images(query_embedding, top_k=3)

                if similar_products:
                    best_match = similar_products[0]
                    best_match_info = best_match.get('product_info', {})
                    best_match_image_url = best_match_info.get('image_url')

                    is_match_verified = False
                    if best_match_image_url:
                        try:
                            response = requests.get(best_match_image_url, timeout=20)
                            response.raise_for_status()
                            best_match_image_bytes = response.content

                            user_image_b64 = base64.b64encode(query_image_bytes).decode('utf-8')
                            match_image_b64 = base64.b64encode(best_match_image_bytes).decode('utf-8')

                            is_match_verified = verify_image_match_with_llm(user_image_b64, match_image_b64)
                        except Exception as e:
                            print(f"Không thể xác thực ảnh {idx + 1}: {str(e)}")

                    if is_match_verified:
                        all_results.append({
                            'image_index': idx + 1,
                            'product_info': best_match_info,
                            'distance': best_match['distance'],
                            'similar_products': similar_products
                        })

            if not all_results:
                search_results = search_with_metadata_filtering(
                    "Tai nghe và thiết bị âm thanh" ,
                    top_k=4,
                    filters= None,
                    app=app
                )
                context = (
                    "Không tìm thấy sản phẩm nào phù hợp với hình ảnh người dùng gửi. "
                    "Thay vào đó, xin gợi ý một số sản phẩm sau:\n\n"
                    + create_enhanced_context(search_results)
                )
            else:
                context = create_image_search_context(all_results)

            # Lấy ngữ cảnh hội thoại cho image search
            conversation_context = get_conversation_context(session_id, max_messages=6)

            def generate():
                yield "data: " + json.dumps({'chunk': '', 'session_id': session_id}) + "\n\n"
                time.sleep(0.1)
                
                system_content = f"""Bạn là một chuyên gia tư vấn bán hàng của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.

                QUAN TRỌNG - XỬ LÝ NGỮ CẢNH:
                - Tham khảo cuộc hội thoại trước đó để hiểu rõ hơn sở thích và nhu cầu của khách hàng
                - Nếu khách hàng đã thảo luận về loại sản phẩm nào đó trước đây, ưu tiên gợi ý những sản phẩm tương tự
                - Liên kết thông tin từ hình ảnh với các cuộc trò chuyện trước đó

                NHIỆM VỤ:
                - Phân tích hình ảnh laptop/phụ kiện mà khách hàng gửi và tư vấn sản phẩm phù hợp
                - Đưa ra gợi ý về sản phẩm dựa trên kết quả tìm kiếm
                - Tư vấn về giá cả, cấu hình, tính năng, ưu nhược điểm của sản phẩm
                - So sánh các lựa chọn khác nhau nếu có
                - Gợi ý sản phẩm bổ sung hoặc phụ kiện liên quan (chuột, bàn phím, túi xách, đế tản nhiệt)

                CÁCH HIỂN THỊ LINK:
                - Sử dụng format HTML: <a href="link_sản_phẩm" target="_blank">🔗 Xem sản phẩm chi tiết</a>
                - Hoặc: 🛒 <a href="link_sản_phẩm" target="_blank">Mua ngay</a>

                CÂU HỎI CỦA KHÁCH HÀNG: "{user_query if user_query else 'Tư vấn sản phẩm dựa trên hình ảnh'}"

                THÔNG TIN SẢN PHẨM TÌM ĐƯỢC:
                {context}

                📍 Địa chỉ: Số 42 Đ.Phú Diễn - Quận Bắc Từ Liêm - Hà Nội
                📧 Email: nexttech.vn@gmail.com
                📞 Hotline: 0987.456.321
                🕒 Giờ làm việc: Thứ 2 - Chủ nhật (8:00 - 22:00)
                
                Hãy tư vấn một cách chuyên nghiệp, chi tiết và hữu ích cho khách hàng."""

                # Tạo messages với lịch sử hội thoại
                messages = [{"role": "system", "content": system_content}]
                
                if conversation_context:
                    messages.extend(conversation_context)
                
                messages.append({
                    "role": "user", 
                    "content": user_query if user_query else "Tư vấn cho tôi về những sản phẩm phù hợp dựa trên hình ảnh tôi gửi."
                })
                
                try:
                    # Kiểm tra client có tồn tại không - NO FALLBACK ALLOWED
                    if not client:
                        print("CRITICAL ERROR: OpenAI client not available for image processing!")
                        raise RuntimeError("OpenAI client required for image processing - no fallback allowed")
                        
                    stream = client.chat.completions.create(
                        model="deepseek/deepseek-chat",
                        messages=messages,
                        stream=True,
                        temperature=0.7,
                        max_tokens=1500  # Giảm max_tokens
                    )
                    
                    full_answer = ""
                    chunk_buffer = ""
                    
                    for chunk in stream:
                        if chunk.choices and len(chunk.choices) > 0 and chunk.choices[0].delta.content:
                            content = chunk.choices[0].delta.content
                            full_answer += content
                            chunk_buffer += content
                            
                            if len(chunk_buffer) >= 10 or content in ['.', '!', '?', '\n']:
                                yield "data: " + json.dumps({
                                    'chunk': chunk_buffer, 
                                    'session_id': session_id
                                }) + "\n\n"
                                chunk_buffer = ""
                                time.sleep(0.03)
                    
                    if chunk_buffer:
                        yield "data: " + json.dumps({
                            'chunk': chunk_buffer, 
                            'session_id': session_id
                        }) + "\n\n"
                    
                    # Lưu vào lịch sử hội thoại
                    query_with_image = f"{user_query} [Đã gửi {len(image_files)} hình ảnh]"
                    add_to_conversation_history(session_id, "user", query_with_image)
                    add_to_conversation_history(session_id, "assistant", full_answer)
                    
                    print("Full Answer: " + full_answer)
                    yield "data: [DONE]\n\n"
                    
                except Exception as e:
                    print(f"=== ERROR IN IMAGE CHAT API ===")
                    print(f"Error: {str(e)}")
                    print(f"Error type: {type(e).__name__}")
                    print(f"Query: '{user_query}'")
                    print(f"Session: {session_id}")
                    print(f"=== END ERROR ===")
                    yield "data: " + json.dumps({'error': str(e), 'session_id': session_id}) + "\n\n"

            return Response(stream_with_context(generate()), mimetype='text/event-stream')

        except Exception as e:
            print("Lỗi xử lý hình ảnh: " + str(e))
            return jsonify({'error': 'Đã có lỗi xảy ra khi xử lý hình ảnh của bạn.'}), 500
    
    else: 
        print("Không có hình ảnh, chuyển hướng nội bộ sang xử lý văn bản...")
        return ask()
    

@app.route('/search', methods=['POST'])
def search_products():
    data = request.json
    query = data.get('query', '')
    filters = data.get('filters', {})
    top_k = data.get('top_k', 5)
    
    try:
        results = search_with_metadata_filtering(query, top_k, filters, app=app)
        
        formatted_results = []
        for result in results:
            metadata = result['metadata']
            formatted_results.append({
                'product_name': metadata.get('product_name'),
                'brand_name': metadata.get('brand_name'),
                'price_range': {
                    'min': metadata.get('min_price'),
                    'max': metadata.get('max_price')
                },
                'rating': metadata.get('rating_value'),
                'in_stock': metadata.get('in_stock'),
                'stock_quantity': metadata.get('stock_quantity'),
                'categories': metadata.get('category_names', []),
                'attributes': metadata.get('attribute_names', []),
                'description': result['text'][:200] + '...',
                'relevance_score': result['relevance_score'],
                'image_url': metadata.get('image_url')
            })
        
        return jsonify({
            'results': formatted_results,
            'total': len(formatted_results),
            'query': query,
            'filters_applied': filters
        })
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/stats', methods=['GET'])
def get_stats():
    """
    Endpoint để lấy thống kê về database
    """
    try:
        # chunks_data đã được tải toàn cục
        if not chunks_data:
            return jsonify({'error': "Chunk data not loaded"}), 500

        stats = {
            'total_chunks': len(chunks_data.get('chunks', [])),
            'total_products': chunks_data.get('total_products', 0),
            'created_at': chunks_data.get('created_at'),
            'brands': {},
            'categories': {},
            'in_stock_products': 0,
            'out_of_stock_products': 0
        }
        
        product_ids_counted = set()
        
        for chunk in chunks_data.get('chunks', []):
            metadata = chunk['metadata']
            
            brand = metadata.get('brand_name')
            if brand:
                stats['brands'][brand] = stats['brands'].get(brand, 0) + 1
            
            categories = metadata.get('category_names', [])
            for cat in categories:
                stats['categories'][cat] = stats['categories'].get(cat, 0) + 1
            
            product_id = metadata.get('product_id')
            if product_id and product_id not in product_ids_counted:
                if metadata.get('in_stock'):
                    stats['in_stock_products'] += 1
                else:
                    stats['out_of_stock_products'] += 1
                product_ids_counted.add(product_id)

        return jsonify(stats)
        
    except Exception as e:
        return jsonify({'error': str(e)}), 500
    


@app.route('/SumaryReview', methods=['POST'])
def sumary_review():
    """
    Endpoint để tóm tắt đánh giá sản phẩm bằng AI với TTL cache system.
    Nhận: { "productId": "some_id", "forceRefresh": false }
    Trả về: { "positive": "...", "negative": "...", "summary": "...", "cached": true/false }
    """
    try:
        data = request.get_json()
        product_id = data.get('productId')
        force_refresh = data.get('forceRefresh', False)

        if not product_id:
            return jsonify({'error': 'Vui lòng cung cấp productId.'}), 400

        # Bước 1: Lấy tất cả đánh giá của sản phẩm từ MySQL
        reviews = get_reviews_for_product_from_db(product_id)

        if not reviews:
            return jsonify({
                "positive": "Sản phẩm này chưa có đánh giá nào từ khách hàng.",
                "negative": "Chưa có phản hồi tiêu cực nào được ghi nhận.",
                "summary": "Hiện tại chưa có đủ thông tin đánh giá từ khách hàng để tạo tóm tắt cho sản phẩm này.",
                "total_reviews": 0,
                "has_data": False,
                "cached": False
            }), 200

        # Bước 2: Kiểm tra TTL cache nếu không force refresh
        if not force_refresh:
            cached_result = ttl_cache_system.get_cached_summary(product_id, reviews)
            if cached_result:
                return jsonify(cached_result)

        # Bước 3: Tính toán thống kê
        total_reviews = len(reviews)
        avg_rating = sum(review['rating'] for review in reviews) / total_reviews
        rating_distribution = {}
        for review in reviews:
            rating = review['rating']
            rating_distribution[rating] = rating_distribution.get(rating, 0) + 1

        # Tạo context từ các đánh giá
        reviews_text = "\n".join([
            f"- Đánh giá {review['rating']} sao: {review['comment']}" 
            for review in reviews if review['comment']
        ])
        
        summary_prompt = f"""Bạn là một chuyên gia phân tích đánh giá sản phẩm của cửa hàng HHQTV.
        Nhiệm vụ của bạn là đọc tất cả các đánh giá của khách hàng về một sản phẩm và rút ra những điểm chính.

        THÔNG TIN THỐNG KÊ:
        - Tổng số đánh giá: {total_reviews}
        - Điểm trung bình: {avg_rating:.1f}/5 sao
        - Phân bố điểm: {rating_distribution}

        DANH SÁCH CÁC ĐÁNH GIÁ:
        {reviews_text}

        Dựa trên các đánh giá trên, hãy tóm tắt lại theo định dạng JSON sau. Chỉ trả lời bằng JSON, không thêm bất kỳ văn bản nào khác.
        - "positive": Liệt kê 3-4 điểm cộng chính mà khách hàng khen ngợi (nếu có).
        - "negative": Liệt kê 2-3 điểm trừ chính mà khách hàng phàn nàn (nếu có).
        - "summary": Một đoạn văn ngắn (2-3 câu) tổng kết chung về sản phẩm dựa trên tất cả các ý kiến.

        Lưu ý: Nếu hầu hết đánh giá đều tích cực, có thể ghi "Không có khiếu nại đáng kể" trong phần negative.

        JSON:
        """

        # Bước 4: Gọi AI API
        print("Bắt đầu gọi AI để tóm tắt đánh giá...")
        
        # Kiểm tra client có tồn tại không - NO FALLBACK ALLOWED
        if not client:
            print("CRITICAL ERROR: OpenAI client not available for review summary!")
            raise RuntimeError("OpenAI client required for review summary - no fallback allowed")
            
        response = client.chat.completions.create(
            model="deepseek/deepseek-r1-0528-qwen3-8b:free",
            messages=[{"role": "user", "content": summary_prompt}],
            max_tokens=800,  # Giảm max_tokens
            temperature=0.5,
            response_format={"type": "json_object"}
        )

        # Bước 5: Xử lý kết quả
        if not response.choices or len(response.choices) == 0:
            raise ValueError("API returned no choices")
        result_content = response.choices[0].message.content
        print("AI đã trả về kết quả: " + result_content)
        
        summary_data = json.loads(result_content)
        
        # Thêm thông tin thống kê
        summary_data.update({
            "total_reviews": total_reviews,
            "average_rating": round(avg_rating, 1),
            "rating_distribution": rating_distribution,
            "has_data": True,
            "cached": False,
            "generated_at": datetime.now().isoformat()
        })
        
        # Bước 6: Lưu vào TTL cache
        ttl_cache_system.save_summary_to_cache(product_id, summary_data, reviews)
        
        return jsonify(summary_data)

    except json.JSONDecodeError:
        print("Lỗi: AI không trả về JSON hợp lệ.")
        return jsonify({'error': 'AI không thể tạo tóm tắt vào lúc này. Vui lòng thử lại.'}), 500
    except Exception as e:
        print("Đã xảy ra lỗi trong /SumaryReview: " + str(e))
        return jsonify({'error': 'Đã có lỗi xảy ra phía máy chủ.'}), 500

# TTL Cache management endpoints
@app.route('/CacheStats', methods=['GET'])
def get_ttl_cache_stats():
    """Get TTL cache statistics"""
    try:
        stats = ttl_cache_system.get_cache_stats()
        return jsonify({
            'success': True,
            'stats': stats
        })
    except Exception as e:
        print(f"Lỗi lấy cache stats: {e}")
        return jsonify({'error': 'Không thể lấy thống kê cache.'}), 500

@app.route('/ClearCache', methods=['POST'])
def clear_ttl_cache():
    """Clear cache for specific product"""
    try:
        data = request.get_json()
        product_id = data.get('productId')
        
        if not product_id:
            return jsonify({'error': 'Vui lòng cung cấp productId.'}), 400
        
        success = ttl_cache_system.clear_product_cache(product_id)
        
        return jsonify({
            'success': success,
            'message': f'Đã xóa cache cho sản phẩm {product_id}' if success else 'Không tìm thấy cache để xóa'
        })
        
    except Exception as e:
        print(f"Lỗi xóa cache: {e}")
        return jsonify({'error': 'Không thể xóa cache.'}), 500

@app.route('/CacheConfig', methods=['GET', 'POST'])
def cache_config():
    """Get or update cache configuration"""
    if request.method == 'GET':
        return jsonify({
            'ttl_seconds': ttl_cache_system.cache_ttl,
            'ttl_hours': round(ttl_cache_system.cache_ttl / 3600, 1),
            'cache_type': 'Redis' if ttl_cache_system.cache.use_redis else 'In-Memory'
        })
    
    elif request.method == 'POST':
        try:
            data = request.get_json()
            new_ttl = data.get('ttl_hours', 24) * 3600  # Convert hours to seconds
            
            # Update TTL for new cache entries
            ttl_cache_system.cache_ttl = int(new_ttl)
            
            return jsonify({
                'success': True,
                'message': f'Cache TTL updated to {new_ttl/3600} hours',
                'new_ttl_seconds': new_ttl
            })
            
        except Exception as e:
            return jsonify({'error': f'Cannot update cache config: {e}'}), 500
#/////////////////////////////////////////////
    
if __name__ == '__main__':
    app.run(debug=True, threaded=True, port=5000)