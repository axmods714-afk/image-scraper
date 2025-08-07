#!/data/data/com.termux/files/usr/bin/bash
cd "$(dirname "$0")"
PORT=8000
echo "[*] Starting PHP server on http://127.0.0.1:$PORT"
php -S 127.0.0.1:$PORT
