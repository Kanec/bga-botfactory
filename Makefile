# Makefile for BGA Template
# Common development tasks for both frontend and backend

# Install all dependencies (Node.js and PHP)
install:
	npm install
	composer install

# Build frontend assets (TypeScript and SCSS)
build:
	npm run build

# Lint frontend and backend code
lint:
	npm run lint
	php vendor/bin/phpcs

# Run all tests (frontend and backend)
test:
	npm test
	php vendor/bin/phpunit

# Clean build outputs (frontend only)
clean:
	rm -rf frontend/js frontend/css

# Show available commands
help:
	@echo "Available targets:"
	@echo "  install   Install all dependencies (Node.js and PHP)"
	@echo "  build     Build frontend assets (TypeScript and SCSS)"
	@echo "  lint      Lint frontend and backend code"
	@echo "  test      Run all tests (frontend and backend)"
	@echo "  clean     Remove frontend build outputs (js, css)"
	@echo "  help      Show this help message"

.PHONY: install build lint test clean help
