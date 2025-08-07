#!/data/data/com.termux/files/usr/bin/bash
echo "[*] Updating system..."
pkg update -y && pkg upgrade -y

echo "[*] Installing dependencies..."
pkg install -y python php git libjpeg-turbo libpng zlib   webp gdk-pixbuf giflib libwebp libjpeg-turbo-dev   php-curl php-sqlite php-gd

echo "[*] Installing required Python modules..."
pip install --break-system-packages -r requirements.txt

echo "[*] Environment ready. You can now run:"
echo "    python scrape_images.py"
echo "    python download_and_filter.py"
echo "    bash reanauto.sh &"
