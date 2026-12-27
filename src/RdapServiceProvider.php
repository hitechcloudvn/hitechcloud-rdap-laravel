<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Rdap;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Rdap\RdapClient;
use HiTechCloud\Rdap\HttpSender;

/** Registers the HiTechCloud RDAP client, facade alias, commands. */
final class RdapServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-rdap';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-rdap.php';
    }

    protected function clientClass(): string
    {
        return RdapClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/rdap-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new RdapClient($options);
    }
}
