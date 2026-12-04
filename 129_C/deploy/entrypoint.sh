#!/bin/sh
set -e

# Render가 지정하는 PORT로 Apache 리슨 (기본 80)
PORT="${PORT:-80}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# DB_SSL_CA 에 CA 인증서(PEM) 내용을 넣었으면 파일로 저장
if [ -n "$DB_SSL_CA" ]; then
  printf '%s\n' "$DB_SSL_CA" > /tmp/db-ca.pem
  export DB_SSL_CA_FILE=/tmp/db-ca.pem
fi

# DB가 비어 있으면 database.sql 자동 import (최초 1회)
php /var/www/html/deploy/init-db.php || echo "[init-db] 실패 - 로그 확인 필요 (서버는 계속 실행)"

exec apache2-foreground
