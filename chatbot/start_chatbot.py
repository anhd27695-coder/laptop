#!/usr/bin/env python3
"""
Script khởi động chatbot service cho Laravel project
Kiểm tra dependencies và khởi động Flask app
"""

import sys
import os
import subprocess
import importlib.util

def check_python_version():
    """Kiểm tra phiên bản Python"""
    if sys.version_info < (3, 8):
        print("❌ Cần Python 3.8 trở lên. Phiên bản hiện tại:", sys.version)
        return False
    print(f"✅ Python {sys.version_info.major}.{sys.version_info.minor}.{sys.version_info.micro}")
    return True

def check_dependencies():
    """Kiểm tra các dependencies cần thiết"""
    required_packages = [
        'flask',
        'flask_cors', 
        'openai',
        'sentence_transformers',
        'faiss',
        'numpy',
        'mysql.connector',
        'requests',
        'PIL',
        'jwt'
    ]
    
    missing_packages = []
    
    for package in required_packages:
        try:
            if package == 'flask_cors':
                importlib.import_module('flask_cors')
            elif package == 'mysql.connector':
                importlib.import_module('mysql.connector')
            elif package == 'PIL':
                importlib.import_module('PIL')
            elif package == 'jwt':
                importlib.import_module('jwt')
            elif package == 'faiss':
                try:
                    importlib.import_module('faiss')
                except ImportError:
                    importlib.import_module('faiss_cpu')
            else:
                importlib.import_module(package)
            print(f"✅ {package}")
        except ImportError:
            print(f"❌ {package}")
            missing_packages.append(package)
    
    if missing_packages:
        print(f"\n⚠️ Thiếu {len(missing_packages)} package(s):")
        for package in missing_packages:
            print(f"   - {package}")
        print("\n💡 Chạy lệnh: pip install -r requirements.txt")
        return False
    
    return True

def check_files():
    """Kiểm tra các file cần thiết"""
    required_files = [
        'app.py',
        'config.py',
        'laravel_config.py',
        'rag_utils.py',
        'requirements.txt'
    ]
    
    missing_files = []
    
    for file in required_files:
        if os.path.exists(file):
            print(f"✅ {file}")
        else:
            print(f"❌ {file}")
            missing_files.append(file)
    
    if missing_files:
        print(f"\n⚠️ Thiếu {len(missing_files)} file(s) quan trọng:")
        for file in missing_files:
            print(f"   - {file}")
        return False
    
    return True

def check_laravel_env():
    """Kiểm tra file .env của Laravel"""
    laravel_env = os.path.join('..', '.env')
    if os.path.exists(laravel_env):
        print("✅ Laravel .env file found")
        return True
    else:
        print("⚠️ Laravel .env file not found - using default config")
        return True  # Not critical, will use defaults

def check_data_files():
    """Kiểm tra các file dữ liệu FAISS"""
    data_files = [
        'faiss_index.index',
        'chunks_with_metadata.pkl',
        'image_faiss.index',
        'product_map.pkl'
    ]
    
    missing_data = []
    
    for file in data_files:
        if os.path.exists(file):
            print(f"✅ {file}")
        else:
            print(f"⚠️ {file} - sẽ tạo khi cần")
            missing_data.append(file)
    
    if missing_data:
        print(f"\n💡 Để tạo các file dữ liệu thiếu, chạy: python setup_faiss.py")
    
    return True

def start_chatbot():
    """Khởi động chatbot service"""
    try:
        print("\n🚀 Khởi động AI Chatbot Service...")
        print("📍 URL: http://localhost:5000")
        print("🔗 Laravel integration: /chatbot/*")
        print("\n⏹️ Nhấn Ctrl+C để dừng\n")
        
        # Import và chạy Flask app
        from app import app
        app.run(
            host='0.0.0.0',
            port=5000,
            debug=True,
            threaded=True
        )
    except KeyboardInterrupt:
        print("\n👋 Chatbot service đã dừng.")
    except Exception as e:
        print(f"\n❌ Lỗi khởi động: {e}")
        sys.exit(1)

def main():
    """Hàm chính"""
    print("="*60)
    print("🤖 AI CHATBOT STARTUP SCRIPT")
    print("="*60)
    
    print("\n📋 KIỂM TRA HỆ THỐNG...")
    
    # Kiểm tra Python version
    if not check_python_version():
        sys.exit(1)
    
    print("\n📦 KIỂM TRA DEPENDENCIES...")
    if not check_dependencies():
        sys.exit(1)
    
    print("\n📁 KIỂM TRA FILES...")
    if not check_files():
        sys.exit(1)
    
    print("\n⚙️ KIỂM TRA CẤU HÌNH...")
    check_laravel_env()
    
    print("\n💾 KIỂM TRA DỮ LIỆU...")
    check_data_files()
    
    print("\n✅ TẤT CẢ KIỂM TRA HOÀN THÀNH!")
    
    # Khởi động service
    start_chatbot()

if __name__ == "__main__":
    main()
