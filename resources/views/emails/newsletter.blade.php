<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        @media only screen and (max-width: 600px) {
            .container { width: 100% !important; }
            .product-grid { width: 100% !important; display: block !important; }
            .product-item { width: 100% !important; margin-bottom: 20px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f7fa;">
    <!-- Wrapper -->
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f5f7fa; padding: 40px 20px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table class="container" width="650" cellpadding="0" cellspacing="0" style="background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                    
                    <!-- Header with Gradient -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 50px 40px; text-align: center; position: relative;">
                            <div style="background: rgba(255,255,255,0.1); border-radius: 50%; width: 80px; height: 80px; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;">
                                <h1 style="margin: 0; color: white; font-size: 40px;">💻</h1>
                            </div>
                            <h1 style="margin: 0 0 10px 0; color: white; font-size: 32px; font-weight: 700; letter-spacing: -0.5px;">NextTech Newsletter</h1>
                            <p style="margin: 0; color: rgba(255,255,255,0.95); font-size: 16px; font-weight: 400;">Laptop & Công Nghệ Hàng Đầu</p>
                        </td>
                    </tr>
                    
                    <!-- Greeting -->
                    <tr>
                        <td style="padding: 40px 40px 20px 40px;">
                            <p style="margin: 0; color: #1a202c; font-size: 18px; font-weight: 600;">
                                Xin chào {{ $subscriber->name ?: 'bạn' }} 👋
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            <div style="color: #4a5568; font-size: 16px; line-height: 1.8;">
                                {!! $content !!}
                            </div>
                        </td>
                    </tr>
                    
                    <!-- New Products Section -->
                    @if($newProducts->count() > 0)
                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            <!-- Section Header -->
                            <div style="margin-bottom: 30px;">
                                <h2 style="margin: 0 0 8px 0; color: #1a202c; font-size: 24px; font-weight: 700; display: inline-flex; align-items: center;">
                                    <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">🆕 Sản phẩm mới nhất</span>
                                </h2>
                                <div style="height: 3px; width: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 3px; margin-top: 8px;"></div>
                            </div>
                            
                            <!-- Products Grid -->
                            <table class="product-grid" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    @foreach($newProducts->take(2) as $index => $product)
                                    <td class="product-item" width="48%" style="padding: 0 {{ $index % 2 == 0 ? '10px 10px 0' : '0 0 10px' }}; vertical-align: top;">
                                        <table width="100%" cellpadding="0" cellspacing="0" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; transition: all 0.3s;">
                                            <!-- Product Image -->
                                            @if($product->main_image)
                                            <tr>
                                                <td style="padding: 0;">
                                                    <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                                                </td>
                                            </tr>
                                            @endif
                                            <!-- Product Info -->
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <h3 style="margin: 0 0 12px 0; font-size: 15px; font-weight: 600; color: #1a202c; line-height: 1.4;">
                                                        {{ Str::limit($product->name, 60) }}
                                                    </h3>
                                                    <div style="margin-bottom: 16px;">
                                                        @if($product->sale_price)
                                                        <span style="color: #e53e3e; font-size: 18px; font-weight: 700;">
                                                            {{ number_format($product->sale_price, 0, ',', '.') }}₫
                                                        </span>
                                                        <span style="color: #a0aec0; font-size: 14px; text-decoration: line-through; margin-left: 8px;">
                                                            {{ number_format($product->price, 0, ',', '.') }}₫
                                                        </span>
                                                        @else
                                                        <span style="color: #667eea; font-size: 18px; font-weight: 700;">
                                                            {{ number_format($product->price, 0, ',', '.') }}₫
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <a href="{{ route('products.show', $product->slug) }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; transition: all 0.3s;">
                                                        Xem chi tiết →
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    @if($index % 2 == 0 && !$loop->last)
                                    <td width="4%"></td>
                                    @endif
                                    @endforeach
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif
                    
                    <!-- Popular Products Section -->
                    @if($popularProducts->count() > 0)
                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            <!-- Section Header -->
                            <div style="margin-bottom: 30px;">
                                <h2 style="margin: 0 0 8px 0; color: #1a202c; font-size: 24px; font-weight: 700;">
                                    <span style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">🔥 Sản phẩm bán chạy</span>
                                </h2>
                                <div style="height: 3px; width: 60px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 3px; margin-top: 8px;"></div>
                            </div>
                            
                            <!-- Products Grid -->
                            <table class="product-grid" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    @foreach($popularProducts->take(2) as $index => $product)
                                    <td class="product-item" width="48%" style="padding: 0 {{ $index % 2 == 0 ? '10px 10px 0' : '0 0 10px' }}; vertical-align: top;">
                                        <table width="100%" cellpadding="0" cellspacing="0" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                            @if($product->main_image)
                                            <tr>
                                                <td style="padding: 0; position: relative;">
                                                    <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                                                    <div style="position: absolute; top: 12px; right: 12px; background: #f5576c; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                                        HOT
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="padding: 20px;">
                                                    <h3 style="margin: 0 0 12px 0; font-size: 15px; font-weight: 600; color: #1a202c; line-height: 1.4;">
                                                        {{ Str::limit($product->name, 60) }}
                                                    </h3>
                                                    <div style="margin-bottom: 16px;">
                                                        @if($product->sale_price)
                                                        <span style="color: #e53e3e; font-size: 18px; font-weight: 700;">
                                                            {{ number_format($product->sale_price, 0, ',', '.') }}₫
                                                        </span>
                                                        <span style="color: #a0aec0; font-size: 14px; text-decoration: line-through; margin-left: 8px;">
                                                            {{ number_format($product->price, 0, ',', '.') }}₫
                                                        </span>
                                                        @else
                                                        <span style="color: #f5576c; font-size: 18px; font-weight: 700;">
                                                            {{ number_format($product->price, 0, ',', '.') }}₫
                                                        </span>
                                                        @endif
                                                    </div>
                                                    <a href="{{ route('products.show', $product->slug) }}" style="display: inline-block; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600;">
                                                        Xem chi tiết →
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    @if($index % 2 == 0 && !$loop->last)
                                    <td width="4%"></td>
                                    @endif
                                    @endforeach
                                </tr>
                            </table>
                        </td>
                    </tr>
                    @endif
                    
                    <!-- Tips Section -->
                    <tr>
                        <td style="padding: 0 40px 40px 40px;">
                            <div style="background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%); border-left: 4px solid #3b82f6; padding: 24px; border-radius: 12px;">
                                <h3 style="margin: 0 0 16px 0; color: #1e40af; font-size: 18px; font-weight: 700; display: flex; align-items: center;">
                                    💡 Mẹo chọn laptop phù hợp
                                </h3>
                                <ul style="margin: 0; padding-left: 24px; color: #1e3a8a; font-size: 15px; line-height: 2;">
                                    <li><strong>Xác định nhu cầu:</strong> Văn phòng, gaming, đồ họa, lập trình</li>
                                    <li><strong>CPU:</strong> Intel Core i5/i7 hoặc AMD Ryzen 5/7 cho hiệu năng tốt</li>
                                    <li><strong>RAM:</strong> Tối thiểu 8GB, khuyến nghị 16GB trở lên</li>
                                    <li><strong>Ổ cứng:</strong> Ưu tiên SSD 256GB+ thay vì HDD</li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- CTA Button -->
                    <tr>
                        <td style="padding: 0 40px 40px 40px; text-align: center;">
                            <a href="{{ route('products.index') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; padding: 16px 48px; border-radius: 50px; font-weight: 700; font-size: 16px; box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); transition: all 0.3s;">
                                🛒 Khám phá tất cả laptop
                            </a>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background: #f7fafc; padding: 40px; text-align: center; border-top: 1px solid #e2e8f0;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <h3 style="margin: 0 0 8px 0; color: #1a202c; font-size: 18px; font-weight: 700;">NextTech</h3>
                                        <p style="margin: 0; color: #718096; font-size: 14px;">Laptop & Công Nghệ Hàng Đầu</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <p style="margin: 0 0 8px 0; color: #4a5568; font-size: 14px;">
                                            📧 support@nexttech.com | 📞 1900-xxxx
                                        </p>
                                        <p style="margin: 0; color: #718096; font-size: 13px;">
                                            41A Đ. Phú Diễn, Bắc Từ Liêm, Hà Nội
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <p style="margin: 0 0 12px 0; color: #a0aec0; font-size: 12px;">
                                            Bạn nhận được email này vì đã đăng ký nhận tin từ NextTech
                                        </p>
                                        <a href="{{ $unsubscribeUrl }}" style="color: #667eea; text-decoration: none; font-size: 13px; font-weight: 600;">
                                            Hủy đăng ký →
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p style="margin: 0; color: #cbd5e0; font-size: 11px;">
                                            © {{ date('Y') }} NextTech. All rights reserved.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
