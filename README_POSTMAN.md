# Postman коллекция для Only Company API

## Установка

1. Откройте Postman
2. Импортируйте файл `postman_collection.json`

## Настройка окружения

В коллекции используются переменные:
- `base_url` - базовый URL API (по умолчанию: `http://localhost:81`)
- `token` - токен аутентификации (автоматически устанавливается после логина)

### Изменение base_url

Если ваш API работает на другом порту или домене, измените переменную `base_url`:
- В Postman: Environment → Only Company API - Environment → измените значение `base_url`
- Или прямо в коллекции: Variables → измените значение `base_url`

## Использование

### 1. Аутентификация

#### Login
1. Откройте запрос `Authentication → Login`
2. При необходимости измените email и password в теле запроса
3. Нажмите Send
4. Токен автоматически сохранится в переменную `token` благодаря тесту в запросе

**Пример запроса:**
```json
{
    "email": "ivan@example.com",
    "password": "password"
}
```

**Пример ответа:**
```json
{
    "token": "1|xxxxxxxxxxxx",
    "user": {
        "id": 1,
        "name": "Иван Иванов",
        "email": "ivan@example.com",
        "position": {
            "id": 1,
            "name": "Директор"
        }
    }
}
```

#### Get Current User
1. Откройте запрос `Authentication → Get Current User`
2. Нажмите Send
3. Токен из переменной автоматически подставится в заголовок Authorization

#### Logout
1. Откройте запрос `Authentication → Logout`
2. Нажмите Send
3. Токен будет удален на сервере

### 2. Получение доступных автомобилей

#### Get Available Cars
1. Откройте запрос `Cars → Get Available Cars`
2. Измените параметры `start_time` и `end_time` на нужные даты
3. Нажмите Send

**Обязательные параметры:**
- `start_time` - начало поездки (формат: `Y-m-d H:i:s`)
- `end_time` - окончание поездки (формат: `Y-m-d H:i:s`)

**Опциональные параметры:**
- `car_model_id` - фильтр по модели автомобиля
- `comfort_category_id` - фильтр по категории комфорта
- `page` - номер страницы для пагинации
- `per_page` - количество элементов на странице (по умолчанию 15)

**Примеры запросов:**

Базовый запрос:
```
GET /api/cars/available?start_time=2026-12-25 10:00:00&end_time=202612-25 12:00:00
```

С фильтрами:
```
GET /api/cars/available?start_time=2026-12-25 10:00:00&end_time=2026-12-25 12:00:00&car_model_id=1&comfort_category_id=1
```

С пагинацией:
```
GET /api/cars/available?start_time=2026-12-25 10:00:00&end_time=2026-12-25 12:00:00&page=1&per_page=20
```

**Пример ответа:**
```json
{
    "data": [
        {
            "id": 1,
            "license_plate": "А123БВ777",
            "car_model": {
                "id": 1,
                "name": "Camry",
                "brand": "Toyota",
                "comfort_category": {
                    "id": 1,
                    "name": "Первая",
                    "level": 1
                }
            },
            "driver": {
                "id": 1,
                "name": "Петров Петр Петрович",
                "phone": "+7 (999) 123-45-67"
            },
            "status": "available"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 15,
        "total": 10,
        "last_page": 1
    }
}
```

## Тестовые пользователи

Из сидера доступны следующие пользователи:
- `ivan@example.com` / `password` (Директор)
- `petr@example.com` / `password` (Менеджер)
- `sidor@example.com` / `password` (Сотрудник)

## Обработка ошибок

### 401 Unauthorized
Токен отсутствует или недействителен. Выполните логин заново.

### 422 Validation Error
Ошибка валидации входных данных. Проверьте формат дат и обязательные параметры.

**Пример ошибки:**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "start_time": ["The start time field is required."],
        "end_time": ["The end time must be after start time."]
    }
}
```

## Формат дат:

`Y-m-d H:i:s`
   - Пример: `2024-12-25 10:00:00`

