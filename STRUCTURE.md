# Project Structure

```
backend/
  modules/
    helloworld.game.php
    helloworld_view.php
    gameinfos.inc.php
  tests/
    HelloWorldTest.php
frontend/
  index.html
  main.ts
  __tests__/
    main.test.ts
  styles/
    style.scss
  css/
  img/
.env.example
Makefile
README.md
STRUCTURE.md
TEMPLATE.md
```

- **backend/**: PHP backend logic and BGA modules
- **frontend/**: All frontend code, assets, and build outputs
  - **index.html**: Main HTML entry point
  - **main.ts**: TypeScript entry point
  - **__tests__/**: Frontend unit/integration tests
  - **styles/**: SCSS source files
  - **css/**: Compiled CSS output
  - **js/**: Compiled JavaScript output
  - **img/**: Frontend images/assets
- **.env.example**: Example environment variables
- **Makefile**: Common build/test/lint commands
