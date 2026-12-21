# NZ Business MCP Server

## Running PHP

Run every PHP command through Docker, never on the host. That covers `php`, `artisan`, `composer`, Pint and the tests:

```sh
docker compose exec php artisan test
docker compose exec php composer install
docker compose exec php vendor/bin/pint
```

If the container isn't running, start it with `docker compose up -d`.
