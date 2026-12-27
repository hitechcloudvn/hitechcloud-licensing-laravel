<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing\Tests;

use HiTechCloud\Laravel\Licensing\Console\EndpointsCommand;
use HiTechCloud\Laravel\Licensing\Facades\Licensing;
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Licensing\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(LicensingClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-licensing'));
        self::assertSame($client, Licensing::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Licensing::client()->products->listProducts();
        self::assertSame('/v1/products', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertArrayNotHasKey('X-Api-Key', $this->sender->calls[0]['headers']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Licensing::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(20, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:licensing:endpoints')
            ->expectsOutputToContain('/license/verify')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:licensing:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:licensing:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/licensing-laravel')->assertExitCode(0);
    }
}
