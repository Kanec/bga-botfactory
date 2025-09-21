This template is designed for Board Game Arena Studio projects, providing a modern workflow with TypeScript, SCSS, and PHP integration.

## Project Structure

See [STRUCTURE.md](STRUCTURE.md) for a diagram and explanation of the project layout.

## Quickstart

1. **Install dependencies**
   ```sh
   npm install
   composer install
   ```
2. **Build the project**
   ```sh
   npm run build
   ```
3. **Run tests**
   - JS/TS: `npm test`
   - PHP: `vendor/bin/phpunit`
4. **Lint and format**
   - JS/TS: `npm run lint` and `npm run format`
   - PHP: `php vendor/bin/phpcs`
5. **Environment variables**
   - Copy `.env.example` to `.env` and edit as needed.
6. **Common tasks**
   - Use the `Makefile` for install, build, lint, test, clean, and help commands.

### Makefile Usage

The Makefile provides shortcuts for common development tasks:

- `make install` – Install all dependencies (Node.js and PHP)
- `make build` – Build frontend assets (TypeScript and SCSS)
- `make lint` – Lint frontend and backend code
- `make test` – Run all tests (frontend and backend)
- `make clean` – Remove frontend build outputs (js, css)
- `make help` – Show available Makefile commands

### 1. Install Dependencies

```sh
npm install
```

### 2. Build the Project

```sh
npm run build
```


### 3. Smoke Test

  **"Hello World from BGA PHP!"**  
  styled in blue.

### 4. Customization


### 5. Extensions

Recommended VS Code extensions are listed in `.vscode/extensions.json`.

### 6. Documentation



## Checklist



## License

MIT

# Contributing

See [CONTRIBUTING.md](.github/CONTRIBUTING.md) for guidelines on contributing, coding standards, and pull request process.

## Coding Standards

- **PHP:** Follows PSR-12. Use PHP_CodeSniffer for style checks.
- **TypeScript/JavaScript:** Uses ESLint and Prettier. Prefer ES6+ syntax.
- **SCSS/CSS:** BEM naming convention.

## Testing

- **JS/TS:**
  - Run tests with:
    ```sh
    npm test
    ```
- **PHP:**
  - Run tests with:
    ```sh
    vendor/bin/phpunit
    ```

## Linting & Formatting

- **JS/TS:**
  - Lint: `npm run lint`
  - Format: `npm run format`
- **PHP:**
  - Lint: `php -l modules/`
  - Style: `vendor/bin/phpcs modules/`


## BGA Studio Deployment

- See BGA Studio documentation for deployment steps: https://en.doc.boardgamearena.com/Studio:_Game_framework
- The main PHP module file is in `backend/modules/helloworld.game.php` and is annotated for new developers.
- Update the module name and logic as needed for your game.

## Git Hooks and Commit Best Practices

This template uses [Husky](https://typicode.github.io/husky) to enforce best practices:

- **Pre-commit:** Runs `npm run build:js` to ensure TypeScript builds without errors before each commit.
- **Commit message:** Uses [Commitlint](https://commitlint.js.org/) with the [Conventional Commits](https://www.conventionalcommits.org/) standard. Example commit message:
  
  ```
  feat: add new scoring system
  fix: correct player turn logic
  docs: update README with setup instructions
  ```

If a commit does not follow these rules, it will be rejected.

To set up hooks after cloning, run:
```sh
npm install
```

For more info, see [Husky docs](https://typicode.github.io/husky) and [Commitlint docs](https://commitlint.js.org/).
