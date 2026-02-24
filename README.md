Тестовое задание - Middle PHP Backend Developer (TMS SaaS)
Цель
Реализовать мини-сервис управления заказами доставки с учётом мульти-тенант архитектуры.

Система должна позволять компаниям (тенантам) управлять своими заказами доставки.

Шаги для запуска: 

1. composer install

2. cp .env.example .env
3. php artisan key:generate

4. php artisan migrate
(ну там по .env настройте сперва, потом все шик будет)
   DB_CONNECTION=psql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tms_saas
   DB_USERNAME=root
   DB_PASSWORD=
5. 
5. php artisan serve

6. php artisan queue:work
7. php artisan schedule:work

API Endpoints
все через X-API-Key: <tenant_key>
| Method | Endpoint                  | Описание                                      |
| ------ | ------------------------- | --------------------------------------------- |
| POST   | `/api/orders`             | Создать заказ                                 |
| GET    | `/api/orders`             | Список заказов с фильтром и пагинацией        |
| GET    | `/api/orders/{id}`        | Получить заказ с курьером и историей статусов |
| POST   | `/api/orders/{id}/assign` | Назначить курьера                             |
| POST   | `/api/orders/{id}/status` | Изменить статус заказа                        |


Примеры запросов:

Создать заказ

POST /api/orders
Header: X-API-Key: tenant_key

{
    "external_id": "EXT-1001",
    "customer_name": "John Doe",
    "phone": "+123456789",
    "pickup_address": "Street 1",
    "delivery_address": "Street 2",
    "delivery_date": "2026-02-25 15:00:00"
}


Получить список заказов
GET /api/orders?status=new&delivery_date=2026-02-25
Header: X-API-Key: tenant_key

Назначить курьера
POST /api/orders/1/assign
Header: X-API-Key: tenant_key

{
    "courier_id": 2
}
Изменить статус заказа
POST /api/orders/1/status
Header: X-API-Key: tenant_key

{
    "status": "delivering"
}


Архитектура

- Слоистая: Controllers → Services → Models → Jobs
- Multi-tenant: middleware X-API-Key, tenant scope
- OrderStatus: Enum + контролируемые переходы
- OrderStatusHistory: все изменения статусов сохраняются
- Фоновая задача: авто-отмена заказов >30 минут (Scheduler + Queue)
- Транзакции + lockForUpdate(): защита от гонок
- Валидация: FormRequest
- Индексы/уникальные ограничения: ускорение фильтров и безопасный external_id

