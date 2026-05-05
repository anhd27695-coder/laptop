"""
Cấu hình để tích hợp chatbot với Laravel project
Đọc cấu hình từ Laravel environment
"""
import os
import sys
from pathlib import Path

# Thêm thư mục parent vào path để có thể import từ Laravel
current_dir = Path(__file__).parent
laravel_root = current_dir.parent
sys.path.append(str(laravel_root))

def read_laravel_env():
    """Đọc file .env của Laravel để lấy cấu hình database"""
    env_path = laravel_root / '.env'
    env_config = {}
    
    if env_path.exists():
        with open(env_path, 'r', encoding='utf-8') as f:
            for line in f:
                line = line.strip()
                if line and not line.startswith('#') and '=' in line:
                    key, value = line.split('=', 1)
                    env_config[key] = value.strip('"\'')
    
    return env_config

def get_laravel_db_config():
    """Lấy cấu hình database từ Laravel .env"""
    env_config = read_laravel_env()
    
    return {
        'host': env_config.get('DB_HOST', 'localhost'),
        'database': env_config.get('DB_DATABASE', 'laravel_headphones'),
        'user': env_config.get('DB_USERNAME', 'root'),
        'password': env_config.get('DB_PASSWORD', '1234'),
        'port': int(env_config.get('DB_PORT', 3306)),
        'charset': 'utf8mb4'
    }

def get_app_url():
    """Lấy URL của Laravel app"""
    env_config = read_laravel_env()
    return env_config.get('APP_URL', 'http://localhost:8000')

def get_frontend_url():
    """Lấy URL frontend - Laravel serving frontend"""
    env_config = read_laravel_env()
    app_url = env_config.get('APP_URL', 'http://127.0.0.1:8000')
    return app_url

# Cấu hình mặc định
LARAVEL_DB_CONFIG = get_laravel_db_config()
LARAVEL_APP_URL = get_app_url()
FRONTEND_URL = get_frontend_url()

# API endpoints cho Laravel
LARAVEL_API_BASE = f"{LARAVEL_APP_URL}/api"
PRODUCTS_API_ENDPOINT = f"{LARAVEL_API_BASE}/products"

print(f"✅ Laravel DB Config: {LARAVEL_DB_CONFIG}")
print(f"✅ Laravel App URL: {LARAVEL_APP_URL}")
print(f"✅ Frontend URL: {FRONTEND_URL}")
