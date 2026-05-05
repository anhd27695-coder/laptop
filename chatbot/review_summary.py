import mysql.connector
from mysql.connector import Error
from config import DB_CONFIG
from cache_system import ReviewSummaryTTLCache
import json
import hashlib
import time
from datetime import datetime
import threading
from collections import defaultdict

ttl_cache_system = ReviewSummaryTTLCache(cache_ttl=86400)

def get_db_connection():
    """
    Tạo kết nối đến MySQL database
    """
    try:
        connection = mysql.connector.connect(**DB_CONFIG)
        if connection.is_connected():
            return connection
    except Error as e:
        print(f"Lỗi kết nối MySQL: {e}")
        return None


def get_reviews_for_product_from_db(product_id):
    """
    Lấy tất cả các bài đánh giá cho một sản phẩm từ cơ sở dữ liệu MySQL.
    """
    print(f"Đang truy vấn đánh giá cho sản phẩm ID: {product_id}")
    
    connection = get_db_connection()
    if not connection:
        print("Không thể kết nối đến cơ sở dữ liệu")
        return []
    
    try:
        cursor = connection.cursor(dictionary=True)
        
        # Query để lấy đánh giá từ bảng ratings
        query = """
        SELECT 
            HEX(id) as review_id,
            rating_value as rating,
            comment,
            created_at,
            updated_at,
            is_verified,
            HEX(customer_id) as customer_id
        FROM ratings
        WHERE product_id = UNHEX(REPLACE(%s, '-', ''))
        ORDER BY created_at DESC
        """
        
        cursor.execute(query, (product_id,))
        reviews = cursor.fetchall()
        
        print(f"Tìm thấy {len(reviews)} đánh giá cho sản phẩm {product_id}")
        
        # Chuyển đổi sang format mong muốn
        formatted_reviews = []
        for review in reviews:
            # Sửa lỗi xử lý bit field is_verified
            is_verified_value = review['is_verified']
            
            # Xử lý các trường hợp khác nhau của is_verified
            if is_verified_value is None:
                is_verified = False
            elif isinstance(is_verified_value, int):
                is_verified = bool(is_verified_value)
            elif isinstance(is_verified_value, (bytes, bytearray)):
                is_verified = bool(is_verified_value[0]) if len(is_verified_value) > 0 else False
            else:
                is_verified = bool(is_verified_value)
            
            formatted_reviews.append({
                'review_id': review['review_id'],
                'rating': review['rating'],
                'comment': review['comment'] if review['comment'] else '',
                'created_at': review['created_at'],
                'updated_at': review['updated_at'],
                'is_verified': is_verified,
                'customer_id': review['customer_id']
            })
        
        return formatted_reviews
        
    except Error as e:
        print(f"Lỗi truy vấn MySQL: {e}")
        return []
    finally:
        if connection.is_connected():
            cursor.close()
            connection.close()