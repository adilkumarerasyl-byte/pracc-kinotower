@echo off
cd /d "C:\OSPanel\kino"
set "PATH=C:\OSPanel\modules\PHP-8.4;%PATH%"

echo [1/3] Checking MySQL database "kinotower"...
"C:\OSPanel\modules\PHP-8.4\php.exe" -r "$pdo = new PDO('mysql:host=mysql-8.4;port=3306', 'root', ''); $pdo->exec('CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');"

echo [2/3] Running migrations and seeders...
"C:\OSPanel\modules\PHP-8.4\php.exe" artisan migrate --seed --force

echo [3/3] Starting Kinotower at http://127.0.0.1:8000/admin ...
"C:\OSPanel\modules\PHP-8.4\php.exe" artisan serve --host=127.0.0.1 --port=8000
