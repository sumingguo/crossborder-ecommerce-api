FROM ubuntu:22.04

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=Asia/Shanghai

# 安装 Nginx、PHP 7.4、Redis、Supervisor 和其他必要组件
RUN apt-get update && \
    apt-get install -y software-properties-common curl wget gnupg2 ca-certificates && \
    add-apt-repository ppa:ondrej/php -y && \
    apt-get update && \
    apt-get install -y nginx && \
    apt-get install -y \
        php7.4 \
        php7.4-fpm \
        php7.4-cli \
        php7.4-redis \
        php7.4-curl \
        php7.4-mbstring \
        php7.4-xml \
        php7.4-zip \
        php7.4-mysql \
        php7.4-gd \
        php7.4-json && \
    apt-get install -y redis-server supervisor && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# 创建必要的目录
RUN mkdir -p /var/www/html /var/log/supervisor /var/log/redis /run/php /var/www/scripts

# 配置 Nginx - 删除默认配置
RUN rm -f /etc/nginx/sites-enabled/default

# 复制配置文件
COPY config/nginx/default.conf /etc/nginx/sites-available/default
COPY config/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY config/scripts/start.sh /var/www/scripts/start.sh


# 启用站点配置
RUN ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/

# 配置 PHP-FPM
RUN sed -i 's/;cgi.fix_pathinfo=1/cgi.fix_pathinfo=0/' /etc/php/7.4/fpm/php.ini && \
    sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 50M/' /etc/php/7.4/fpm/php.ini && \
    sed -i 's/post_max_size = 8M/post_max_size = 50M/' /etc/php/7.4/fpm/php.ini && \
    sed -i 's/max_execution_time = 30/max_execution_time = 300/' /etc/php/7.4/fpm/php.ini && \
    sed -i 's|listen = /run/php/php7.4-fpm.sock|listen = /run/php/php7.4-fpm.sock|' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/;listen.owner = www-data/listen.owner = www-data/' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/;listen.group = www-data/listen.group = www-data/' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/;listen.mode = 0660/listen.mode = 0660/' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/pm = dynamic/pm = ondemand/' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/pm.max_children = 5/pm.max_children = 10/' /etc/php/7.4/fpm/pool.d/www.conf && \
    sed -i 's/;pm.process_idle_timeout = 10s/pm.process_idle_timeout = 10s/' /etc/php/7.4/fpm/pool.d/www.conf

# 配置 Redis
RUN sed -i 's/^bind 127.0.0.1 ::1/bind 127.0.0.1/' /etc/redis/redis.conf && \
    sed -i 's/^protected-mode yes/protected-mode no/' /etc/redis/redis.conf && \
    sed -i 's/^daemonize yes/daemonize no/' /etc/redis/redis.conf

# 设置权限
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html && \
    chown -R redis:redis /var/log/redis && \
    chmod +x /var/www/scripts/start.sh

EXPOSE 80 6379

WORKDIR /var/www/html

CMD ["/var/www/scripts/start.sh"]