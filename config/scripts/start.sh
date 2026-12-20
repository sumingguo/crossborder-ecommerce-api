#!/bin/bash

mkdir -p /run/php /var/log/supervisor /var/log/redis

chown www-data:www-data /run/php
chown www-data:www-data /var/www/html -R

echo "正在测试 PHP-FPM 配置..."
php-fpm7.4 -t

if [ $? -eq 0 ]; then
    echo "PHP-FPM 配置有效"
else
    echo "PHP-FPM 配置错误！"
    exit 1
fi

echo "正在测试 Nginx 配置..."
nginx -t

if [ $? -eq 0 ]; then
    echo "Nginx 配置有效"
else
    echo "Nginx 配置错误！"
    exit 1
fi

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf