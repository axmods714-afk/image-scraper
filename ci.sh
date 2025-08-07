
#!/data/data/com.termux/files/usr/bin/bash
echo "[CI] Updating scraper..."
cd "$(dirname $0)"
git pull origin main 2>/dev/null || echo "No git repo, skipping pull."
echo "[CI] Reinstalling Python deps..."
pip install -r requirements.txt --no-cache-dir
echo "[CI] Migrating DB..."
sqlite3 data.db < migrations.sql 2>/dev/null || echo "No migrations to apply."
echo "[CI] Restarting scraper..."
pkill -f scrape_images.py
nohup python scrape_images.py &
echo "[CI] Done."
