#!/data/data/com.termux/files/usr/bin/bash
cd "$(dirname "$0")"
msg="Auto push on $(date '+%Y-%m-%d %H:%M:%S')"
echo "[AutoPush] Committing all changes with message: $msg"
git add -A
git commit -m "$msg" 2>/dev/null || echo "Nothing to commit."
git push origin main || git push origin master
