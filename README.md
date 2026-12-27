# HiTechCloud RDAP for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud RDAP PHP SDK](https://github.com/hitechcloudvn/hitechcloud-rdap-sdk) (`hitechcloud/rdap-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-rdap-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-rdap-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Rdap\RdapClient;
use HiTechCloud\Laravel\Rdap\Facades\Rdap;

$result = Rdap::client()->system->health();

// or inject the client
public function show(RdapClient $client) { return $client->system->health(); }
```

Errors are `HiTechCloud\Rdap\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
