<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Rdap\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Rdap\Facades\Rdap;
use HiTechCloud\Laravel\Rdap\RdapServiceProvider;
use HiTechCloud\Rdap\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Rdap\RdapClient::class);
        Rdap::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, RdapServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudRdap' => Rdap::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-rdap.base_url', 'https://api.example.test/v1');
    }
}
