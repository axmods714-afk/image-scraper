
import sqlite3, requests, os, time
from bs4 import BeautifulSoup
from urllib.parse import urljoin
from datetime import datetime

DB = "data.db"
START_URL = "https://www.elitebabes.com/pin/flashing-pussy-in-nature-64dc8b30527c0/"
KEYWORDS = {"busty", "boob", "tit", "wife", "gf", "girlfriend", "wives", "selfie", "self shot", "mirror", "flash", "expose", "cream", "cumshot", "beauty", "hot", "sexy", "gorgeous", "stunning", "glamour", "russian", "romanian", "group", "gang", "shave", "shaving", "perfect"}

os.makedirs("media/thumbs/full", exist_ok=True)

conn = sqlite3.connect(DB)
cur = conn.cursor()

# Ensure tables
cur.execute("""CREATE TABLE IF NOT EXISTS pages (
  id INTEGER PRIMARY KEY, url TEXT UNIQUE, title TEXT, score REAL, scraped TIMESTAMP)""")
cur.execute("""CREATE TABLE IF NOT EXISTS images (
  id INTEGER PRIMARY KEY,
  image_url TEXT, page_url TEXT, title TEXT, alt TEXT,
  local_path TEXT, width INT, height INT, megapixels REAL,
  format TEXT, score REAL, added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)""")

def get_keywords_score(title):
    if not title: return 0
    words = title.lower().split()
    found = sum(1 for word in words if word in KEYWORDS)
    return round((found / len(words)) * 100, 2) if words else 0

def save_images(soup, page_url, title):
    imgs = soup.find_all("img")
    for img in imgs:
        src = img.get("src") or img.get("data-src")
        if not src: continue
        url = urljoin(page_url, src)
        alt = img.get("alt", "")
        cur.execute("INSERT OR IGNORE INTO images (image_url, page_url, title, alt) VALUES (?, ?, ?, ?)",
                    (url, page_url, title, alt))

def scrape(url):
    try:
        r = requests.get(url, timeout=10)
        soup = BeautifulSoup(r.text, "html.parser")
        title = soup.title.string if soup.title else ""
        score = get_keywords_score(title)
        cur.execute("INSERT OR IGNORE INTO pages (url, title, score, scraped) VALUES (?, ?, ?, NULL)",
                    (url, title, score))
        save_images(soup, url, title)
        conn.commit()
        return soup
    except Exception as e:
        print("Error scraping", url, e)

# Decide which URL to scrape
cur.execute("SELECT url FROM pages WHERE scraped IS NULL ORDER BY score DESC LIMIT 1")
row = cur.fetchone()
url = row[0] if row else START_URL

soup = scrape(url)
cur.execute("UPDATE pages SET scraped = ? WHERE url = ?", (datetime.now(), url))
conn.commit()
print("Scraped:", url)
