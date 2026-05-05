# Hướng dẫn cài đặt và chạy Chatbot

## Yêu cầu hệ thống
- Python 3.8 trở lên
- pip (Python package manager)
- MySQL database (đã được cấu hình trong Laravel)

## Bước 1: Cài đặt Python Dependencies

Mở terminal/command prompt và di chuyển vào thư mục chatbot:

```bash
cd e:\NextTech\chatbot
```

Cài đặt các thư viện cần thiết:

```bash
pip install -r requirements.txt
```

**Lưu ý:** Quá trình cài đặt có thể mất 10-20 phút do cần tải các model AI lớn (torch, transformers, sentence-transformers).

## Bước 2: Cấu hình môi trường

Tạo file `.env` trong thư mục `chatbot` với nội dung sau:

```env
# OpenAI API Configuration
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_BASE_URL=https://api.openai.com/v1

# Hoặc sử dụng DeepSeek (rẻ hơn)
# OPENAI_BASE_URL=https://api.deepseek.com/v1

# Flask Configuration
FLASK_ENV=development
FLASK_DEBUG=True
FLASK_PORT=5000

# Database Configuration (sẽ tự động đọc từ Laravel .env)
# Không cần cấu hình thêm nếu đã có Laravel .env
```

## Bước 3: Khởi tạo FAISS Index (Lần đầu tiên)

Chạy script để tạo index từ database:

```bash
python setup_faiss.py
```

Script này sẽ:
- Kết nối đến MySQL database của Laravel
- Đọc dữ liệu sản phẩm
- Tạo embeddings cho tất cả sản phẩm
- Lưu FAISS index vào file

**Lưu ý:** Quá trình này có thể mất 5-10 phút tùy thuộc vào số lượng sản phẩm.

## Bước 4: Chạy Chatbot Server

### Chạy trong môi trường development:

```bash
python app.py
```

Hoặc sử dụng Flask CLI:

```bash
flask run --host=0.0.0.0 --port=5000
```

### Chạy trong môi trường production (Windows):

```bash
waitress-serve --host=0.0.0.0 --port=5000 app:app
```

### Chạy trong môi trường production (Linux/Mac):

```bash
gunicorn --bind 0.0.0.0:5000 --workers 4 --timeout 120 app:app
```

## Bước 5: Kiểm tra Chatbot

1. Mở trình duyệt và truy cập: http://localhost:8000 (Laravel website)
2. Bạn sẽ thấy icon chatbot ở góc dưới bên phải màn hình
3. Click vào icon để mở chatbot
4. Thử chat với bot!

## Các tính năng của Chatbot

### 1. Tư vấn sản phẩm
```
Ví dụ: "Tôi muốn mua tai nghe không dây"
```

### 2. Tìm kiếm theo giá
```
Ví dụ: "Tai nghe dưới 2 triệu"
```

### 3. Tìm kiếm theo thương hiệu
```
Ví dụ: "Có những thương hiệu nào?"
```

### 4. Mua hàng trực tiếp
```
Ví dụ: "Tôi muốn mua Sony WH-1000XM4 màu đen"
```

### 5. Tìm kiếm bằng hình ảnh
- Click vào icon hình ảnh
- Upload ảnh sản phẩm
- Bot sẽ tìm sản phẩm tương tự

## Cấu trúc thư mục

```
chatbot/
├── app.py                      # Main Flask application
├── config.py                   # Cấu hình chung
├── laravel_config.py          # Đọc config từ Laravel
├── requirements.txt           # Python dependencies
├── .env                       # Environment variables
│
├── rag_utils.py              # RAG utilities cho text search
├── image_search.py           # Image search utilities
├── intent_classification.py  # Phân loại ý định người dùng
├── review_summary.py         # Tóm tắt đánh giá
├── cache_system.py           # Hệ thống cache
│
├── setup_faiss.py            # Script khởi tạo FAISS index
├── image_indexer.py          # Indexing cho hình ảnh
│
├── faiss_index.index         # FAISS index cho text (auto-generated)
├── image_faiss.index         # FAISS index cho images (auto-generated)
├── chunks_with_metadata.pkl  # Metadata cache (auto-generated)
└── product_map.pkl           # Product mapping (auto-generated)
```

## Troubleshooting

### Lỗi: "ModuleNotFoundError"
```bash
# Cài đặt lại dependencies
pip install -r requirements.txt --force-reinstall
```

### Lỗi: "Connection refused" khi chat
- Kiểm tra chatbot server đã chạy chưa (http://localhost:5000)
- Kiểm tra firewall có chặn port 5000 không

### Lỗi: "Database connection failed"
- Kiểm tra MySQL đã chạy chưa
- Kiểm tra thông tin database trong Laravel `.env`
- Chạy lại: `python laravel_config.py` để test connection

### Chatbot trả lời chậm
- Lần đầu tiên sẽ chậm do load model
- Các lần sau sẽ nhanh hơn nhờ cache
- Có thể tăng số workers trong production

### Cập nhật dữ liệu sản phẩm
Khi có sản phẩm mới trong database, chạy lại:
```bash
python setup_faiss.py
```

## API Endpoints

Chatbot cung cấp các API endpoints sau:

- `POST /ask` - Chat với text
- `POST /askimg` - Chat với hình ảnh
- `POST /search` - Tìm kiếm sản phẩm
- `GET /stats` - Thống kê database
- `POST /session/new` - Tạo session mới
- `GET /session/<id>/history` - Lấy lịch sử chat
- `POST /session/<id>/clear` - Xóa lịch sử chat

## Cấu hình nâng cao

### Thay đổi port chatbot
Sửa trong `chatbot/app.py`:
```python
if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
```

Và trong `resources/views/components/chatbot.blade.php`:
```javascript
const CHATBOT_API_URL = 'http://localhost:5000';
```

### Tối ưu hiệu suất
1. Tăng số workers (production):
```bash
gunicorn --workers 8 --timeout 120 app:app
```

2. Sử dụng Redis cache (nâng cao)
3. Deploy lên cloud (AWS, GCP, Azure)

## Liên hệ hỗ trợ

Nếu gặp vấn đề, vui lòng:
1. Kiểm tra logs trong terminal
2. Xem file `chatbot/logs/` (nếu có)
3. Liên hệ team phát triển
