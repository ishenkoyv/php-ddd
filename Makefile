DC ?= docker compose
SERVICE ?= php

.PHONY: build install test test-filter phpstan shell

build:
	$(DC) build

install:
	$(DC) run --rm $(SERVICE) composer install

test:
	$(DC) run --rm $(SERVICE) vendor/bin/phpunit

test-filter:
	$(DC) run --rm $(SERVICE) vendor/bin/phpunit --filter "$(filter)"

phpstan:
	$(DC) run --rm $(SERVICE) vendor/bin/phpstan analyse --memory-limit=1G

shell:
	$(DC) run --rm $(SERVICE) sh
