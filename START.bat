@echo off
chcp 65001 > nul
echo ======================================
echo   Метроном DH641 — Сборка .exe
echo ======================================
echo.
echo Устанавливаем зависимости...
npm install
echo.
echo Собираем приложение...
npm run build
echo.
echo Готово! Установщик в папке dist\
echo.
pause
