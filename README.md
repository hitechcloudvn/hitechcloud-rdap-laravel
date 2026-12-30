<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud RDAP for Laravel: RDAP domain lookups from Laravel, without a key"></p>

# HiTechCloud RDAP for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud RDAP. It registers the PHP client `hitechcloud/rdap-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12; the API itself needs no key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-rdap-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-rdap-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Domain; Nameserver; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-rdap-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/rdap-laravel)](https://packagist.org/packages/hitechcloud/rdap-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/rdap-sdk`](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/rdap-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/rdap-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-rdap-config
```

The service provider and the `HiTechCloudRdap` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_RDAP_URL` | API base URL (default `https://rdap.hitechcloud.vn`) |
| `HITECHCLOUD_RDAP_TIMEOUT`, `HITECHCLOUD_RDAP_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-rdap.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Rdap\RdapClient;
use HiTechCloud\Laravel\Rdap\Facades\Rdap;

$result = Rdap::client()->system->health();

// or inject the client
public function show(RdapClient $client) { return $client->system->health(); }
```

Errors are `HiTechCloud\Rdap\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `system` | 1 | RDAP service health |
| `rdap` | 4 | RDAP help; RDAP domain lookup for domains sponsored by this registrar and the HiTechCloud registry TLDs; RDAP nameserver lookup; RDAP entity lookup |
| `legacy` | 4 | Legacy availability check; Legacy check returning AVAILABLE/REGISTERED/ERROR; Legacy WHOIS text; Legacy RDAP-derived WHOIS text |

Each group is a property of the client, for example `Rdap::client()->system`. `php artisan hitechcloud:rdap:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:rdap:ping        # check configuration and connectivity
php artisan hitechcloud:rdap:endpoints   # list the 9 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Rdap\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
