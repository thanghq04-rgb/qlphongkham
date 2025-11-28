@echo off
echo ========================================
echo   CAI DAT DATABASE
echo ========================================
echo.

REM Kiem tra PHP
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: PHP chua duoc cai dat!
    pause
    exit /b 1
)

REM Kiem tra .env
if not exist .env (
    echo ERROR: File .env khong ton tai!
    echo Vui long chay install.bat truoc
    pause
    exit /b 1
)

echo LUU Y: Dam bao MySQL da duoc khoi dong!
echo.
pause

echo [1/3] Chay migrations...
php artisan migrate
if %errorlevel% neq 0 (
    echo.
    echo ERROR: Khong the chay migrations!
    echo Kiem tra lai:
    echo - MySQL da duoc khoi dong chua?
    echo - Thong tin database trong .env dung chua?
    echo - Database "qlphongkham" da duoc tao chua?
    echo.
    pause
    exit /b 1
)
echo.

echo [2/3] Seed du lieu mau...
php artisan db:seed
if %errorlevel% neq 0 (
    echo ERROR: Khong the seed du lieu!
    pause
    exit /b 1
)
echo.

echo [3/3] Tao storage link...
if not exist storage\app\public mkdir storage\app\public
php artisan storage:link
echo.

echo ========================================
echo   CAI DAT DATABASE HOAN TAT!
echo ========================================
echo.
echo Tai khoan admin mac dinh:
echo   Email: admin@phongkham.com
echo   Password: admin123
echo.
echo Tai khoan customer mac dinh:
echo   Email: customer@example.com
echo   Password: 123456a
echo.
pause

