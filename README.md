собираем и запускаем контейнеры:
```shell
docker compose up --build -d
```

выполняем миграцию:
```shell
docker exec -it test-urt-backend php artisan migrate
```

заполнение бд тестовыми данными:
100 категорий, 1000 товаров
```shell
docker exec -it test-urt-backend php artisan db:seed
```

очистка кеша и конфигурации (при необходимости):
```shell
docker exec -it test-urt-backend php artisan config:clear
```
```shell
docker exec -it test-urt-backend php artisan cache:clear
```
```shell
docker exec -it test-urt-backend php artisan optimize:clear
```

### примеры роутов:

Получение товаров (products)
```
curl --location 'http://localhost:8192/api/products'
```

```
curl --location 'http://localhost:8192/api/products?q=82&price_from=5000&price_to=35500&category_id=11&in_stock=1' \
--header 'Accept: application/json'
```