.PHONY: bash test install queue

DC = docker compose
APP = app

bash:
	$(DC) exec $(APP) bash

test:
	$(DC) exec $(APP) php artisan test

install:
	test -f .env || cp .env.example .env
	$(DC) exec $(APP) composer install
	$(DC) exec $(APP) php artisan key:generate
	$(DC) exec $(APP) php artisan migrate
	$(DC) exec $(APP) sh -lc 'mkdir -p storage/logs storage/framework/{cache,sessions,views} bootstrap/cache'
	$(DC) exec $(APP) chown -R www-data:www-data storage bootstrap/cache

queue:
	$(DC) up -d queue
