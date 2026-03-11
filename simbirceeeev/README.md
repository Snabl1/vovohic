## Dota 2 News Portal (Reddit x CyberSport)

### Запуск локально

- **Требования**: PHP 8.1+, MySQL 8+, включённые расширения `pdo_mysql`, `mbstring`, `gd` (для проверки картинок).
- **Документ-рут**: папка `public/` (в Apache/Nginx или во встроенном сервере PHP).

1) Создай файл `config/config.php` по примеру `config/config.example.php`.
2) Импортируй SQL-схему: `storage/schema.sql` в базу **project_Simbirtsev**.
3) Запусти:

```bash
php -S 127.0.0.1:8000 -t public
```

Открой `http://127.0.0.1:8000/`.

### Админка

- URL: `/admin`
- Логин/пароль админа задаются в `storage/schema.sql` (первый пользователь) или создай вручную и поставь `role=admin`.

### Selenium тесты

- PHP-скрипты лежат в `tests/selenium/` (требуют установленный Selenium Server и браузерный драйвер).
- Доп. инструменты по требованиям `t.txt/t2.txt` лежат в `tools/`.

