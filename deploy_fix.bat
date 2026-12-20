@echo off
chcp 65001 >nul
echo === Docker本地部署脚本 ===

REM 检查是否在正确的目录
if not exist "Dockerfile" (
    echo 错误：请在包含Dockerfile的项目根目录运行此脚本
    pause
    exit /b 1
)

REM 自动检测docker-compose文件
set COMPOSE_FILE=
if exist "docker-compose.yml" (
    set COMPOSE_FILE=docker-compose.yml
) else if exist "docker-compose.dev.yml" (
    set COMPOSE_FILE=docker-compose.dev.yml
) else if exist "docker-compose.prod.yml" (
    set COMPOSE_FILE=docker-compose.prod.yml
) else if exist "docker-compose.stage.yml" (
    set COMPOSE_FILE=docker-compose.stage.yml
) else (
    echo 错误：未找到docker-compose配置文件
    pause
    exit /b 1
)

echo 检测到docker-compose文件: %COMPOSE_FILE%

REM 选择环境
echo.
echo 请选择部署环境:
echo 1^) 开发环境 ^(dev^)
echo 2^) 测试环境 ^(stage^)
echo 3^) 生产环境 ^(prod^)
echo 4^) 使用检测到的文件: %COMPOSE_FILE%
set /p ENV_CHOICE="请输入选择 (1-4, 默认4): "

if "%ENV_CHOICE%"=="1" (
    set COMPOSE_FILE=docker-compose.dev.yml
) else if "%ENV_CHOICE%"=="2" (
    set COMPOSE_FILE=docker-compose.stage.yml
) else if "%ENV_CHOICE%"=="3" (
    set COMPOSE_FILE=docker-compose.prod.yml
)

if not exist "%COMPOSE_FILE%" (
    echo 错误：配置文件 %COMPOSE_FILE% 不存在
    pause
    exit /b 1
)

echo 使用配置文件: %COMPOSE_FILE%

echo.
echo 1. 停止现有容器...
docker-compose -f %COMPOSE_FILE% down 2>nul

echo.
echo 2. 清理旧镜像（可选）...
set /p CLEAN_CHOICE="是否清理旧镜像？(y/N): "
if /i "%CLEAN_CHOICE%"=="y" (
    docker system prune -f
)

echo.
echo 3. 重新构建Docker镜像...
docker-compose -f %COMPOSE_FILE% build --no-cache

if %ERRORLEVEL% neq 0 (
    echo 错误：Docker镜像构建失败
    pause
    exit /b 1
)

echo.
echo 4. 启动容器...
docker-compose -f %COMPOSE_FILE% up -d

if %ERRORLEVEL% neq 0 (
    echo 错误：容器启动失败
    pause
    exit /b 1
)

echo.
echo 5. 等待容器启动完成...
timeout /t 10 /nobreak >nul

REM 获取容器名称
for /f %%i in ('docker-compose -f %COMPOSE_FILE% ps -q') do set CONTAINER_NAME=%%i

if "%CONTAINER_NAME%"=="" (
    echo 错误：无法获取容器名称
    pause
    exit /b 1
)

echo.
echo 6. 测试PHP配置...
docker exec %CONTAINER_NAME% php -i | findstr "upload_max_filesize post_max_size max_execution_time"

echo.
echo 7. 检查上传目录权限...
docker exec %CONTAINER_NAME% ls -la /var/www/html/public/static/upload/

echo.
echo === 部署完成 ===
echo 使用的配置文件: %COMPOSE_FILE%
echo 容器名称: %CONTAINER_NAME%
echo 访问地址: http://127.0.0.1:8002
echo 如需查看日志: docker logs %CONTAINER_NAME%
echo 如需进入容器: docker exec -it %CONTAINER_NAME% bash
echo.
pause
