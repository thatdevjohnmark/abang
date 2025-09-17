@echo off
echo 🚀 OPTIMIZING LARAVEL FOR LOCALHOST SPEED...
echo.

echo 📦 Clearing all caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo ⚡ Optimizing for local development...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo.
echo 🗄️ Switching to SQLite for local speed...
echo DB_CONNECTION=sqlite > .env.local
echo DB_DATABASE=database/database.sqlite >> .env.local
echo CACHE_STORE=file >> .env.local
echo APP_DEBUG=true >> .env.local

echo.
echo ✅ LOCALHOST OPTIMIZATION COMPLETE!
echo Your app should now be LIGHTNING FAST! ⚡
echo.
echo To use local SQLite: copy .env.local to .env
echo To use Supabase: keep your current .env
echo.
pause
