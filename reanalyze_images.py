
import sqlite3, os
from PIL import Image
from datetime import datetime

DB_PATH = "data.db"
MEDIA_DIR = "media/thumbs/full"
THUMBS_DIR = "media/thumbs/thumbs"
SUMMARY_PATH = "daily_summary.log"

conn = sqlite3.connect(DB_PATH)
c = conn.cursor()
c.execute("""CREATE TABLE IF NOT EXISTS images (
  id INTEGER PRIMARY KEY,
  image_url TEXT, page_url TEXT, title TEXT, alt TEXT,
  local_path TEXT, width INT, height INT, megapixels REAL,
  format TEXT, score REAL, added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)""")

def regenerate_thumb(media_path):
    try:
        img = Image.open(media_path)
        img.thumbnail((256, 256))
        thumb_path = media_path.replace("/full/", "/thumbs/")
        os.makedirs(os.path.dirname(thumb_path), exist_ok=True)
        img.save(thumb_path)
        return True
    except Exception:
        return False

c.execute("SELECT id, local_path FROM images")
images = c.fetchall()
image_paths = set()
updated, deleted = 0, 0

for img_id, path in images:
    if not path or not os.path.exists(path):
        c.execute("DELETE FROM images WHERE id = ?", (img_id,))
        deleted += 1
    else:
        image_paths.add(path)
        if regenerate_thumb(path):
            updated += 1

conn.commit()

# Remove orphaned thumbnails
orphans_removed = 0
for root, dirs, files in os.walk(THUMBS_DIR):
    for f in files:
        full_thumb = os.path.join(root, f)
        full_image = full_thumb.replace("/thumbs/", "/full/")
        if not os.path.exists(full_image):
            os.remove(full_thumb)
            orphans_removed += 1

conn.close()

# Write summary
timestamp = datetime.now().isoformat()
summary = "[SUMMARY {}]\nRe-analyzed: {}\nDeleted missing: {}\nOrphaned thumbnails removed: {}\n".format(
    timestamp, updated, deleted, orphans_removed
)
print(summary)
with open(SUMMARY_PATH, "a") as log:
    log.write(summary + "\n")
