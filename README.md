# PHP DDD Order Domain

A pure PHP 8.4 domain model for an order bounded context and backed by a Dockerized PHPUnit + PHPStan setup.

The domain has no runtime dependencies other than PHP itself. Infrastructure concerns are represented by port interfaces; test doubles implement them in the test suite.

## Requirements

- Docker with Compose
- No local PHP installation is required

The local host may have an older PHP version. The Docker image (`php:8.4-cli`) is the source of truth because the domain uses PHP 8.4 property hooks and asymmetric visibility.

If your host UID/GID is not `1000`, pass them explicitly so `vendor/` and cache files stay writable:

```bash
UID=$(id -u) GID=$(id -g) make install
UID=$(id -u) GID=$(id -g) make test
```

## Quick start

```bash
make build
make install
make test
make phpstan
```

Without Make:

```bash
docker compose build
docker compose run --rm php composer install
docker compose run --rm php vendor/bin/phpunit
docker compose run --rm php vendor/bin/phpstan analyse --memory-limit=1G
```

Run a filtered test:

```bash
make test-filter filter=OrderTest
```

Open a shell in the container:

```bash
make shell
```
