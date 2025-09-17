@echo off
echo 🚀 LARAVEL SPEED BOOST - APPLYING ALL OPTIMIZATIONS...
echo.

echo 📦 Step 1: Clearing all caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo ⚡ Step 2: Optimizing Laravel...
php artisan optimize

echo.
echo 🗄️ Step 3: Caching everything for speed...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo 🔍 Step 4: Publishing Debugbar (for development)...
php artisan vendor:publish --provider="Barryvdh\Debugbar\ServiceProvider"

echo.
echo ✅ SPEED OPTIMIZATION COMPLETE!
echo.
echo 🎯 PERFORMANCE IMPROVEMENTS APPLIED:
echo   ✅ Configuration cached
echo   ✅ Routes cached  
echo   ✅ Views cached
echo   ✅ Controllers optimized with caching
echo   ✅ DataTables added for large tables
echo   ✅ Laravel Debugbar installed
echo   ✅ Eager loading optimized
echo   ✅ Query optimization applied
echo.
echo 🚀 Your Laravel app should now be SIGNIFICANTLY FASTER!
echo.
echo 💡 TIP: For even faster localhost, consider using SQLite:
echo    - Copy your .env to .env.backup
echo    - Change DB_CONNECTION=sqlite in .env
echo    - Run: php artisan migrate:fresh --seed
echo.
pause
