#!/usr/bin/env bash
# ============================================================================
# 生造机械英文官网 — 阿里云 ECS (Ubuntu 22.04) 一键部署脚本
# ============================================================================
# 用法: sudo bash deploy.sh
# 脚本会交互式询问域名 / 数据库密码等信息
# ============================================================================

set -euo pipefail

# —— 颜色输出 ——
RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; CYAN='\033[0;36m'; NC='\033[0m'
info()    { echo -e "${CYAN}[INFO]${NC} $*"; }
ok()      { echo -e "${GREEN}[ OK ]${NC} $*"; }
warn()    { echo -e "${YELLOW}[WARN]${NC} $*"; }
fail()    { echo -e "${RED}[FAIL]${NC} $*"; exit 1; }

# —— 参数收集 ——
echo ""
echo "=============================================="
echo "  生造机械官网 — Ubuntu 22.04 一键部署"
echo "=============================================="
echo ""

read -rp "请输入你的域名 (例如 shengzaome.com): " DOMAIN
[ -z "$DOMAIN" ] && fail "域名不能为空"

read -rp "请输入数据库名 [shengzaojidian2]: " DB_NAME
DB_NAME=${DB_NAME:-shengzaojidian2}

read -rp "请输入数据库用户名 [shengzao]: " DB_USER
DB_USER=${DB_USER:-shengzao}

read -rsp "请输入数据库密码: " DB_PASS; echo
[ -z "$DB_PASS" ] && fail "数据库密码不能为空"

PROJECT_DIR="/var/www/${DOMAIN}"
SQL_FILE="$(cd "$(dirname "$0")" && pwd)/shengzao-hostinger-final.sql"
CODE_DIR="$(cd "$(dirname "$0")" && pwd)/（生造新站源码包）shengzao.com_DMsr58 3"

if [ ! -f "$SQL_FILE" ]; then fail "找不到 SQL 文件: $SQL_FILE"; fi
if [ ! -d "$CODE_DIR" ]; then fail "找不到源码目录: $CODE_DIR"; fi

echo ""
info "域名      : $DOMAIN"
info "项目目录  : $PROJECT_DIR"
info "数据库    : $DB_NAME / $DB_USER"
info "SQL 文件  : $SQL_FILE"
info "源码目录  : $CODE_DIR"
echo ""
read -rp "确认以上信息无误? [y/N] " CONFIRM
[[ "$CONFIRM" =~ ^[Yy]$ ]] || { info "已取消"; exit 0; }

# ============================================================================
# STEP 1 — 系统更新
# ============================================================================
echo; info "STEP 1/7 系统更新..."
export DEBIAN_FRONTEND=noninteractive
apt-get update -y
apt-get upgrade -y
ok "系统已更新"

# ============================================================================
# STEP 2 — 安装 Nginx + MySQL + PHP 8.2
# ============================================================================
echo; info "STEP 2/7 安装 Nginx / MySQL / PHP 8.2..."
apt-get install -y nginx mysql-server software-properties-common curl unzip git

# PHP 8.2 (ppa:ondrej/php 是 Ubuntu 上最稳的源)
add-apt-repository -y ppa:ondrej/php
apt-get update -y
apt-get install -y \
    php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml \
    php8.2-bcmath php8.2-zip php8.2-curl php8.2-gd php8.2-intl \
    php8.2-cli php8.2-common php8.2-opcache php8.2-ldap

# Composer
if ! command -v composer &>/dev/null; then
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

ok "Nginx $(nginx -v 2>&1) / MySQL $(mysql --version) / PHP $(php -v 2>&1 | head -1) / Composer $(composer --version)"

# —— 启动并设为开机自启 ——
systemctl enable nginx mysql php8.2-fpm
systemctl restart nginx mysql php8.2-fpm
ok "服务已启动"

# ============================================================================
# STEP 3 — MySQL 初始化（严格模式）
# ============================================================================
echo; info "STEP 3/7 初始化数据库..."

# MySQL 严格模式（避免 IPv6 截断静默失败）
MYSQL_CNF="/etc/mysql/mysql.conf.d/99-strict.cnf"
cat > "$MYSQL_CNF" <<'EOF'
[mysqld]
# 严格模式 + utf8mb4
sql_mode = STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION
character-set-server = utf8mb4
collation-server = utf8mb4_unicode_ci
default-storage-engine = InnoDB
max_connections = 300
# 解决 cms_message.ip VARCHAR(45)
innodb_large_prefix = ON
EOF
systemctl restart mysql

# 数据库 + 用户
mysql <<EOF
CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
EOF
ok "数据库 ${DB_NAME} / ${DB_USER} 已创建（严格模式 + utf8mb4）"

# ============================================================================
# STEP 4 — 导入 SQL + 修复 IP 列
# ============================================================================
echo; info "STEP 4/7 导入数据 + 修复 IPv6 问题..."

mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$SQL_FILE"
ok "SQL 已导入"

# 关键修复：cms_message.ip 从 char(20) → VARCHAR(45)
mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" <<'SQL'
ALTER TABLE cms_message MODIFY COLUMN ip VARCHAR(45) DEFAULT '' COMMENT '留言人IP';
SQL
ok "cms_message.ip 已改为 VARCHAR(45)（支持 IPv6）"

# ============================================================================
# STEP 5 — 部署代码
# ============================================================================
echo; info "STEP 5/7 部署代码..."

rm -rf "$PROJECT_DIR"
mkdir -p "$PROJECT_DIR"
cp -R "$CODE_DIR"/. "$PROJECT_DIR"/

# —— 生成 .env ——
APP_KEY=$(grep "^APP_KEY=" "$CODE_DIR/.env" | head -1 | sed 's/^APP_KEY=//')
cat > "${PROJECT_DIR}/.env" <<ENVEOF
APP_NAME=shengzao
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=https://${DOMAIN}

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=${DB_NAME}
DB_USERNAME=${DB_USER}
DB_PASSWORD=${DB_PASS}

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog.test
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=null
MAIL_FROM_NAME="Shengzao"

LOG_CHANNEL=stack
LOG_LEVEL=error
ENVEOF
ok ".env 已生成（APP_ENV=production / DEBUG=false）"

# —— Composer install ——
cd "$PROJECT_DIR"
composer install --no-dev --optimize-autoloader --no-interaction
php artisan config:clear --no-interaction
php artisan cache:clear --no-interaction
ok "Composer 依赖已安装"

# —— 目录权限 ——
chown -R www-data:www-data "$PROJECT_DIR"
chmod -R 755 "$PROJECT_DIR"
chmod -R 775 "$PROJECT_DIR/storage" "$PROJECT_DIR/bootstrap/cache"
ok "目录权限已设置"

# ============================================================================
# STEP 6 — Nginx 站点配置
# ============================================================================
echo; info "STEP 6/7 配置 Nginx..."

NGINX_CONF="/etc/nginx/sites-available/${DOMAIN}.conf"
cat > "$NGINX_CONF" <<NGINXEOF
server {
    listen 80;
    listen [::]:80;
    server_name ${DOMAIN} www.${DOMAIN};

    # 生产环境强制 HTTPS（SSL 配好后去掉注释）
    # return 301 https://\$host\$request_uri;

    root ${PROJECT_DIR}/public;
    index index.php index.html;

    # Laravel 路由重写
    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    # PHP-FPM
    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    # 禁止访问隐藏文件
    location ~ /\. { deny all; access_log off; log_not_found off; }

    # 禁止访问敏感目录
    location ~ ^/(app|config|routes|storage|vendor|resources)/ { deny all; }

    # 静态资源缓存
    location ~* \.(?:jpg|jpeg|gif|png|ico|css|js|svg|woff2?|ttf|eot)\$ {
        expires 30d;
        access_log off;
        add_header Cache-Control "public, immutable";
    }

    # 上传大小（CMS 需求）
    client_max_body_size 64M;

    # 日志
    access_log /var/log/nginx/${DOMAIN}_access.log;
    error_log  /var/log/nginx/${DOMAIN}_error.log warn;
}
NGINXEOF

ln -sf "$NGINX_CONF" "/etc/nginx/sites-enabled/${DOMAIN}.conf"
rm -f /etc/nginx/sites-enabled/default

nginx -t 2>&1 && ok "Nginx 配置测试通过" || fail "Nginx 配置有误"
systemctl reload nginx
ok "Nginx 已重载"

# ============================================================================
# STEP 7 — 防火墙 + 健康检查
# ============================================================================
echo; info "STEP 7/7 开放防火墙端口..."
ufw allow OpenSSH   || true
ufw allow 80/tcp    || true
ufw allow 443/tcp   || true
ufw --force enable  || true
ok "防火墙已开放 80/443/22"

echo; info "健康检查..."
sleep 2
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "http://127.0.0.1/" || true)
if [ "$HTTP_CODE" = "200" ]; then
    ok "站点首页返回 HTTP 200 — 部署成功!"
else
    warn "本地 curl 仅返回 $HTTP_CODE（公网 DNS 未生效属正常）"
    warn "请用公网 IP 或真实域名访问验证"
fi

# ============================================================================
# 完成
# ============================================================================
cat <<DONE
╔══════════════════════════════════════════════════════════════╗
║                     ✅ 部署完成                                ║
╠══════════════════════════════════════════════════════════════╣
║  访问地址   :  http://${DOMAIN}
║  后台登录   :  http://${DOMAIN}/admin/logins
║  用户名     :  admin
║  初始密码   :  admin123
║  项目路径   :  ${PROJECT_DIR}
║  配置文件   :  ${PROJECT_DIR}/.env
║  Nginx 配置 :  ${NGINX_CONF}
║  PHP-FPM    :  /run/php/php8.2-fpm.sock
║
║  【下一步】
║  1. DNS 解析 A 记录到本服务器公网 IP
║  2. DNS 生效后执行 SSL（Let's Encrypt）:
║     apt install certbot python3-certbot-nginx -y
║     certbot --nginx -d ${DOMAIN} -d www.${DOMAIN}
║  3. 改回 Nginx HTTPS 强制重定向注释
╚══════════════════════════════════════════════════════════════╝
DONE
