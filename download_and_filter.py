#!/data/data/com.termux/files/usr/bin/env python3
import os, requests, sqlite3, logging, json, hashlib, re, subprocess, tempfile, shutil
from PIL import Image
from io import BytesIO

DB = 'images.db'
OUT = 'downloaded_images'
LOG = 'download.log'
MIN_MP = 1
SKIPPED = []

logging.basicConfig(filename=LOG, level=logging.INFO, format='[%(asctime)s] %(message)s')

def init_dirs():
    os.makedirs(OUT, exist_ok=True)

def has_dwebp():
    return shutil.which('dwebp') is not None

def get_size(data, url):
    try:
        img = Image.open(BytesIO(data))
        w, h = img.size
        return w*h, w, h, img.format
    except Exception as e:
        logging.warning(f"[UNREADABLE] {url}: {e}")
        if has_dwebp():
            try:
                wf = tempfile.NamedTemporaryFile(delete=False, suffix='.webp')
                wf.write(data); wf.close()
                png = wf.name.replace('.webp', '.png')
                subprocess.run(['dwebp', wf.name, '-o', png], check=True, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
                img = Image.open(png)
                w, h = img.size
                return w*h, w, h, 'WEBP'
            except Exception as e2:
                logging.warning(f"[WEBP FAIL] {url}: {e2}")
        SKIPPED.append(url)
        return 0,0,0,'UNKNOWN'

def slugify(text):
    s = re.sub(r'[^\w\-]', '_', text).lower()
    return s[:64] or hashlib.md5(text.encode()).hexdigest()

def main():
    init_dirs()
    conn = sqlite3.connect(DB)
    for rid, url, page, title, alt in conn.execute("SELECT id,image_url,page_url,title,alt FROM images"):
        logging.info(f"[CHECK] {url}")
        try:
            data = requests.get(url, timeout=10).content
        except Exception as e:
            logging.warning(f"[DOWNFAIL] {url}: {e}")
            continue
        pix, w, h, fmt = get_size(data, url)
        if pix == 0:
            continue
        slug = slugify(page); ddir = os.path.join(OUT, slug); os.makedirs(ddir, exist_ok=True)
        imgp = os.path.join(ddir, f"{rid}.jpg"); jpath = os.path.join(ddir, f"{rid}.json")
        meta = {{'url': url, 'page': page, 'width': w, 'height': h, 'megapixels': round(pix/1e6,2), 'format': fmt, 'title': title, 'alt': alt}}
        if pix/1e6 < MIN_MP:
            for suf in ['_large','_hd','_full']:
                alt_url = url.replace('.', f"{suf}.", 1)
                try:
                    alt_data = requests.get(alt_url, timeout=5).content
                    p2, w2, h2, f2 = get_size(alt_data, alt_url)
                    if p2 > pix:
                        data, pix, w, h, fmt = alt_data, p2, w2, h2, f2
                        meta.update({'url': alt_url, 'width': w2, 'height': h2, 'megapixels': round(p2/1e6,2), 'format': f2})
                        logging.info(f"[UPGRADED] {alt_url}")
                        break
                except:
                    continue
        with open(imgp, 'wb') as f: f.write(data)
        with open(jpath, 'w') as f: json.dump(meta, f, indent=2)
    conn.close()
    with open('skipped_images.json', 'w') as f: json.dump(SKIPPED, f, indent=2)
    logging.info(f"[DONE] Download complete. Skipped {len(SKIPPED)} images.")
if __name__=='__main__':
    main()
