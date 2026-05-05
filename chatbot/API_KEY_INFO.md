# API Key Configuration

## ✅ API Key đã được cấu hình

**API Key:** `YOUR_API_KEY_HERE`

**Provider:** OpenRouter (https://openrouter.ai)

**Base URL:** `https://openrouter.ai/api/v1`

## Các Model có sẵn trên OpenRouter

OpenRouter hỗ trợ nhiều model AI khác nhau:

### Miễn phí / Rẻ
- `deepseek/deepseek-chat` - Rất rẻ, chất lượng tốt (Khuyến nghị)
- `google/gemini-flash-1.5` - Nhanh, miễn phí
- `meta-llama/llama-3-8b-instruct` - Open source

### Chất lượng cao
- `anthropic/claude-3-sonnet` - Cân bằng giá/chất lượng
- `openai/gpt-4-turbo` - Chất lượng cao nhất
- `google/gemini-pro-1.5` - Tốt cho tiếng Việt

## Cấu hình trong file .env

File: `chatbot/.env`

```env
# Cấu hình hiện tại (OpenRouter)
OPENAI_API_KEY=YOUR_API_KEY_HERE
OPENAI_BASE_URL=https://openrouter.ai/api/v1

# Model sử dụng (có thể thay đổi)
CHAT_MODEL=deepseek/deepseek-chat
```

## Thay đổi Model

Để sử dụng model khác, sửa trong `chatbot/app.py`:

Tìm dòng:
```python
model="deepseek/deepseek-chat",
```

Thay bằng model khác, ví dụ:
```python
model="anthropic/claude-3-sonnet",
```

## Kiểm tra API Key

Chạy lệnh sau để test:

```bash
cd e:\NextTech\chatbot
python -c "from config import client; print('✅ API Key hợp lệ' if client else '❌ API Key không hợp lệ')"
```

## Chi phí sử dụng

OpenRouter tính phí theo số token:
- Input tokens: ~$0.0001 - $0.01 per 1K tokens (tùy model)
- Output tokens: ~$0.0003 - $0.03 per 1K tokens (tùy model)

**DeepSeek** là lựa chọn rẻ nhất (~$0.0001/1K tokens)

## Monitoring Usage

Xem usage tại: https://openrouter.ai/activity

## Lưu ý bảo mật

⚠️ **QUAN TRỌNG:**
- Không commit file `.env` lên Git
- Không share API key công khai
- Rotate API key định kỳ
- Monitor usage để tránh bị lạm dụng

## Nếu API Key hết hạn hoặc không hoạt động

1. Đăng ký tài khoản mới tại: https://openrouter.ai
2. Tạo API key mới
3. Cập nhật trong file `chatbot/.env`
4. Restart chatbot server

---

**API Key hiện tại đã sẵn sàng sử dụng!** ✅
