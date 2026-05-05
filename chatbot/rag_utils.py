import numpy as np
from ultils import(
    encrypt_data
)
from urllib.parse import quote, urlencode
from laravel_config import LARAVEL_APP_URL, FRONTEND_URL

 
def search_with_metadata_filtering(query, top_k=5, filters=None, app=None):
    """
    Tìm kiếm với filtering theo metadata - Enhanced cho ProductResponse
    """
    
    index = app.config.get('index')
    chunks_data = app.config.get('chunks_data')
    embedder = app.config.get('embedder')
    
    if not index or not embedder:
        print("Lỗi: Text index hoặc embedding model chưa được tải.")
        return []
        
    # Tạo query embedding
    query_embedding = embedder.encode([query], convert_to_numpy=True)
    
    # Tìm kiếm trong FAISS (lấy nhiều hơn để có đủ sau khi filter)
    search_size = min(top_k * 5, len(chunks_data['chunks']))
    distances, indices = index.search(query_embedding, search_size)
    
    results = []
    seen_products = set()  # Để tránh duplicate products
    
    for i, idx in enumerate(indices[0]):
        if idx >= len(chunks_data['chunks']):
            print(f"Warning: Index {idx} out of range for chunks list (length {len(chunks_data['chunks'])})")
            continue
        chunk_data = chunks_data['chunks'][idx]
        metadata = chunk_data['metadata']
        
        source_endpoint = metadata.get('source_endpoint', '')
        if source_endpoint:
            expected_endpoint = f"{LARAVEL_APP_URL}/api/products"
            if not expected_endpoint in source_endpoint.lower():
                continue
        
        # Áp dụng filters nếu có
        if filters:
            skip = False
            for key, value in filters.items():
                if key == 'price_range':
                    # Special handling cho price range
                    min_price = metadata.get('min_price')
                    max_price = metadata.get('max_price')
                    if min_price is not None and max_price is not None:
                        if not (value[0] <= max_price and value[1] >= min_price):
                            skip = True
                            break
                elif key == 'product_name':
                    product_name = metadata.get('product_name', '').lower()
                    if not any(name.lower() in product_name for name in value):
                        skip = True
                        break
                    
                elif key == 'in_stock_only':
                    if value and not metadata.get('in_stock', False):
                        skip = True
                        break
                    
                elif key == 'min_rating':
                    rating = metadata.get('rating_value')
                    if rating is None or rating < value:
                        skip = True
                        break
                elif key == 'categories':
                    # Check if any category matches
                    product_categories = metadata.get('category_names', [])
                    if not any(cat in product_categories for cat in value):
                        skip = True
                        break
                elif key == 'brands':
                    brand_name = metadata.get('brand_name')
                    if brand_name not in value:
                        skip = True
                        break
                elif key == 'variants':
                    # Filter by variants (color, size, etc.)
                    product_variants = metadata.get('variants', [])
                    
                    # Check if any of the required variants match
                    variant_matches = False
                    for required_variant in value:
                        required_attr_name = required_variant.get('attributeName', '').lower()
                        required_attr_value = required_variant.get('attributeValue', '').lower()
                        
                        print("attributeName")
                        print(required_attr_name)
                        print(required_attr_value)

                        # Check if this variant exists in product
                        for product_variant in product_variants:
                            product_attr_name = product_variant.get('attributeName', '').lower()
                            product_attr_value = product_variant.get('attributeValue', '').lower()
                            
                            if (product_attr_name == required_attr_name and 
                                product_attr_value == required_attr_value):
                                variant_matches = True
                                break
                        
                        if variant_matches:
                            break
                
                    if not variant_matches:
                        skip = True
                        break
                    
                elif key == 'attributes':
                    # Filter by attribute names only
                    attr_names = metadata.get('attribute_names', [])
                    
                    if isinstance(value, list):
                        # Filter by attribute names
                        if not any(attr in attr_names for attr in value):
                            skip = True
                            break
                    else:
                        # Single attribute name
                        if value not in attr_names:
                            skip = True
                            break
                else:
                    # Standard equality check
                    if key in metadata and metadata[key] != value:
                        skip = True
                        break
            
            if skip:
                continue
        
        # Calculate enhanced relevance score
        base_score = 1 / (1 + distances[0][i])
        
        # Boost score based on metadata
        boost_factor = 1.0
        
        # Boost for in-stock products
        if metadata.get('in_stock', False):
            boost_factor *= 1.2
        
        # Boost for high-rated products
        rating = metadata.get('rating_value')
        if rating and rating >= 4.0:
            boost_factor *= 1.1
        
        # Boost for products with rich attribute data
        if len(metadata.get('attribute_names', [])) > 3:
            boost_factor *= 1.05
        
        final_score = base_score * boost_factor
        
        results.append({
            'text': chunk_data['text'],
            'metadata': metadata,
            'distance': distances[0][i],
            'relevance_score': final_score
        })
        
        if len(results) >= top_k:
            break
    
    # Sort by final relevance score
    results.sort(key=lambda x: x['relevance_score'], reverse=True)
    
    return results[:top_k]


def get_products_statistics(app=None):
    chunks_data = app.config.get('chunks_data')
    
    
    try:
        # chunks_data đã được tải toàn cục
        if not chunks_data:
            return {"error": "Vector store not found. Please run setup_vector_store_with_metadata first."}

        metadata_list = chunks_data['metadata']
        
        stats = {
            'total_chunks': len(metadata_list),
            'brands': {},
            'categories': {},
            'price_ranges': [],
            'in_stock_count': 0,
            'out_of_stock_count': 0,
            'avg_rating': 0,
            'rating_count': 0
        }
        
        unique_brands = set()  # Để đếm thương hiệu duy nhất
        
        for metadata in metadata_list:
            # Brand stats
            brand_name = metadata.get('brand_name')
            if brand_name and brand_name not in unique_brands:
                unique_brands.add(brand_name)
                stats['brands'][brand_name] = stats['brands'].get(brand_name, 0) + 1
            
            # Category stats
            categories = metadata.get('category_names', [])
            for cat in categories:
                stats['categories'][cat] = stats['categories'].get(cat, 0) + 1
            
            # Price stats
            min_price = metadata.get('min_price')
            max_price = metadata.get('max_price')
            if min_price is not None and max_price is not None:
                stats['price_ranges'].append((min_price, max_price))
            
            # Stock stats
            if metadata.get('in_stock'):
                stats['in_stock_count'] += 1
            else:
                stats['out_of_stock_count'] += 1
            
            # Rating stats
            rating = metadata.get('rating_value')
            if rating is not None:
                stats['avg_rating'] += rating
                stats['rating_count'] += 1
        
        if stats['rating_count'] > 0:
            stats['avg_rating'] = stats['avg_rating'] / stats['rating_count']
        
        # Thêm số lượng thương hiệu
        stats['total_brands'] = len(unique_brands)
        stats['brand_list'] = list(unique_brands)
        
        return stats
        
    except Exception as e:
        return {"error": "An error occurred: " + str(e)}
    
    
def search_general_content(query, top_k=3, app=None):
    """
    Tìm kiếm nội dung chung không áp dụng metadata filtering
    Dành cho general_query như chính sách, dịch vụ, thông tin cửa hàng
    """
    
    index = app.config.get('index')
    chunks_data = app.config.get('chunks_data')
    embedder = app.config.get('embedder')
    
    if not index or not embedder:
        print("Lỗi: Text index hoặc embedding model chưa được tải.")
        return []

    # Tạo query embedding
    query_embedding = embedder.encode([query], convert_to_numpy=True)
    
    # Tìm kiếm trong FAISS
    distances, indices = index.search(query_embedding, top_k)
    
    results = []
    for i, idx in enumerate(indices[0]):
        if idx >= len(chunks_data['chunks']):
            print(f"Warning: Index {idx} out of range for chunks list (length {len(chunks_data['chunks'])})")
            continue
        chunk_data = chunks_data['chunks'][idx]
        
        # Tính toán relevance score đơn giản
        relevance_score = 1 / (1 + distances[0][i])
        
        results.append({
            'text': chunk_data['text'],
            'metadata': chunk_data['metadata'],
            'distance': distances[0][i],
            'relevance_score': relevance_score
        })
    
    return results


def create_enhanced_context(results):
    """
    Tạo context chi tiết từ search results với metadata
    """

    context_parts = []
    
    for i, result in enumerate(results, 1):
        metadata = result['metadata']
        text = result['text']
        
        product_info = []
        
        if metadata.get('product_name'):
            product_info.append("📦 Tên sản phẩm: " + metadata['product_name'])
        
        if metadata.get('brand_name'):
            product_info.append("🏷️ Thương hiệu: " + metadata['brand_name'])
        
        image_url = metadata.get('image_url')
        if image_url:
            # Đảm bảo URL ảnh có /storage/ prefix
            if image_url.startswith('/storage/'):
                image_link = f"{LARAVEL_APP_URL}{image_url}"
            else:
                image_link = f"{LARAVEL_APP_URL}/storage/{image_url}"
            product_info.append("🖼️ Link hình ảnh sản phẩm: " + image_link)
        
        product_id = metadata.get('product_id')
        if product_id:
            product_link = f"{FRONTEND_URL}/products/{product_id}"
            product_info.append("🔗 Link chi tiết sản phẩm: " + product_link)
        
        min_price = metadata.get('min_price')
        max_price = metadata.get('max_price')
        if min_price is not None and max_price is not None:
            if min_price == max_price:
                product_info.append("💰 Giá: {:,} VND".format(float(min_price)))
            else:
                product_info.append("💰 Giá: {:,} - {:,} VND".format(float(min_price), float(max_price)))
        
        stock = metadata.get('stock_quantity')
        if stock is not None:
            status = "✅ Còn hàng" if stock > 0 else "❌ Hết hàng"
            product_info.append(f"📊 Tình trạng: {status} ({stock} sản phẩm)")
        
        rating = metadata.get('rating_value')
        if rating:
            product_info.append("⭐ Đánh giá: " + str(rating) + "/5 sao")
        
       
        
        categories = metadata.get('category_names', [])
        if categories:
            product_info.append("📂 Danh mục: " + ', '.join(categories))
        
        attributes = metadata.get('attribute_names', [])
        if attributes:
            product_info.append("🔧 Thông số: " + ', '.join(attributes[:5]))
        
        if metadata.get('tag_names'):
            product_info.append("🏷️ Tags: " + ', '.join(metadata['tag_names'][:3]))
        
        context_entry = "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
        context_entry += f"📌 SẢN PHẨM {i}\n"
        context_entry += "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
        context_entry += "\n".join(product_info)
        context_entry += "\n\n📝 Mô tả chi tiết:\n" + text
        context_entry += f"\n\n✓ Độ liên quan: {result['relevance_score']:.1%}"
        
        context_parts.append(context_entry)
    
    return "\n" + "="*50 + "\n".join(context_parts)

def create_enhanced_context_for_order(results, quantity):
    """
    Tạo context chi tiết từ search results với metadata
    """
    context_parts = []
    
    for i, result in enumerate(results, 1):
        metadata = result['metadata']        
        product_info = []
        
        if metadata.get('product_name'):
            product_info.append("📦 Tên sản phẩm: " + metadata['product_name'])
        
        if metadata.get('brand_name'):
            product_info.append("🏷️ Thương hiệu: " + metadata['brand_name'])
            
        image_url = metadata.get('image_url')
        if image_url:
            image_link = f"{LARAVEL_APP_URL}{image_url}"
            product_info.append("🖼️ Link ảnh sản phẩm: " + image_link)
        
        # Tính giá theo số lượng
        min_price = metadata.get('min_price')
        max_price = metadata.get('max_price')
        if min_price is not None and max_price is not None:
            total_min_price = min_price * quantity
            total_max_price = max_price * quantity
            if min_price == max_price:
                product_info.append("💰 Giá: {:,} VND".format(float(total_min_price)))
            else:
                product_info.append("💰 Giá: {:,} - {:,} VND".format(float(total_min_price), float(total_max_price)))
        
        # Thêm số lượng mua
        product_info.append("🔢 Số lượng mua: {}".format(quantity))
        
        # Xử lý variants - CUSTOM FORMAT
        variants = metadata.get('variants', [])
        if variants:
            # Nhóm variants theo variantId để tạo từng object variant hoàn chỉnh
            variant_objects = {}
            
            for variant in variants:
                variant_id = variant.get('variantId', '')
                attr_name = variant.get('attributeName', '').lower()
                attr_value = variant.get('attributeValue', '')
                
                if variant_id not in variant_objects:
                    variant_objects[variant_id] = {}
                
                variant_objects[variant_id][attr_name] = attr_value
            
            # Tạo danh sách variant objects với links
            variant_list = []
            for variant_id, attributes in variant_objects.items():
                # Tạo checkout link
                data_to_encrypt = {
                    "coupon": None,
                    "discountAmount": 0,
                    "isCustomized": False,
                    "items": [
                        {
                            "quantity": quantity,
                            "variant": variant_id
                        }
                    ]
                }
                
                encrd = encrypt_data(data_to_encrypt)
                link = f"{FRONTEND_URL}/checkout?encrd={encrd}"
                
                # Tạo object variant
                variant_obj_parts = []
                for attr_name, attr_value in attributes.items():
                    variant_obj_parts.append("{}:{}".format(attr_name, attr_value))
                
                # Thêm link
                variant_obj_parts.append("linkCheckOut:\"{}\"".format(link))
                
                
                        
                # Format: {color:trang, size:38, link:"..."}
                variant_str = "{" + ", ".join(variant_obj_parts) + "}"
                variant_list.append(variant_str)
            
            if variant_list:
                product_info.append("Biến thể: [" + ", ".join(variant_list) + "]")
        
        stock = metadata.get('stock_quantity')
        if stock is not None:
            status = "✅ Còn hàng" if stock > 0 else "❌ Hết hàng"
            product_info.append(f"📊 Tình trạng: {status} ({stock} sản phẩm)")
        
        # Thêm rating nếu có
        if metadata.get('rating_value') is not None:
            product_info.append("⭐ Đánh giá: {}/5".format(metadata['rating_value']))
        
        # Thêm description ngắn nếu có
        if metadata.get('short_description'):
            product_info.append("📝 Mô tả: " + metadata['short_description'])
        
        # Tạo context entry
        context_entry = "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
        context_entry += f"🛒 SẢN PHẨM {i}\n"
        context_entry += "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
        context_entry += "\n".join(product_info)
        context_entry += f"\n\n✓ Độ liên quan: {result['relevance_score']:.1%}"
        
        context_parts.append(context_entry)
    
    return "\n" + "="*50 + "\n".join(context_parts)


def create_general_context(results):
    """
    Tạo context đơn giản cho general queries
    """
    context_parts = []
    
    for i, result in enumerate(results, 1):
        text = result['text']
        
        context_entry = "=== THÔNG TIN " + str(i) + " ===\n"
        context_entry += text + "\n"
        context_entry += "Độ liên quan: {:.3f}\n".format(result['relevance_score'])
        
        context_parts.append(context_entry)
    
    return "\n" + "="*50 + "\n".join(context_parts)