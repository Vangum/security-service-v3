# Учёт посетителей

Веб-приложение для ведения журнала посетителей организации. Система хранит данные о визитах, документах, должностях и отделах, поддерживает поиск, пагинацию и мягкое удаление записей.

---

## Скриншоты

![Список посетителей](docs/screenshots/visitors-list.png)
![Добавление посетителя](docs/screenshots/visitor-create.png)
![Справочник отделов](docs/screenshots/departments.png)

---

## Стек

- **Backend** — PHP 8.3, Laravel 13
- **Frontend** — Vue 3, Vuetify 4, Pinia, Vue Router, TypeScript
- **БД** — PostgreSQL
- **Сборка** — Vite 7, SCSS

---

## Установка

### Требования

- PHP >= 8.2
- Composer, Node.js >= 20
- PostgreSQL

### Шаги

```bash
# 1. Зависимости
composer install && npm install

# 2. Окружение
cp .env.example .env
php artisan key:generate
```

Заполнить `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=security
DB_USERNAME=
DB_PASSWORD=
```

```bash
# 3. Миграции
php artisan migrate

# 4. Тестовые данные (опционально, ~5000 посетителей)
php artisan db:seed

# 5. Запуск
composer dev
```

Приложение доступно на `http://localhost:8000`.

---

## Команды

```bash
composer dev          # Laravel + Vite + очередь + логи
composer test         # PHPUnit

npm run build         # Продакшен-сборка фронтенда
npm run lint:fix      # ESLint с автоисправлением
npm run type-check    # vue-tsc

./vendor/bin/pint     # Стиль PHP-кода
```
