import numpy as np
from config import APP_CONTEXT, client
from PIL import Image
import io
import base64
import requests
from openai import OpenAI
from laravel_config import FRONTEND_URL


def search_similar_images(query_image_embedding, top_k=3):
    """Tìm kiếm các ảnh tương đồng và trả về thông tin sản phẩm đầy đủ."""
    image_index = APP_CONTEXT.get("image_index")
    product_map = APP_CONTEXT.get("product_map")
    
    if image_index is None or product_map is None:
        return []
    
    try:
        distances, indices = image_index.search(np.array([query_image_embedding]), top_k)
        results = []
        for i, idx in enumerate(indices[0]):
            product_info = product_map.get(int(idx))
            if product_info:
                results.append({
                    'product_info': product_info,
                    'distance': float(distances[0][i])
                })
        return results
    except Exception as e:
        print("Lỗi trong quá trình tìm kiếm ảnh: " + str(e))
        return []
    


def create_image_search_context(results):
    """
    Tạo context chi tiết cho AI tư vấn dựa trên kết quả tìm kiếm hình ảnh
    """
    context_parts = []
    
    context_parts.append(f"\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━")
    context_parts.append(f"🔍 KẾT QUẢ TÌM KIẾM HÌNH ẢNH")
    context_parts.append(f"━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━")
    context_parts.append(f"📊 Tổng số hình ảnh được phân tích: {len(results)}")
    context_parts.append(f"✅ Số sản phẩm phù hợp tìm được: {len(results)}")
    context_parts.append("")
    for result in results:
        product_info = result['product_info']
        image_index = result['image_index']
        
        context_parts.append(f"\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━")
        context_parts.append(f"🖼️ SẢN PHẨM TỪ HÌNH ẢNH {image_index}")
        context_parts.append(f"━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━")
        
        # Thông tin cơ bản
        if product_info.get('name'):
            context_parts.append(f"📦 Tên sản phẩm: {product_info['name']}")
        
        if product_info.get('brand'):
            context_parts.append(f"🏷️ Thương hiệu: {product_info['brand']}")
            
        if product_info.get('stock'):
            status = "✅ Còn hàng" if product_info['stock'] > 0 else "❌ Hết hàng"
            context_parts.append(f"📊 Tồn kho: {status} ({product_info['stock']} sản phẩm)")
            
        if product_info.get('ratingValue'):
            context_parts.append(f"⭐ Đánh giá: {product_info['ratingValue']}/5")
        
        min_price = product_info.get('minPrice')
        max_price = product_info.get('maxPrice')
        if product_info.get('minPrice') == product_info.get('maxPrice'):
            context_parts.append(f"💰 Giá: {min_price:,} VND")
        else:
            context_parts.append(f"💰 Giá: {min_price:,} - {max_price:,} VND")

        
        if product_info.get('category'):
            context_parts.append(f"📂 Danh mục: {product_info['category']}")
        
        if product_info.get('description'):
            context_parts.append(f"📝 Mô tả: {product_info['description']}")
        
        if product_info.get('attributes'):
            context_parts.append(f"🔧 Thuộc tính: {', '.join(product_info['attributes'])}")
        
        if product_info.get('id'):
            product_url = f"{FRONTEND_URL}/products/{product_info['id']}"
            context_parts.append(f"🔗 Link sản phẩm: {product_url}")
        
        # Độ tương tự
        context_parts.append(f"✓ Độ tương tự: {(1 - result['distance']) * 100:.1f}%")
        
        # Thêm thông tin sản phẩm tương tự khác
        similar_products = result.get('similar_products', [])
        if len(similar_products) > 1:
            context_parts.append(f"\n💡 Các sản phẩm tương tự khác:")
            for i, similar in enumerate(similar_products[1:3], 1):  # Lấy 2 sản phẩm tương tự tiếp theo
                similar_info = similar.get('product_info', {})
                if similar_info.get('name') and similar_info.get('id'):
                    product_url = f"{FRONTEND_URL}/products/{similar_info['id']}"
                    context_parts.append(f"  {i}. 📦 {similar_info['name']}")
                    context_parts.append(f"     🔗 {product_url}")
                    
                    min_price = similar_info.get('minPrice')
                    max_price = similar_info.get('maxPrice')
                    if similar_info.get('minPrice') == similar_info.get('maxPrice'):
                        context_parts.append(f"     💰 Giá: {min_price:,} VND")
                    else:
                        context_parts.append(f"     💰 Giá: {min_price:,} - {max_price:,} VND")
        
        context_parts.append("")
    
    return "\n".join(context_parts)


def verify_image_match_with_llm(base64_image1, base64_image2):
    """
    Sử dụng LLM đa phương thức để xác thực xem hai ảnh có cùng loại sản phẩm không.
    """
    print("Bắt đầu xác thực hình ảnh bằng LLM...")
    try:
        # Kiểm tra client có tồn tại không - NO FALLBACK ALLOWED
        if not client:
            print("CRITICAL ERROR: OpenAI client not available for image verification!")
            raise RuntimeError("OpenAI client required for image verification - no fallback allowed")
            
        response = client.chat.completions.create(
            # Sử dụng GPT-4 Vision model
            model="openai/gpt-4o-mini", 
            messages=[
                {
                    "role": "user",
                    "content": [
                        {
                            "type": "text",
                            "text": "Bạn là AI kiểm tra sản phẩm. Ảnh 1 là của khách hàng. Ảnh 2 là từ CSDL của chúng ta. Hai ảnh này có cùng một loại sản phẩm không (ví dụ: cùng là kính, cùng là giày)? Chỉ trả lời 'có' hoặc 'không'."
                        },
                        {
                            "type": "image_url",
                            "image_url": {
                                "url": "data:image/jpeg;base64," + base64_image1
                            },
                        },
                        {
                            "type": "image_url",
                            "image_url": {
                                "url": "data:image/jpeg;base64," + base64_image2
                            },
                        },
                    ],
                }
            ],
            max_tokens=10,
        )
        if not response.choices or len(response.choices) == 0:
            raise ValueError("API returned no choices")
        answer = response.choices[0].message.content.strip().lower()
        print("Câu trả lời của LLM: " + answer)
        # Trả về True nếu câu trả lời chứa từ "có"
        return "có" in answer
    except Exception as e:
        print("Lỗi khi xác thực bằng LLM: " + str(e))
        # Mặc định trả về False nếu có lỗi
        return False