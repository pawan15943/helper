#!/bin/sh
# Start / restart php-fpm (PHP 8.5) for http://localhost/test/
cd "$(dirname "$0")/.."
FPM=/opt/homebrew/opt/php@8.5/sbin/php-fpm
[ -f storage/php-fpm.pid ] && kill "$(cat storage/php-fpm.pid)" 2>/dev/null && sleep 1
$FPM --fpm-config dev/php-fpm.conf && echo "php-fpm running on 127.0.0.1:9000 → open http://localhost/test/"
