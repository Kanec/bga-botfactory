# Copilot Commit Message Instructions

To ensure all commit messages in this project are clear, conventional, and compatible with commitlint, follow these rules when generating or reviewing commit messages:

## Conventional Commit Format
- Use the format: `<type>(<scope>): <subject>`
- Example: `feat(game): add player turn logic`

### Types
- **feat**: A new feature
- **fix**: A bug fix
- **chore**: Routine tasks, build scripts, dependencies, or maintenance
- **docs**: Documentation only changes
- **style**: Formatting, missing semi colons, etc. (no code change)
- **refactor**: Code change that neither fixes a bug nor adds a feature
- **perf**: Performance improvement
- **test**: Adding or correcting tests
- **ci**: Changes to CI/CD configuration

### Scope
- Use a short, lowercase word describing the area affected (e.g., `game`, `view`, `php`, `ci`, `deps`).
- Scope is optional but recommended for clarity.

### Subject
- Use the imperative mood ("fix", not "fixed" or "fixes").
- Keep it concise (max 72 characters).
- Do not end with a period.

## Body (Optional)
- Use the body to explain what and why vs. how, if needed.
- Wrap lines at 72 characters.

## Footer (Optional)
- Reference issues or breaking changes.

## Examples
```
fix(view): correct header block spacing for PHPCS
feat(game): implement setupNewGame logic
chore(ci): add tsc type-checking to workflow
refactor(php): update class to use namespaces
```

---

Use these conventions for all commit messages in this project. All commits must pass commitlint and Husky pre-commit hooks.