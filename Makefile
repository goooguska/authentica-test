DOCKER_COMPOSE = docker compose -p authentica-redis -f ./docker/docker-compose.redis.yml

run-redis:
	$(DOCKER_COMPOSE) up -d

stop-redis:
	$(DOCKER_COMPOSE) stop

setup: install migrate seed test run-redis serve

install:
	composer install

migrate:
	php artisan migrate

seed:
	php artisan seed:categories

serve:
	php artisan serve

test:
	php artisan test