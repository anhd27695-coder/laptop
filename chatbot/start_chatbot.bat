@echo off
chcp 65001 >nul
echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║         HƯỚNG DẪN KHỞI ĐỘNG CHATBOT - BƯỚC CUỐI           ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

echo [Bước 1] Tạo file .env từ .env.example
echo ─────────────────────────────────────────────────────────────
if not exist .env (
    echo Đang copy .env.example thành .env...
    copy .env.example .env >nul
    echo ✅ Đã tạo file .env thành công!
    echo.
    echo ⚠️  LƯU Ý: API key đã được cấu hình sẵn trong .env.example
    echo    Bạn có thể sử dụng ngay hoặc thay đổi nếu cần.
) else (
    echo ✅ File .env đã tồn tại
)
echo.

echo [Bước 2] Kiểm tra Python
echo ─────────────────────────────────────────────────────────────
python --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Python chưa được cài đặt!
    echo 📥 Tải Python tại: https://www.python.org/downloads/
    pause
    exit /b 1
)
python --version
echo ✅ Python đã sẵn sàng
echo.

echo [Bước 3] Cài đặt Dependencies
echo ─────────────────────────────────────────────────────────────
echo Kiểm tra Flask...
pip show flask >nul 2>&1
if errorlevel 1 (
    echo ⏳ Đang cài đặt các thư viện Python (có thể mất 10-20 phút)...
    echo.
    pip install -r requirements.txt
    if errorlevel 1 (
        echo ❌ Cài đặt thất bại!
        pause
        exit /b 1
    )
    echo.
    echo ✅ Cài đặt hoàn tất!
) else (
    echo ✅ Dependencies đã được cài đặt
)
echo.

echo [Bước 4] Kiểm tra FAISS Index
echo ─────────────────────────────────────────────────────────────
if not exist faiss_index.index (
    echo ⚠️  Chưa có FAISS index!
    echo.
    echo Bạn cần chạy setup_faiss.py để tạo index từ database.
    echo Quá trình này mất khoảng 5-10 phút.
    echo.
    set /p run_setup="Chạy setup ngay bây giờ? (Y/N): "
    if /i "%run_setup%"=="Y" (
        echo.
        echo ⏳ Đang tạo FAISS index...
        python setup_faiss.py
        if errorlevel 1 (
            echo ❌ Tạo index thất bại!
            echo Vui lòng kiểm tra:
            echo   - MySQL đã chạy chưa
            echo   - Database có dữ liệu chưa
            echo   - Cấu hình Laravel .env đúng chưa
            pause
            exit /b 1
        )
        echo ✅ Tạo index thành công!
    ) else (
        echo ⚠️  Chatbot sẽ không hoạt động đúng nếu không có index!
        echo Bạn có thể chạy sau bằng lệnh: python setup_faiss.py
    )
) else (
    echo ✅ FAISS index đã tồn tại
)
echo.

echo ╔════════════════════════════════════════════════════════════╗
echo ║                  KHỞI ĐỘNG CHATBOT SERVER                  ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo 🚀 Server sẽ chạy tại: http://localhost:5000
echo 🌐 Website Laravel tại: http://localhost:8000
echo.
echo 📝 Để dừng server, nhấn Ctrl+C
echo.
echo ─────────────────────────────────────────────────────────────
echo.

python app.py

if errorlevel 1 (
    echo.
    echo ❌ Server gặp lỗi khi khởi động!
    echo.
    echo Các nguyên nhân có thể:
    echo   1. Port 5000 đã được sử dụng
    echo   2. API key không hợp lệ
    echo   3. Thiếu dependencies
    echo   4. Database không kết nối được
    echo.
    echo Xem log phía trên để biết chi tiết lỗi.
    pause
    exit /b 1
)

pause
