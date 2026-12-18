@echo off
cd /d %~dp0
php artisan config:clear
php artisan view:clear
php artisan serve --host=127.0.0.1 --port=8123
pause
