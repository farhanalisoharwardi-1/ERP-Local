.PHONY: up down build install app-new key migrate seed tinker artisan composer bash init

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build --pull --no-cache

bash:
	docker compose exec app bash

composer:
	docker compose exec app composer $(cmd)

artisan:
	docker compose exec app php artisan $(cmd)

init:
	# Create new Laravel app if not present
	@if [ ! -f artisan ]; then \
		docker compose run --rm app composer create-project --prefer-dist laravel/laravel:^11.0 . ; \
	fi ; \
	docker compose exec app php artisan key:generate ; \
	docker compose exec app php artisan storage:link

app-new:
	# Force create a new Laravel app (CAUTION: overwrites)
	rm -rf app bootstrap config database public resources routes storage tests vendor composer.* artisan ; \
	docker compose run --rm app composer create-project --prefer-dist laravel/laravel:^11.0 .

key:
	docker compose exec app php artisan key:generate

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan db:seed
