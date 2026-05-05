from playwright.sync_api import sync_playwright
from urllib.parse import urljoin, urlparse

BASE_URL = "http://localhost:5173/"

visited = set()

def is_same_domain(url):
    return urlparse(url).netloc == urlparse(BASE_URL).netloc

def crawl(page, url):
    if url in visited or not is_same_domain(url):
        return
    print("📄 Crawling:", url)
    visited.add(url)

    try:
        page.goto(url, wait_until="networkidle")
        links = page.eval_on_selector_all("a[href]", "elements => elements.map(el => el.href)")
        for link in links:
            crawl(page, link)
    except Exception as e:
        print("❌ Error loading:", url, "→", e)

with sync_playwright() as p:
    browser = p.chromium.launch(headless=True)
    page = browser.new_page()
    crawl(page, BASE_URL)
    browser.close()

# In kết quả
print("\n✅ Tìm thấy tất cả URL:")
for u in visited:
    print(u)
