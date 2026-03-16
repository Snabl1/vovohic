## Selenium tests (PHP)

### Требования

- Запущен сайт (например): `php -S 127.0.0.1:8000 -t public`
- Запущен Selenium Server (или `chromedriver`) и доступен `http://127.0.0.1:4444/wd/hub`
- Установлены зависимости:

```bash
composer install
```

### Запуск

```bash
php tests/selenium/test_registration.php
php tests/selenium/test_create_post_by_editor.php
php tests/selenium/test_comment_and_reply.php
```

