# Установка

1. Скачайте репозиторий
2. Откройте терминал в папке проекта
3. Выполните команды:

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

4. Откройте http://localhost:8000
5. Войдите как админ: Admin26 / Demo20