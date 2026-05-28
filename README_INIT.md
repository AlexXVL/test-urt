инициализация laravel проекта и настройка окружения:
заходим в контейнер и устанавливаем laravel:
```shell
docker exec -it test-urt-backend composer create-project laravel/laravel .
```

создаем .env файл:
```shell
docker exec -it test-urt-backend cp .env.example .env
```

генерируем ключ:
```shell
docker exec -it test-urt-backend php artisan key:generate
```
