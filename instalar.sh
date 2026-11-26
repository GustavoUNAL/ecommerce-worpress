#!/usr/bin/env bash
# Instala WordPress con el tema Café Mi Nariño Bonito en este VPS.
# No toca vos-ia.com ni los procesos de VOS.
#
# Sin dominio (queda en el puerto 8080):
#   bash instalar.sh
# Con dominio (hace falta el registro A apuntando a este servidor):
#   bash instalar.sh cafe.vos-ia.com
set -euo pipefail

DOMAIN="${1:-}"
WP_DIR="/var/www/narino"
THEME_SRC="$(cd "$(dirname "$0")" && pwd)"
DB_NAME="narino"
DB_USER="narino"
CRED="/root/narino-wordpress.txt"

if [[ "$(id -u)" -eq 0 ]]; then
  SUDO=""
else
  SUDO="sudo"
fi

$SUDO apt-get update
$SUDO DEBIAN_FRONTEND=noninteractive apt-get install -y \
  nginx mariadb-server \
  php-fpm php-mysql php-curl php-xml php-mbstring php-zip php-gd php-intl \
  unzip curl

if ! command -v wp >/dev/null 2>&1; then
  curl -fsSL -o /tmp/wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
  $SUDO mv /tmp/wp-cli.phar /usr/local/bin/wp
  $SUDO chmod +x /usr/local/bin/wp
fi

PHP_SOCK="$(ls /run/php/php*-fpm.sock 2>/dev/null | head -1)"
if [[ -z "$PHP_SOCK" ]]; then
  echo "No encontré el socket de PHP-FPM."
  exit 1
fi

PUBLIC_IP="$(curl -fsS --max-time 8 https://ifconfig.me || true)"
if [[ -z "$PUBLIC_IP" ]]; then
  PUBLIC_IP="$(hostname -I | awk '{print $1}')"
fi

if [[ -n "$DOMAIN" ]]; then
  SITE_URL="http://${DOMAIN}"
  LISTEN="listen 80;"
  SERVER_NAME="server_name ${DOMAIN};"
else
  SITE_URL="http://${PUBLIC_IP}:8080"
  LISTEN="listen 8080;"
  SERVER_NAME="server_name ${PUBLIC_IP};"
fi

if [[ ! -f "$WP_DIR/wp-config.php" ]]; then
  DB_PASS="$(openssl rand -hex 16)"
  ADMIN_PASS="$(openssl rand -base64 18 | tr -d '/+=' | head -c 20)"
  $SUDO mysql -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  $SUDO mysql -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
  $SUDO mysql -e "ALTER USER '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
  $SUDO mysql -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost'; FLUSH PRIVILEGES;"

  $SUDO mkdir -p "$WP_DIR"
  $SUDO chown -R www-data:www-data "$WP_DIR"
  $SUDO -u www-data wp core download --path="$WP_DIR" --locale=es_CO
  $SUDO -u www-data wp config create --path="$WP_DIR" --dbname="$DB_NAME" --dbuser="$DB_USER" --dbpass="$DB_PASS" --dbhost="localhost" --skip-check
  $SUDO -u www-data wp core install --path="$WP_DIR" \
    --url="$SITE_URL" \
    --title="Café Mi Nariño Bonito" \
    --admin_user="admin" \
    --admin_password="$ADMIN_PASS" \
    --admin_email="admin@vos-ia.com" \
    --skip-email
  $SUDO tee "$CRED" >/dev/null <<EOF
URL: ${SITE_URL}
Admin: ${SITE_URL}/wp-admin
Usuario: admin
Contraseña: ${ADMIN_PASS}
Base: ${DB_NAME}
Usuario de base: ${DB_USER}
Contraseña de base: ${DB_PASS}
EOF
  $SUDO chmod 600 "$CRED"
  echo
  echo "WordPress nuevo."
  echo "Admin: ${SITE_URL}/wp-admin"
  echo "Usuario: admin"
  echo "Contraseña: ${ADMIN_PASS}"
  echo "También quedó en ${CRED}"
else
  echo "WordPress ya estaba en ${WP_DIR}. Solo actualizo el tema."
  $SUDO -u www-data wp option update siteurl "$SITE_URL" --path="$WP_DIR"
  $SUDO -u www-data wp option update home "$SITE_URL" --path="$WP_DIR"
fi

$SUDO mkdir -p "$WP_DIR/wp-content/themes/narino-bonito"
$SUDO rsync -a --delete --exclude instalar.sh "$THEME_SRC/" "$WP_DIR/wp-content/themes/narino-bonito/"
$SUDO chown -R www-data:www-data "$WP_DIR/wp-content/themes/narino-bonito"
$SUDO -u www-data wp theme activate narino-bonito --path="$WP_DIR"
$SUDO -u www-data wp rewrite structure '/%postname%/' --path="$WP_DIR" --hard
$SUDO -u www-data wp rewrite flush --path="$WP_DIR" --hard

NGINX_SITE="/etc/nginx/sites-available/narino-bonito"
$SUDO tee "$NGINX_SITE" >/dev/null <<EOF
server {
  ${LISTEN}
  ${SERVER_NAME}
  root ${WP_DIR};
  index index.php;
  client_max_body_size 32m;

  location / {
    try_files \$uri \$uri/ /index.php?\$args;
  }

  location ~ \.php\$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:${PHP_SOCK};
  }

  location ~* \.(js|css|png|jpg|jpeg|gif|svg|webp)\$ {
    expires 7d;
    try_files \$uri =404;
  }
}
EOF
$SUDO ln -sfn "$NGINX_SITE" /etc/nginx/sites-enabled/narino-bonito
$SUDO nginx -t
$SUDO systemctl reload nginx

if $SUDO ufw status 2>/dev/null | grep -q "Status: active"; then
  if [[ -n "$DOMAIN" ]]; then
    $SUDO ufw allow 80/tcp
  else
    $SUDO ufw allow 8080/tcp
  fi
fi

echo
echo "Tienda: ${SITE_URL}"
echo "Después entra a ${SITE_URL}/wp-admin → Café Nariño y pega el Access Token de Mercado Pago."
echo "Mientras el modo prueba esté marcado, el cobro no es real."
