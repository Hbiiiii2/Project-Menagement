.PHONY: help install test test-coverage lint format analyze docker-up docker-down docker-build docker-logs

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Targets:'
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  %-15s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

install: ## Install dependencies
	composer install
	npm install

test: ## Run tests
	./vendor/bin/pest

test-coverage: ## Run tests with coverage
	./vendor/bin/pest --coverage

lint: ## Run Pint code style checker
	./vendor/bin/pint --test

format: ## Format code with Pint
	./vendor/bin/pint

analyze: ## Run PHPStan static analysis
	./vendor/bin/phpstan analyse

docker-up: ## Start Docker containers
	docker-compose up -d

docker-down: ## Stop Docker containers
	docker-compose down

docker-build: ## Build Docker images
	docker-compose build

docker-logs: ## Show Docker logs
	docker-compose logs -f

setup: install ## Setup the project
	cp .env.example .env
	php artisan key:generate
	php artisan migrate
	php artisan db:seed

ci: lint analyze test ## Run CI checks
