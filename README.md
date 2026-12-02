# Lucky Link

Тестове завдання: реєстрація з унікальним посиланням на сторінку A, яке діє 7 днів. 
На сторінці A користувач може перегенерувати або деактивувати посилання, зіграти в «I'm feeling lucky» і переглянути 3 останні результати.

**Стек:** PHP 8.4, Laravel 13, MySQL 8.4.


## dev
```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan make:request RegisterRequest
docker compose exec app php artisan route:list --except-vendor

docker compose exec app php artisan test
docker compose exec app ./vendor/bin/pint
```


## Запуск через Docker

Потрібен Docker із Compose.

```bash
git clone https://github.com/Nazar1251s/lucky-link lucky-link
cd lucky-link
cp .env.example .env
docker compose up -d --build
```

Під час першого запуску контейнер `app` встановлює залежності Composer і виконує міграції, тому це може тривати близько хвилини.

```bash
# дочекатися, поки контейнер app встановить залежності (docker compose logs -f app)
docker compose exec app php artisan key:generate
```

Відкрити http://localhost:8000

Якщо порт 8000 зайнятий: `APP_PORT=8090 docker compose up -d`.

Запустити тести:

```bash
docker compose exec app php artisan test
```

Зупинити:

```bash
docker compose down      # база даних зберігається
docker compose down -v   # база даних видаляється
```

## Запуск без Docker

Потрібні PHP 8.4 (розширення `pdo_mysql`, `pdo_sqlite`), Composer і MySQL.

1. Склонувати репозиторій і встановити залежності:
   ```bash
   git clone https://github.com/Nazar1251s/lucky-link lucky-link
   cd lucky-link
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Створити базу даних і користувача:
   ```sql
   CREATE DATABASE lucky CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'lucky'@'localhost' IDENTIFIED BY 'secret';
   GRANT ALL PRIVILEGES ON lucky.* TO 'lucky'@'localhost';
   ```
3. Вказати в `.env` `DB_PASSWORD=secret` (або власні дані підключення в `DB_*`).
4. Виконати міграції та запустити сервер:
   ```bash
   php artisan migrate
   php artisan serve
   ```
5. Відкрити http://127.0.0.1:8000.

Запустити тести (вони працюють на SQLite у пам'яті, MySQL не потрібен):

```bash
php artisan test
```

## Як це працює

1. На головній сторінці є форма реєстрації: **Username**, **Phonenumber** і кнопка **Register**.
2. Після реєстрації користувача перенаправляє на сторінку A за унікальним посиланням `/a/{token}`. 
   Посилання діє 7 днів, після цього повертає 404.
3. Сторінка A:
   - **Regenerate link**: поточне посилання перестає діяти, видається нове (теж на 7 днів).
   - **Deactivate link**: посилання одразу перестає діяти.
   - **Imfeelinglucky**: випадкове число від 1 до 1000. Парне означає **Win**, непарне означає **Lose** (сума 0). Сума виграшу:

     | Число | Сума |
     |---|---|
     | > 900 | 70% від числа |
     | > 600 | 50% |
     | > 300 | 30% |
     | ≤ 300 | 10% |

   - **History**: 3 останні результати.

Історія ігор прив'язана до користувача, а не до посилання, тому зберігається після перегенерації посилання.
