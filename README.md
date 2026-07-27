<p align="center"><img width="200" src="docs/public/art/uglyphp-logo.png" alt="UglyPHP Logo"></p>

<p align="center">
    <a href="https://uglyphp.dev/">
        <img src="https://img.shields.io/badge/website-uglyphp.dev-6D4AFF" alt="Website">
    </a>
    <a href="https://x.com/uglyphp">
        <img src="https://img.shields.io/badge/follow-%40uglyphp-000000?logo=x" alt="Follow @uglyphp">
    </a>
    <a href="LICENSE">
        <img src="https://img.shields.io/badge/license-MIT-blue" alt="License">
    </a>
</p>

## Introduction

UglyPHP is a typed, zero-runtime design-system engine for Laravel that lets you define styles in PHP and compiles them into deterministic, scoped CSS.

```php
use UglyPHP\Style;

$button = Style::make()
    ->display('inline-flex')
    ->paddingX(16)
    ->paddingY(10)
    ->background('#6d4aff')
    ->color('#ffffff')
    ->rounded(8)
    ->hover(fn (Style $style) => $style->background('#5b3ef5'));

$button->className(); // "ugly-…"  (stable, content-based)
$button->compile();   // the scoped CSS
```

Write ugly. Ship beautiful.

## Official Documentation

You can read the official documentation on the [UglyPHP website](https://uglyphp.dev/).

## Installation

```bash
composer require uglyphp/uglyphp
```

Requires PHP `^8.3` and Laravel 12 or 13. The service provider is auto-discovered.

## Local Development

```bash
git clone <repository-url> && cd uglyphp
composer install
```

```bash
composer test      # run the test suite (Pest)
composer analyse   # run static analysis (PHPStan / larastan, level 8)
composer lint      # check code style (Pint)
composer format    # apply code style
```

To run the documentation site locally:

```bash
npm install
npm run docs:dev
```

## Contributing

Thank you for considering contributing to UglyPHP. Please keep changes covered by tests and consistent with the existing code style (`composer test`, `composer analyse`, `composer lint` should all pass).

## Code of Conduct

In order to ensure that the community is welcoming to all, please review and abide by Laravel's [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

Please do **not** open public issues for security vulnerabilities. Report them privately to **security@uglyphp.dev**.

## License

UglyPHP is open-sourced software licensed under the [MIT license](LICENSE).
