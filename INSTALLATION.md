# Запуск проекта

## 1. Настройка окружения

``` bash
cp .env.example .env
php artisan key:generate
```

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=authentica_test
DB_USERNAME=root
DB_PASSWORD=
```

## 2. Запуск проекта

``` bash
make setup
```

---

## Описание Makefile

### Полная установка и запуск проекта

``` bash
make setup 
```

### Установка зависимостей

``` bash
make install 
```

### Запуск миграций

``` bash
make migrate 
```

### Заполнение таблицы `categories`

``` bash
make seed 
```

### Запуск сервера

``` bash
make serve 
```

### Запуск тестов

``` bash
make test 
```

### Запуск redis

``` bash
make run-redis 
```

### Остановка redis

``` bash
make stop-redis 
```

