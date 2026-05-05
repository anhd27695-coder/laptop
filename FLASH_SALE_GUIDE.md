# 🔥 Hệ thống Flash Sale - Hướng dẫn sử dụng

Hệ thống Flash Sale cho phép bạn tạo và quản lý các chương trình giảm giá sốc với đâyđủ tính năng.

## ✨ Tính năng chính

### 1. **Tạo & Quản lý Flash Sale**
- Tạo Flash Sale mới với thời gian bắt đầu/kết thúc cụ thể
- Đặt mức giảm giá tối đa cho chương trình
- Tải lên banner hình ảnh cho Flash Sale
- Kích hoạt/Tắt Flash Sale bất kỳ lúc nào

### 2. **Quản lý Sản phẩm trong Flash Sale**
- Thêm sản phẩm vào Flash Sale
- Đặt giá Flash Sale khác với giá chính thức
- Quản lý số lượng tồn kho cho mỗi sản phẩm
- Cập nhật số lượng đã bán theo thời gian thực
- Sắp xếp thứ tự hiển thị sản phẩm (priority)

### 3. **Hiển thị Real-time**
- Bộ đếm ngược (Countdown) theo thời gian thực
- Thanh tiến trình bán hàng động
- Hiển thị giá gốc và giá Flash
- Trên trang Flash Sale chỉ hiện card sản phẩm; hình ảnh và tên **không** có liên kết đến trang chi tiết. Một nút/Icon “Thêm vào giỏ hàng” sẽ được hiển thị ngay trên card để người dùng mua trực tiếp.
- Trạng thái hết hàng tự động

### 4. **Thống kê & Phân tích**
- Tổng số sản phẩm bán được
- Doanh thu từ Flash Sale
- Phần trăm bán hàng từng sản phẩm
- Thời gian còn lại cho Flash Sale

## 🚀 Hướng dẫn sử dụng

### A. Thêm Sản phẩm vào Flash Sale

1. **Vào chi tiết Flash Sale** (Nhấp vào tên Flash Sale)
2. **Tìm mục "Thêm sản phẩm vào Flash Sale"**
3. **Điền thông tin:**
   - **Chọn sản phẩm**: Chọn từ dropdown
   - **Giá gốc**: Giá ban đầu của sản phẩm (₫)
   - **Giá Flash**: Giá giảm giá cho Flash Sale (₫)
   - **Số lượng**: Số lượng tồn kho cho Flash Sale
   - **Thứ tự hiển thị**: Số lớn hơn = hiển thị trước

4. **Nhấp "Thêm"**

> **Ghi chú**: Hệ thống sẽ tự động tính toán phần trăm giảm giá

### B. Chỉnh Sửa Sản phẩm trong Flash Sale

1. **Ở bảng "Các sản phẩm trong Flash Sale"**
2. **Nhấp nút "Chỉnh sửa"** (biểu tượng bút chì)
3. **Cập nhật:**
   - Giá Flash mới
   - Số lượng tồn kho
   - Thứ tự hiển thị
   - Kích hoạt/Tắt sản phẩm

4. **Nhấp "Lưu"**

### C. Cập nhật Số lượng Đã bán

1. **Ở bảng "Các sản phẩm trong Flash Sale"**
2. **Nhấp nút "Cập nhật bán"** (biểu tượng tròn mũi tên)
3. **Nhập số lượng đã bán**
4. **Nhấp "Cập nhật"**

### C. Mua hàng từ Flash Sale

1. Người dùng truy cập trang Flash Sale. Mỗi card chỉ dùng để hiển thị; không thể nhấp vào ảnh hoặc tên để vào trang sản phẩm.
2. Nếu chương trình và sản phẩm vẫn còn hiệu lực (chưa hết giờ, còn kho), nút “Thêm vào giỏ hàng” sẽ hoạt động. Nút đã hết hàng/giảm giá sẽ bị vô hiệu hóa và hiển thị “Flash Sale đã kết thúc”.
3. Khi nhấn, hệ thống kiểm tra lại thời gian và tồn kho flash sale. Nếu hợp lệ, sản phẩm được đẩy vào giỏ hàng kèm `flash_sale_id`, `flash_price` và `quantity` (mặc định 1). Giá lưu trong giỏ là flash_price.
4. Trong giỏ hàng, mục mua từ flash sale có biểu tượng/gắn nhãn “Flash Sale”, giá gốc gạch ngang và giá flash nổi bật. Tổng tiền tính từ giá flash_price, không truy vấn lại giá gốc từ bảng `products`.
5. Khi đơn hàng được tạo, nếu có mặt hàng flash sale sẽ ghi `flash_sale_id` và `flash_price` vào `order_items`. Sau khi thanh toán thành công, `flash_sale_products.sold_quantity` được cập nhật. Khi hết giờ hoặc hết hàng, giao diện Flash Sale tự động vô hiệu hóa nút thêm.

### D. Xóa Sản phẩm khỏi Flash Sale

1. **Ở bảng "Các sản phẩm trong Flash Sale"**
2. **Nhấp nút "Xóa"** (biểu tượng thùng rác)
3. **Xác nhận xóa**

## 📊 Hiển thị trên Frontend

Flash Sale sẽ được hiển thị trên trang chủ với:

```
⚡ FLASH SALE
  Chương trình giảm giá cực sốc
  
[Countdown: DD:HH:MM:SS]
[Banner hình ảnh]
[Lưới sản phẩm 4 cột]
- Tên sản phẩm
- Hình ảnh
- Giá gốc (gạch ngang)
- Giá Flash (màu đỏ)
- Thanh tiến trình bán
```

## 🔌 API Endpoint

### Lấy Flash Sale hiện tại

```
GET /api/flash-sales/active
```

**Response:**
```json
{
  "id": 1,
  "name": "Flash Sale Tháng 3",
  "description": "Giảm giá cực sốc",
  "start_at": "2026-03-08T10:00:00Z",
  "end_at": "2026-03-09T10:00:00Z",
  "status": "active",
  "time_remaining": "1 giờ nữa",
  "total_sales": 245,
  "products": [
    {
      "id": 1,
      "product": {
        "id": 1,
        "name": "Laptop Gaming ASUS",
        "main_image": "storage/..."
      },
      "original_price": 25000000,
      "flash_price": 20000000,
      "discount_percentage": 20,
      "remaining_stock": 15,
      "sold_quantity": 35,
      "stock_percentage": 70,
      "is_out_of_stock": false
    }
  ]
}
```

## ⚙️ Cấu hình

### Mô hình dữ liệu

**Bảng `flash_sales`:**
- `id` - ID Flash Sale
- `name` - Tên chương trình
- `description` - Mô tả
- `start_at` - Thời gian bắt đầu
- `end_at` - Thời gian kết thúc
- `is_active` - Kích hoạt/Tắt
- `banner_image` - Đường dẫn hình ảnh
- `max_discount_percentage` - Giảm giá tối đa
- `created_at`, `updated_at` - Timestamps

**Bảng `flash_sale_products`:**
- `id` - ID
- `flash_sale_id` - ID Flash Sale (FK)
- `product_id` - ID Sản phẩm (FK)
- `original_price` - Giá gốc
- `flash_price` - Giá Flash
- `discount_percentage` - Phần trăm giảm giá
- `stock_quantity` - Số lượng tồn kho
- `sold_quantity` - Số lượng đã bán
- `priority` - Thứ tự hiển thị
- `is_active` - Kích hoạt/Tắt
- `created_at`, `updated_at` - Timestamps

## 📝 Ví dụ thực tế

### Scenario: Flash Sale Laptop Gaming

**Bước 1: Tạo Flash Sale**
- Tên: "Flash Sale Laptop Gaming Tháng 3"
- Thời gian: 8/3/2026 10:00 - 9/3/2026 10:00
- Giảm giá max: 70%
- Banner: Hình ảnh laptop gaming

**Bước 2: Thêm sản phẩm**
1. **Laptop ASUS ROG**
   - Giá gốc: 50,000,000₫
   - Giá Flash: 30,000,000₫ (-40%)
   - Số lượng: 50
   - Thứ tự: 100 (hiển thị đầu tiên)

2. **MSI Bravo**
   - Giá gốc: 35,000,000₫
   - Giá Flash: 24,500,000₫ (-30%)
   - Số lượng: 30
   - Thứ tự: 90

3. **Predator Gaming**
   - Giá gốc: 45,000,000₫
   - Giá Flash: 27,000,000₫ (-40%)
   - Số lượng: 25
   - Thứ tự: 80

## 🎯 Best Practices

1. **Lên kế hoạch trước**: Tạo Flash Sale ít nhất 1 ngày trước
2. **Giảm giá hợp lý**: Không giảm quá 70% để không mất lợi nhuận
3. **Số lượng cân nhắc**: Đặt số lượng phù hợp với khả năng cung cấp
4. **Thứ tự sản phẩm**: Đặt sản phẩm bestseller lên trước
5. **Cập nhật real-time**: Theo dõi số lượng bán và cập nhật thường xuyên
6. **Banner hấp dẫn**: Sử dụng ảnh chất lượng cao cho banner

## 🐛 Khắc phục sự cố

### Flash Sale không hiển thị
- Kiểm tra `is_active` = true
- Kiểm tra thời gian hiện tại có trong khoảng `start_at` - `end_at`
- Kiểm tra có sản phẩm `is_active` = true trong Flash Sale

### Countdown hiển thị sai
- Kiểm tra timezone server
- Refresh trang để reset JavaScript

### Hình ảnh sản phẩm không hiển thị
- Kiểm tra file tồn tại trong `storage/...`
- Chạy: `php artisan storage:link`

## 📞 Hỗ trợ

Nếu có bất kỳ vấn đề nào, vui lòng liên hệ đội hỗ trợ hoặc gởi báo cáo lỗi.

---

**Phiên bản**: 1.0  
**Cập nhật lần cuối**: 8/3/2026
