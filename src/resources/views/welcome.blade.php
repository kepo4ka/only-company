<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Only Company - Система управления служебными автомобилями</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <h1 class="mb-3">Only Company</h1>
                <p class="text-muted mb-4">Система управления служебными автомобилями (Pet project)</p>

                <div class="mb-4">
                    <h3 class="h5 mb-2">Описание проекта</h3>
                    <p class="text-muted">
                        Система для управления служебными автомобилями компании с возможностью бронирования поездок сотрудниками.
                        Позволяет сотрудникам выбирать доступные автомобили на запланированное время поездки с учетом их должности и категории комфорта.
                    </p>
                </div>

                <div class="mb-4">
                    <h3 class="h5 mb-2">Технологии</h3>
                    <ul class="list-unstyled">
                        <li><strong>Backend:</strong> Laravel 12</li>
                        <li><strong>Frontend:</strong> Livewire 3, Bootstrap 5</li>
                        <li><strong>База данных:</strong> MySQL 8</li>
                        <li><strong>Кэш:</strong> Database (Redis 7 доступен, но не используется)</li>
                        <li><strong>API:</strong> Laravel Sanctum</li>
                        <li><strong>Контейнеризация:</strong> Docker, Docker Compose</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h3 class="h5 mb-2">Основные ссылки</h3>
                    <div class="mb-3">
                        <h4 class="h6 mb-1">Административная панель</h4>
                       
                        <a href="/admin/login" class="btn btn-primary btn-sm">Войти в админку</a>
                    </div>

                    <div>
                        <h4 class="h6 mb-1">API</h4>
                        <div class="mb-2">
                            <small class="d-block mb-1">
                                <code>POST /api/auth/login</code> - Авторизация
                            </small>
                            <small class="d-block">
                                <code>GET /api/cars/available</code> - Список доступных автомобилей
                            </small>
                        </div>
                        <p class="text-muted small mt-2 mb-0">
                            Postman коллекция для API в репозитории - в файле <b>Only Company API.postman_collection.json</b>
                        </p>
                    </div>
                </div>

                <div class="mb-0">
                    <h3 class="h5 mb-2">Быстрый старт</h3>
                    <p class="small mb-2"><strong>Тестовые пользователи для админки:</strong></p>
                    <ul class="list-unstyled small">
                        <li><code>ivan@example.com</code> / <code>password</code> (Директор)</li>
                        <li><code>petr@example.com</code> / <code>password</code> (Менеджер)</li>
                        <li><code>sidor@example.com</code> / <code>password</code> (Сотрудник)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
