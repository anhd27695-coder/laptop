# Hướng dẫn sử dụng Pagination - NextTech

## 📚 Tổng quan

Dự án có 3 kiểu pagination tùy chỉnh:

1. **tailwind.blade.php** - Pagination đầy đủ (mặc định)
2. **simple.blade.php** - Pagination đơn giản, căn giữa
3. **minimal.blade.php** - Pagination tối giản với border trên

---

## 🎨 Cách sử dụng

### 1. Pagination Mặc định (Tailwind)

**Sử dụng trong Controller:**
```php
public function index()
{
    $products = Product::paginate(12);
    return view('products.index', compact('products'));
}
```

**Sử dụng trong View:**
```blade
{{ $products->links() }}
```

**Kết quả:**
- Hiển thị đầy đủ thông tin: "Hiển thị 1 đến 12 trong tổng số 50 kết quả"
- Nút Previous/Next với icon
- Các số trang có thể click
- Responsive (mobile hiển thị đơn giản hơn)

---

### 2. Simple Pagination

**Sử dụng trong View:**
```blade
{{ $products->links('pagination::simple') }}
```

**Đặc điểm:**
- Căn giữa trang
- Hiển thị "Trang X / Y" trên mobile
- Phù hợp cho: Danh sách sản phẩm, blog posts
- Gọn gàng, hiện đại

---

### 3. Minimal Pagination

**Sử dụng trong View:**
```blade
{{ $products->links('pagination::minimal') }}
```

**Đặc điểm:**
- Border trên thay vì border xung quanh
- Phù hợp cho: Bảng dữ liệu admin, danh sách đơn hàng
- Tiết kiệm không gian
- Thanh lịch

---

## ⚙️ Tùy chỉnh số lượng items

```php
// 12 items mỗi trang
$products = Product::paginate(12);

// 20 items mỗi trang
$products = Product::paginate(20);

// Với query builder
$products = Product::where('is_active', true)
    ->orderBy('created_at', 'desc')
    ->paginate(15);
```

---

## 🔧 Tùy chỉnh thêm

### Thêm query parameters
```blade
{{ $products->appends(request()->query())->links() }}
```

### Giữ lại search/filter khi phân trang
```blade
{{ $products->appends(['search' => request('search'), 'category' => request('category')])->links() }}
```

### Thay đổi tên query parameter
```php
$products = Product::paginate(12, ['*'], 'page');
```

---

## 📱 Responsive Design

Tất cả 3 kiểu pagination đều responsive:

- **Desktop**: Hiển thị đầy đủ các số trang
- **Tablet**: Hiển thị một số trang chính
- **Mobile**: Chỉ hiển thị Previous/Next và trang hiện tại

---

## 🎯 Ví dụ thực tế

### Trang sản phẩm (Frontend)
```php
// ProductController.php
public function index()
{
    $products = Product::where('is_active', true)
        ->with(['category', 'brand'])
        ->paginate(12);
    
    return view('products.index', compact('products'));
}
```

```blade
<!-- products/index.blade.php -->
<div class="grid grid-cols-4 gap-6">
    @foreach($products as $product)
        @include('components.product-card')
    @endforeach
</div>

<div class="mt-12">
    {{ $products->links('pagination::simple') }}
</div>
```

### Trang quản trị (Admin)
```php
// AdminProductController.php
public function index()
{
    $products = Product::with(['category', 'brand'])
        ->latest()
        ->paginate(20);
    
    return view('admin.products.index', compact('products'));
}
```

```blade
<!-- admin/products/index.blade.php -->
<table class="w-full">
    <!-- Table content -->
</table>

{{ $products->links('pagination::minimal') }}
```

---

## 🎨 Màu sắc & Styling

Tất cả pagination sử dụng màu chủ đạo của NextTech:

- **Primary**: Blue-600 (#2563eb)
- **Hover**: Blue-50 background
- **Active**: Blue-600 background, white text
- **Disabled**: Gray-400

Bạn có thể tùy chỉnh trong file pagination tương ứng nếu cần.

---

## 📝 Lưu ý

1. **Performance**: Với dữ liệu lớn, nên dùng `simplePaginate()` thay vì `paginate()` để tăng tốc
2. **SEO**: Pagination links tự động có `rel="prev"` và `rel="next"`
3. **Accessibility**: Tất cả có `aria-label` và `role="navigation"`

---

## 🚀 Tips

```php
// Lấy tổng số trang
$totalPages = $products->lastPage();

// Lấy trang hiện tại
$currentPage = $products->currentPage();

// Kiểm tra có trang tiếp theo không
if ($products->hasMorePages()) {
    // ...
}

// Lấy URL trang tiếp theo
$nextUrl = $products->nextPageUrl();
```

---

Chúc bạn sử dụng thành công! 🎉
