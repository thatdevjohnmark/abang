@echo off
echo Starting Laravel development server...
echo.
echo The server will start on http://localhost:8000
echo Your browser will open automatically once the server is ready.
echo.
echo Press Ctrl+C to stop the server
echo.

REM Start the Laravel development server in the background
start /B php artisan serve

REM Wait a moment for the server to start
timeout /t 3 /nobreak >nul

REM Open the default browser to the Laravel application
start http://127.0.0.1:8000

echo.
echo Server started! Your browser should now be open.
echo Keep this window open while using the application.
echo.
pause
