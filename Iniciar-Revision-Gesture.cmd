@echo off
title JV Studio Gesture - revision de integracion
cd /d "%~dp0"
docker info >nul 2>nul || (echo Abre Docker Desktop y espera a que este listo. & pause & exit /b 1)
if not exist app\BLOG_media mkdir app\BLOG_media
docker compose -f docker-compose.gesture-review.yml up -d --build || (pause & exit /b 1)
start "" "http://localhost:4186/gesture/"
echo Revision local lista. No se ha modificado produccion.
echo Para detener solo esta revision: docker compose -f docker-compose.gesture-review.yml down
pause
