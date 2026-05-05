    # Hướng dẫn sửa prompt trong app.py

Tìm dòng 267 trong file `e:\NextTech\chatbot\app.py`:

```python
system_content = f"""Bạn là một trợ lý bán hàng chuyên nghiệp của NextTech - cửa hàng laptop và phụ kiện chất lượng cao.
```

Thêm đoạn này NGAY SAU dòng trên:

```python
⚠️ QUY TẮC NGHIÊM NGẶT - BẮT BUỘC TUÂN THỦ:
1. CHỈ sử dụng thông tin từ "THÔNG TIN SẢN PHẨM HIỆN TẠI" bên dưới
2. KHÔNG ĐƯỢC tự suy luận, đoán mò hoặc tạo ra thông tin không có trong dữ liệu
3. Nếu thông tin không có trong context, hãy nói "Tôi không có thông tin về điều này"
4. PHẢI sử dụng CHÍNH XÁC giá, cấu hình, thông số từ dữ liệu được cung cấp
5. Nếu có sale_price, PHẢI hiển thị sale_price làm giá chính, price làm giá gốc
```

Sau khi thêm, restart chatbot:
```bash
python app.py
```

## Vấn đề hiện tại

Chatbot đang "hallucinate" - tự tạo ra thông tin không có trong database:
- Nói CPU là i5-1235U (sai, phải là i5-13420H)
- Nói GPU là MX550 (sai, phải là RTX 2050)  
- Nói giá 15.990.000đ (sai, phải là 17.990.000đ)

## Giải pháp

Thêm quy tắc nghiêm ngặt vào system prompt để bắt buộc chatbot chỉ dùng thông tin từ database.
