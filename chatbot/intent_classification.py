import json
import re

from config import client


def classify_user_intent_with_ai(query):
    # Validation input trước khi gửi API
    if not query or len(str(query).strip()) == 0:
        print("Empty query - STOPPING! No fallback allowed")
        raise ValueError("Query cannot be empty - API call required")
    
    intent_prompt = f"""Bạn là một AI chuyên phân tích ý định khách hàng trong cửa hàng AudioStore bán thiết bị âm thanh.

Phân tích câu hỏi sau và trả về CHÍNH XÁC một trong các loại:
- "product_query": Khách hàng muốn tìm kiếm, hỏi về sản phẩm cụ thể, so sánh, mua bán
- "general_query": Khách hỏi chung về dịch vụ, chính sách, cửa hàng, chào hỏi, cảm ơn
- "brand_query": Khách hỏi về thông tin thương hiệu, số lượng thương hiệu, hoặc danh sách thương hiệu
- "buy_intent": Khách hàng muốn mua hàng, đặt hàng

Câu hỏi: "{query}"

Chỉ trả về một từ: product_query, general_query, brand_query, buy_intent"""

    # Kiểm tra client có tồn tại không
    if not client:
        print("OpenAI client not available - CRITICAL ERROR!")
        raise RuntimeError("OpenAI client not initialized - cannot proceed without API")
        
    print(f"Sending intent classification request for query: {query[:100]}...")
    print(f"Query type: {type(query)}, Query repr: {repr(query)}")
    print(f"Attempting API call with model: deepseek/deepseek-chat")
    
    response = client.chat.completions.create(
        model="deepseek/deepseek-chat",
        messages=[{"role": "user", "content": intent_prompt}],
        max_tokens=10,  # Chỉ cần rất ít tokens cho 1 từ
        temperature=0.1
    )
    
    print("API Response received successfully")
    if not response.choices or len(response.choices) == 0:
        print("ERROR: No choices in response")
        raise ValueError("API returned no choices")
    result = response.choices[0].message.content.strip().lower()
    print(f"Raw AI result: '{result}'")
    
    # Validate response
    if "product_query" in result:
        return "product_query"
    elif "general_query" in result:
        return "general_query"
    elif "brand_query" in result:
        return "brand_query"
    elif "buy_intent" in result:
        return "buy_intent"
    else:
        print(f"Unrecognized AI response: {result} - STOPPING!")
        raise ValueError(f"Invalid AI response: {result}")

# FALLBACK FUNCTION REMOVED - NO FALLBACK ALLOWED
# All functions must use actual API calls
    

def extract_filters_from_query(query, intent):
    """
    Trích xuất filters từ câu hỏi của người dùng dựa trên intent
    """
    if intent == "general_query":
        return None
    
    filter_prompt = f"""Bạn là một AI trích xuất thông tin tìm kiếm sản phẩm từ câu hỏi của khách hàng.

Phân tích câu hỏi và trả về JSON với các filter sau (chỉ bao gồm những filter có thể xác định được):

Các filter có thể có:
- "product_name" :  [danh sách sản phẩm như "Sony WH-1000XM4", "JBL Charge 5", "Audio-Technica ATH-M50x"]
- "brands": [danh sách tên thương hiệu như "Sony", "JBL", "Audio-Technica", "Sennheiser", "Marshall"]
- "categories": [danh sách danh mục như "Headphones", "Speakers", "Microphones", "Audio Accessories"]
- "price_range": [giá_min, giá_max] (đơn vị VND)
- "min_rating": số sao tối thiểu (1-5)
- "in_stock_only": true/false (chỉ hiển thị sản phẩm còn hàng)
- "attributes": [danh sách thuộc tính như "Wireless", "Noise Canceling", "Waterproof", "Bluetooth 5.0"]
- "color": "màu sắc" (ví dụ: "đen", "trắng", "xanh", "đỏ", "vàng", "hồng", "nâu", "xám", "bạc"),
- "connectivity": "kết nối" (ví dụ: "Bluetooth", "USB", "3.5mm", "Wireless"),

Câu hỏi: "{query}"

Trả về JSON thuần túy, không có text khác:"""

    # Kiểm tra client có tồn tại không
    if not client:
        print("OpenAI client not available for filter extraction - CRITICAL ERROR!")
        raise RuntimeError("OpenAI client required for filter extraction")
        
    response = client.chat.completions.create(
        model="deepseek/deepseek-chat",
        messages=[{"role": "user", "content": filter_prompt}],
        max_tokens=500,  # Giảm max_tokens
        temperature=0.1
    )
    
    if not response.choices or len(response.choices) == 0:
        raise ValueError("API returned no choices")
    result = response.choices[0].message.content.strip()
    
    json_match = re.search(r'\{.*\}', result, re.DOTALL)
    if json_match:
        filters = json.loads(json_match.group())
        
        # Safely extract color and size
        color = filters.get("color", "")
        size = filters.get("size", "")
        
        variants_filter = []
        if color and color.strip():
            variants_filter.append({"attributeName": "color", "attributeValue": color.lower().strip()})
        if size and size.strip():
            variants_filter.append({"attributeName": "size", "attributeValue": size.lower().strip()})
            
        if variants_filter:
            filters["variants"] = variants_filter
       
        return filters if filters else None
    
    # No fallback - if we can't extract filters, return None
    print("Could not extract filters from AI response")
    return None



def extract_products_data_from_query(query):
    """
    Trích xuất product data từ câu hỏi của người dùng với focus vào buy intent
    Bao gồm tên sản phẩm, biến thể (màu sắc, size) và số lượng
    """
    
    filter_prompt = f"""Bạn là một AI trích xuất thông tin mua hàng từ câu hỏi của khách hàng.

Phân tích câu hỏi và trả về JSON với các thông tin sau (chỉ bao gồm những thông tin có thể xác định được):

THÔNG TIN SẢN PHẨM:
- "product_name": tên sản phẩm cụ thể (ví dụ: "Sony WH-1000XM4", "JBL Charge 5", "Audio-Technica ATH-M50x")
THÔNG TIN BIẾN THỂ:
- "variants": {{
    "color": "màu sắc" (ví dụ: "đen", "trắng", "xanh", "đỏ", "vàng", "hồng", "nâu", "xám", "bạc"),
    "connectivity": "kết nối" (ví dụ: "Bluetooth", "USB", "3.5mm", "Wireless"),
  }}

THÔNG TIN MUA HÀNG:
- "quantity": số lượng muốn mua (mặc định là 1 nếu không nói rõ)
- "buy_intent": true/false (có ý định mua hay chỉ hỏi thông tin)
HƯỚNG DẪN PHÂN TÍCH:
- Chú ý các từ khóa mua hàng: "mua", "đặt", "order", "lấy", "cho tôi"
- Trích xuất số lượng từ: "2 cái", "1 đôi", "3 chiếc"
- Nhận diện màu sắc và size một cách chính xác
- Nếu không rõ tên sản phẩm cụ thể, chỉ ghi category (Glasses/Sneaker)

Câu hỏi: "{query}"

Ví dụ output:
{{
  "product_name": "Sony WH-1000XM4",
  "variants": {{
    "color": "đen",
    "connectivity": "Bluetooth"
  }},
  "quantity": 2,
  "buy_intent": true,
}}

Trả về JSON thuần túy, không có text khác:"""

    # Kiểm tra client có tồn tại không
    if not client:
        print("OpenAI client not available for product data extraction - CRITICAL ERROR!")
        raise RuntimeError("OpenAI client required for product data extraction")
        
    response = client.chat.completions.create(
        model="deepseek/deepseek-chat",
        messages=[{"role": "user", "content": filter_prompt}],
        max_tokens=500,  # Giảm max_tokens
        temperature=0.1
    )
    
    if not response.choices or len(response.choices) == 0:
        raise ValueError("API returned no choices")
    result = response.choices[0].message.content.strip()
    print("result")
    print(result)
    
    # Thử parse JSON trực tiếp trước
    try:
        filters = json.loads(result)
        print(f"Direct JSON parse successful: {filters}")
        
    except json.JSONDecodeError:
        # Nếu không được, thử tìm trong markdown code block
        json_match = re.search(r'```json\s*(\{.*?\})\s*```', result, re.DOTALL)
        if json_match:
            try:
                json_content = json_match.group(1)
                filters = json.loads(json_content)
            except json.JSONDecodeError as e:
                print(f"JSON decode error: {e}")
                print(f"Raw result: {result}")
                raise ValueError(f"Cannot parse AI response: {result}")
        else:
            print("No JSON found in response")
            print(f"Raw result: {result}")
            raise ValueError(f"Invalid AI response format: {result}")
    
    # Validation và làm sạch data
    cleaned_filters = {}
    
    # Xử lý tên sản phẩm
    if filters.get('product_name'):
        cleaned_filters['product_name'] = filters['product_name'].strip()
                
    
    # Xử lý variants
    if filters.get('variants') and isinstance(filters['variants'], dict):
        variants = {}
        if filters['variants'].get('color'):
            variants['color'] = filters['variants']['color'].strip().lower()
        if filters['variants'].get('connectivity'):
            variants['connectivity'] = str(filters['variants']['connectivity']).strip().lower()
       
        
        if variants:
            cleaned_filters['variants'] = variants
    
    # Xử lý quantity
    if filters.get('quantity'):
        try:
            qty = int(filters['quantity'])
            if qty > 0:
                cleaned_filters['quantity'] = qty
        except (ValueError, TypeError):
            cleaned_filters['quantity'] = 1
    else:
        cleaned_filters['quantity'] = 1
    
    # Xử lý buy_intent
    if filters.get('buy_intent') is not None:
        cleaned_filters['buy_intent'] = bool(filters['buy_intent'])
                 
    print(f"Extracted product data: {cleaned_filters}")
    return cleaned_filters if cleaned_filters else {}
