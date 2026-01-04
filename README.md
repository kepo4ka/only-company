# (Pet project) 
## Only Company - Система управления служебными автомобилями 

Система для управления служебными автомобилями компании с возможностью бронирования поездок сотрудниками. 

## Технологии

- **Backend:** Laravel 12
- **Frontend:** Livewire 3, Bootstrap 5
- **База данных:** MySQL 8
- **Кэш:** Database (Redis 7 доступен, но не используется)
- **API:** Laravel Sanctum
- **Контейнеризация:** Docker, Docker Compose

## Структура проекта

- `src/` - основной код Laravel приложения
- `docker/` - конфигурация Docker
- `docker-compose.yml` - конфигурация контейнеров
- `Makefile` - команды для управления проектом

## Требования

- Docker и Docker Compose
- Make (опционально, для удобства)

## Установка и запуск

### 1. Клонирование репозитория

```bash
git clone <repository-url>
cd only-company
```

### 2. Настройка окружения

Создайте файл `.env` в директории `src/` на основе `.env.example`:

```bash
cd src
cp .env.example .env
```

Настройте переменные окружения (если нужно изменить значения по умолчанию):

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=only_company
DB_USERNAME=root
DB_PASSWORD=root
```

### 3. Запуск контейнеров

```bash
# Из корневой директории проекта
make up
```

Или без Make:

```bash
docker-compose up -d
```

### 4. Установка зависимостей

```bash
make install
```

Или:

```bash
docker-compose run --rm app composer install
```

### 5. Генерация ключа приложения

```bash
make artisan key:generate
```

Или:

```bash
docker-compose exec app php artisan key:generate
```

### 6. Запуск миграций и сидеров

```bash
make fresh
```

Или:

```bash
docker-compose exec app php artisan migrate:fresh --seed
```

### 7. Сборка frontend assets

```bash
make vite-build
```

Или:

```bash
docker-compose exec app npm install
docker-compose exec app npm run build
```

## Доступ к приложению

После запуска приложение будет доступно по следующим адресам:

- **Веб-приложение (админка):** http://localhost:81
- **API:** http://localhost:81/api
- **phpMyAdmin:** http://localhost:9090

## Вход в админку

**URL:** http://localhost:81/admin/login

**Тестовые пользователи:**
- `ivan@example.com` / `password` (Директор)
- `petr@example.com` / `password` (Менеджер)
- `sidor@example.com` / `password` (Сотрудник)

## Основные команды

### Управление контейнерами

```bash
make up          # Запустить контейнеры
make down        # Остановить контейнеры
make status      # Статус контейнеров
make logs        # Логи приложения
make logs-all    # Логи всех контейнеров
```

### Работа с базой данных

```bash
make migrate     # Запустить миграции
make fresh       # Пересоздать БД с сидерами
make seed        # Запустить сидеры
```

### Работа с кодом

```bash
make bash        # Войти в контейнер приложения
make artisan     # Выполнить artisan команду
make composer    # Выполнить composer команду
make test        # Запустить тесты
```

### Frontend

```bash
make npm-install # Установить npm зависимости
make vite        # Запустить Vite dev server
make vite-build  # Собрать assets для production
```

### Очистка

```bash
make optimize    # Очистить кэш Laravel
make clean       # Полная очистка и пересборка
make reset       # Полный сброс окружения
```

## API

### Аутентификация

- `POST /api/auth/login` - Вход и получение токена
- `POST /api/auth/logout` - Выход
- `GET /api/auth/me` - Информация о текущем пользователе

### Автомобили

- `GET /api/cars/available` - Получить список доступных автомобилей

**Параметры запроса:**
- `start_time` (required) - начало поездки (формат: `Y-m-d H:i:s`)
- `end_time` (required) - окончание поездки (формат: `Y-m-d H:i:s`)
- `car_model_id` (optional) - фильтр по модели
- `comfort_category_id` (optional) - фильтр по категории комфорта
- `page` (optional) - номер страницы
- `per_page` (optional) - элементов на странице (по умолчанию 15)

**Пример:**
```
GET /api/cars/available?start_time=2026-12-25 10:00:00&end_time=2026-12-25 12:00:00
```

Подробная документация API находится в файле `README_POSTMAN.md`. Postman коллекцию для тестирования API можно найти в репозитории проекта.

## Структура модулей

### Админ-панель

- **Dashboard** - статистика и обзор
- **Категории комфорта** - управление категориями
- **Должности** - управление должностями и их категориями комфорта
- **Модели автомобилей** - управление моделями
- **Водители** - управление водителями
- **Автомобили** - управление автомобилями и их статусами
- **Сотрудники** - управление пользователями
- **Поездки** - управление бронированиями

## Переменные окружения Docker

Можно настроить через `.env` файл в корне проекта:

- `APP_PORT` - порт веб-приложения (по умолчанию: 81)
- `DB_PORT` - порт MySQL (по умолчанию: 3306)
- `REDIS_PORT` - порт Redis (по умолчанию: 6379)
- `PHPMYADMIN_DASHBOARD_PORT` - порт phpMyAdmin (по умолчанию: 9090)
- `VITE_PORT` - порт Vite dev server (по умолчанию: 5173)

## Разработка

### Запуск Vite dev server

```bash
make vite
```

### Просмотр логов

```bash
make logs        # Логи Laravel
make logs-all    # Логи всех контейнеров
```

### Вход в контейнер

```bash
make bash
```

## Тестирование

```bash
make test
```

