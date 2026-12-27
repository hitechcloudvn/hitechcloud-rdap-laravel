<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Rdap\Tests;

use HiTechCloud\Laravel\Rdap\Console\EndpointsCommand;
use HiTechCloud\Laravel\Rdap\Facades\Rdap;
use HiTechCloud\Rdap\RdapClient;
use HiTechCloud\Rdap\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(RdapClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-rdap'));
        self::assertSame($client, Rdap::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Rdap::client()->system->health();
        self::assertSame('/v1/health', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertArrayNotHasKey('Authorization', $this->sender->calls[0]['headers']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Rdap::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(9, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:rdap:endpoints')
            ->expectsOutputToContain('/health')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:rdap:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:rdap:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/rdap-laravel')->assertExitCode(0);
    }
}
