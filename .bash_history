ps aux | grep php-fpm
ls -la /var/www
php-fpm
exit
netstat -tulnp | grep 9000
apt-get update && apt-get install -y net-tools
exit
ps aux | grep php-fpm
docker-compose restart app
exit
ping mysql -c 2
exit
rm -rf vendor
rm -f composer.lock
composer dump-autoload
exit
pwd
cd /var/www
rm -rf vendor
rm -f composer.lock
composer clear-cache
composer install
composer config --global process-timeout 2000
composer install --no-interaction --prefer-dist
exit
ps aux | grep php-fpm
php-fpm
exit
php artisan key:generate
composer require barryvdh/laravel-debugbar --dev
exit
