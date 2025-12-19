.PHONY: bash migrate test

bash:
	docker compose exec app bash

migrate:
	docker compose exec app php artisan migrate

test:
	docker compose exec app php artisan test
