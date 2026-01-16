### Установка и запуск

```bash
# 1. Клонируйте репозиторий
git clone https://github.com/kDinar88/test-task.git
cd test-task

# 2. Запустите Docker контейнеры
docker-compose up -d

# 3. Установите зависимости
docker-compose exec app composer install

# 4. Сгенерируйте ключ приложения
docker-compose exec app php artisan key:generate

# 5. Установите Laravel Sanctum
docker-compose exec app composer require laravel/sanctum
docker-compose exec app php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 6. Запустите миграции с тестовыми данными
docker-compose exec app php artisan migrate:fresh --seed

# 7. Очистите кеш
docker-compose exec app php artisan optimize:clear


Откройте Postman

Нажмите Import в левом верхнем углу

Выберите файл postman_collection.json из корня проекта

Коллекция готова к использованию!
