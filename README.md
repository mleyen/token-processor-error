To reproduce the issue:

1. Run the following commands:
```bash
composer install
bin/console doctrine:database:create
bin/console doctrine:schema:create
bin/console app:user:create -m user@example.com -p password
symfony serve
```

2. Navigate to `http://127.0.0.1:8000/login`

3. Login with credentials `user@example.com` and `password`

4. Click the "test page" link

5. You should see the "500 Internal Server Error" page
