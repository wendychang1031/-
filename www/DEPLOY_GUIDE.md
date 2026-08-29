# 社團評分系統 - 部署指南 (方案 A)

> 已為 Railway / Render 優化，支援 Docker 部署

## 已修正內容
- `db.php:2` 改為讀取環境變數 `DB_HOST/DB_DATABASE/DB_USERNAME/DB_PASSWORD/DB_PORT`，相容 Railway 的 `MYSQLHOST/MYSQLUSER` 等
- `admin_dashboard.php:5` 修正無限重定向 bug，原本 `if(isset(admin)) header(admin_dashboard.php)`，已改為正確的驗證 + 顯示統計儀表板
- 新增 `Dockerfile`, `.htaccess`, `docker-compose.yml`

## 本地測試 (可選)
```powershell
cd C:\www
docker compose up --build
# 瀏覽 http://localhost:8080
# 預設帳號: club102 ~ club612，密碼與帳號相同? 需用資料庫內的 hash，測試可用 admin/1234 登入 admin.php
docker compose down
```

## 部署到 Railway (推薦)

1. 將 `C:\www` 推到 GitHub：
```powershell
cd C:\www
git init
git add .
git commit -m "feat: ready for Railway deploy"
# 在 GitHub 新建 repo 後
git remote add origin https://github.com/你的帳號/club-eval.git
git push -u origin main
```

2. Railway 新建專案：https://railway.app/new
   - Deploy from GitHub repo -> 選你的 repo
   - `Add Service` -> `Database` -> `MySQL` (會自動注入 MYSQL* 變數)
   - 在 MySQL 服務的 `Data` 頁籤 -> `Query` 貼上 `club_evaluation_full.sql` 內容執行
   - 或在 Web Service 的 Variables 確認已自動連結

3. Web Service 會自動用 Dockerfile 建置，取得網址如 `https://xxx.up.railway.app` 即可使用

## 部署到 Render

1. 同樣推到 GitHub
2. Render Dashboard -> New -> Web Service -> Connect repo
   - Runtime: `Docker`
   - 需另外建外部 MySQL：可用 `Railway MySQL` 或 `PlanetScale` / `Aiven` 免費 MySQL
   - 在 Environment 加入：
     ```
     DB_HOST=你的mysql host
     DB_PORT=3306
     DB_DATABASE=club_evaluation
     DB_USERNAME=xxx
     DB_PASSWORD=xxx
     APP_ENV=production
     ```
   - 手動匯入 `club_evaluation_full.sql` 到該 MySQL

## 環境變數對照
| 本地 | Railway 自動變數 |
|---|---|
| DB_HOST | MYSQLHOST |
| DB_DATABASE | MYSQLDATABASE |
| DB_USERNAME | MYSQLUSER |
| DB_PASSWORD | MYSQLPASSWORD |
| DB_PORT | MYSQLPORT |

程式會自動 fallback，無需手動改。

## 為何不能用 Netlify
Netlify 不支援 PHP/MySQL，硬上只會變靜態檔案。此專案必須用支援 PHP 的平台如 Railway/Render。
