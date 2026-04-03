# Variables
DOCKER_COMPOSE = docker-compose

.PHONY: install up down test

install:
	$(DOCKER_COMPOSE) up -d --build
	sleep 10 # On attend que MySQL soit prêt
	$(DOCKER_COMPOSE) exec php composer install
	@echo "L'application est prête sur http://localhost:8080"

up:
	$(DOCKER_COMPOSE) up -d

down:
	$(DOCKER_COMPOSE) down

test:
	$(DOCKER_COMPOSE) exec php ./vendor/bin/phpunit tests