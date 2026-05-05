import os
import faiss
import numpy as np
import pickle
from PIL import Image
from sentence_transformers import SentenceTransformer
import requests
from datetime import datetime
import io # Thêm thư viện io

# --- CẤU HÌNH ---
# API endpoint để lấy tất cả sản phẩm (có hỗ trợ phân trang)
API_ENDPOINT = "http://localhost:8000/api/products" 
MODEL_NAME = 'clip-ViT-B-32' # Mô hình AI để tạo vector cho ảnh

# Tên file output
FAISS_INDEX_FILE = 'image_faiss.index'
PRODUCT_MAP_FILE = 'product_map.pkl'

def get_all_products_from_api(api_url):
    """Lấy tất cả sản phẩm từ Laravel API."""
    try:
        print("Đang lấy dữ liệu sản phẩm từ API...")
        response = requests.get(api_url, timeout=15)
        response.raise_for_status() # Báo lỗi nếu request không thành công (status code không phải 2xx)
        products = response.json()
        
        print(f"Đã lấy được {len(products)} sản phẩm.")
        return products
    except requests.exceptions.RequestException as e:
        print("Lỗi khi gọi API sản phẩm: " + str(e))
        print("Vui lòng đảm bảo server Laravel (port 8000) đang chạy.")
        return None

def build_and_save_index():
    """
    Hàm chính: Lấy sản phẩm từ API, tạo embeddings cho ảnh, và lưu chỉ mục FAISS
    cùng với bản đồ liên kết sản phẩm (product map).
    """
    
    print("--- BẮT ĐẦU QUÁ TRÌNH LẬP CHỈ MỤC HÌNH ẢNH ---")
    
    # 1. Tải mô hình AI
    print("1. Đang tải mô hình AI '" + MODEL_NAME + "'...")
    try:
        model = SentenceTransformer(MODEL_NAME)
        print("✓ Mô hình đã được tải thành công.")
    except Exception as e:
        print("Lỗi khi tải mô hình: " + str(e) + ". Vui lòng kiểm tra kết nối mạng và thư viện sentence-transformers.")
        return

    # 2. Lấy dữ liệu sản phẩm từ API
    print("2. Đang lấy dữ liệu sản phẩm từ API: " + API_ENDPOINT + "...")
    products = get_all_products_from_api(API_ENDPOINT)
    
    if products is None:
        print("Dừng quá trình do không lấy được dữ liệu sản phẩm.")
        return

    print("✓ Đã lấy được thông tin của " + str(len(products)) + " sản phẩm.")

    # 3. Tải ảnh từ URL và chuẩn bị thông tin sản phẩm
    print("3. Đang xử lý và tải ảnh từ các URL...")
    images_to_process = []
    product_info_list = []
    
    for product in products:
        # Tạo slug từ tên sản phẩm nếu không có slug
        slug = product.get('slug')
        if not slug and product.get('name'):
            import re
            slug = re.sub(r'[^a-zA-Z0-9\s-]', '', product.get('name')).replace(' ', '-').lower()
            
        if product.get('imagePath') and slug:
            # Tạo URL đầy đủ cho hình ảnh
            image_path = product['imagePath']
            if image_path.startswith('/storage/'):
                image_url = "http://localhost:8000" + image_path
            else:
                image_url = "http://localhost:8000/storage/" + image_path
            
            try:
                # Tải nội dung ảnh từ URL
                response = requests.get(image_url, timeout=10)
                response.raise_for_status() # Kiểm tra nếu request thành công

                # Mở ảnh từ dữ liệu bytes tải về
                image = Image.open(io.BytesIO(response.content)).convert("RGB")
                
                images_to_process.append(image)
                # Lưu thông tin cần thiết: id, name, và slug để tạo link sau này
                product_info_list.append({
                    'id': product.get('id'),
                    'name': product.get('name'),
                    'slug': slug,
                    'description': product.get('description'),
                    'shortDescription': product.get('shortDescription'),
                    'stock': product.get('stock'),
                    'minPrice': product.get('price'),
                    'maxPrice': product.get('price'),
                    'ratingValue': product.get('rating'),
                    'brand': product.get('brand'),
                    'category': product.get('category'),
                    'image_url': image_url
                })

            except requests.exceptions.RequestException as e:
                print("   - Cảnh báo: Không thể tải ảnh từ URL: " + image_url + " | Lỗi: " + str(e))
        else:
            product_id = product.get('id', 'N/A')
            print("   - Bỏ qua sản phẩm ID " + str(product_id) + " vì thiếu imagePath hoặc slug.")


    if not images_to_process:
        print("Lỗi: Không tải được ảnh hợp lệ nào để xử lý. Vui lòng kiểm tra lại API và các đường dẫn ảnh.")
        return

    # 4. Tạo embeddings cho tất cả ảnh hợp lệ
    print("4. Đang tạo vector embedding cho " + str(len(images_to_process)) + " ảnh...")
    try:
        image_embeddings = model.encode(
            images_to_process,
            batch_size=32, 
            convert_to_numpy=True, 
            show_progress_bar=True
        )
    except Exception as e:
        print("Lỗi trong quá trình tạo embedding: " + str(e))
        return

    # 5. Xây dựng và lưu chỉ mục FAISS
    print("5. Đang xây dựng và lưu chỉ mục FAISS...")
    dimension = int(image_embeddings.shape[1])
    index = faiss.IndexFlatL2(dimension)
    index.add(image_embeddings.astype('float32'))
    faiss.write_index(index, FAISS_INDEX_FILE)
    print("✓ Đã lưu chỉ mục FAISS với " + str(index.ntotal) + " vector vào file: " + FAISS_INDEX_FILE)

    # 6. Tạo và lưu bản đồ sản phẩm
    # product_map sẽ có dạng: {0: {'id': ..., 'name': ..., 'slug': ...}, 1: {...}}
    product_map = {i: info for i, info in enumerate(product_info_list)}
    with open(PRODUCT_MAP_FILE, 'wb') as f:
        pickle.dump(product_map, f)
    print("✓ Đã lưu bản đồ sản phẩm (product map) vào file: " + PRODUCT_MAP_FILE)

    print("\n🎉--- QUÁ TRÌNH HOÀN TẤT! ---🎉")
    print("Hệ thống đã sẵn sàng để tìm kiếm bằng hình ảnh.")

if __name__ == '__main__':
    build_and_save_index()