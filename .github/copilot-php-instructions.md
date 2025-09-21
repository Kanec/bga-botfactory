# Copilot PHP Coding Conventions for BGA Modules

These instructions ensure all PHP code generated or reviewed by GitHub Copilot for this project follows Board Game Arena (BGA) and PSR-12 standards, as well as project-specific conventions.

## File Structure
- The file-level docblock must immediately follow the `<?php` tag, with a single blank line after the docblock.
- The `namespace` declaration must come after the docblock and blank line, before any other code.
- All `require_once` or `include` statements must come after the namespace declaration.
- Only one class per file.

## Class and Method Naming
- Class names must be in PascalCase (e.g., `HelloWorldGame`).
- Method names must be in camelCase (e.g., `setupNewGame`).
- All methods must declare visibility (`public`, `protected`, or `private`).
- Class must extend the appropriate BGA base class (e.g., `\TableGame`, `\TableView`).

## Namespaces
- All classes must be in a namespace of at least one level (e.g., `namespace BgaTemplate;`).
- Use fully qualified names for parent classes in `extends` (e.g., `extends \TableGame`).

## Docblocks
- Each file must have a file-level docblock describing its purpose.
- Each class and method must have a docblock describing its purpose and parameters/return values.

## Side Effects
- Avoid mixing symbol declarations (classes, functions) and side effects (e.g., require/include, logic) in the same file unless required by BGA framework.
- If require/include is needed, place it after the namespace and before the class.

## Formatting
- Use PSR-12 formatting: 4 spaces for indentation, no tabs.
- Header blocks must be separated by a single blank line.
- Add a blank line after the file-level docblock and before the namespace.
- Add a blank line after the namespace and before require/include statements.
- Add a blank line before each class and function/method definition.

## Example Template
```php
<?php
/**
 * File description here.
 */

namespace BgaTemplate;

require_once(APP_GAMEMODULE_PATH . 'module/table/table.game.php');

/**
 * Class description here.
 */
class HelloWorld extends \TableGame
{
    /**
     * Constructor description here.
     */
    public function __construct()
    {
        parent::__construct();
        // ...
    }

    /**
     * Method description here.
     */
    public function exampleMethod($param)
    {
        // ...
    }
}
```

## Linting
- All code must pass PHP_CodeSniffer (phpcs) with the project's `phpcs.xml` ruleset.
- Use PHPCBF to auto-fix fixable issues before committing.

---

Use these conventions for all PHP code generation and review in this project.