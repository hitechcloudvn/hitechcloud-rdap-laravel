<p align="center"><img src="images/banner-en.png" alt="HiTechCloud RDAP for Laravel"></p>

# HiTechCloud RDAP for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

RDAP domain lookups from Laravel, without a key.

Download: [PowerPoint](hitechcloud-rdap-laravel-en.pptx) · [PDF](hitechcloud-rdap-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| A WHOIS command is started from PHP and its text is parsed | The injected client returns RDAP data as arrays |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:rdap:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Domain; Nameserver; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/rdap-laravel | This package: provider, facade, config file and commands |
| hitechcloud/rdap-sdk | PHP client with 9 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-rdap.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Run the ping command
3. Inject the client where you need it

```bash
composer require hitechcloud/rdap-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-rdap-config

# .env needs nothing: the API is public

php artisan hitechcloud:rdap:ping
php artisan hitechcloud:rdap:endpoints
```

## Keep in mind

- **Names at HiTechCloud only.** The server answers for domains it is responsible for, not for every TLD
- **60 requests per minute per IP.** Cache answers when you check lists of names
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-rdap-laravel-en.pdf)
