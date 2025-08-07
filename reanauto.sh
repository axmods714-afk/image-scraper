#!/data/data/com.termux/files/usr/bin/bash
while true; do
  echo "[ReanalyzeCron] $(date)"
  python reanalyze_images.py >> reanalyze.log 2>&1
  bash auto_push.sh >> reanalyze.log 2>&1
  sleep 1800  # 30 minutes
done
