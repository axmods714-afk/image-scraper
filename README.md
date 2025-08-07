
# AXMods ImageScraper: Termux-Ready

## 🔁 Continuous Integration (`ci.sh`)
Runs scraper with DB sync + dependency check:

```bash
bash ci.sh
```

## 🚀 Auto-start on Termux Boot
Enable boot:

```bash
pkg install termux-services
sv-enable boot
```

Place `.termux/boot/scraper_boot.sh` under Termux home (`~/.termux/boot`)  
This ensures scraper auto-runs after reboot/login.

## 🔗 Git Deployment (Optional)
1. Initialize:
```bash
git init
git remote add origin <your-repo-url>
```

2. Push:
```bash
git add .
git commit -m "Initial"
git push origin main
```

3. Auto-update:
```bash
bash ci.sh
```
