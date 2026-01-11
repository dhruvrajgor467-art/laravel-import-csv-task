Run Following command For Laravel setup

composer install
cp .env.example .env
php artisan key:generate

Configure .env File

DB_CONNECTION=mysql
DB_DATABASE=import_db
DB_USERNAME=root
DB_PASSWORD=secret

php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan serve
php artisan queue:work