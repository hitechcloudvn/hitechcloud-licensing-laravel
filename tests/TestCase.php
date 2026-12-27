<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Licensing\Facades\Licensing;
use HiTechCloud\Laravel\Licensing\LicensingServiceProvider;
use HiTechCloud\Licensing\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Licensing\LicensingClient::class);
        Licensing::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, LicensingServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudLicensing' => Licensing::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-licensing.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-licensing.key', 'test_key');
        $app['config']->set('hitechcloud-licensing.secret', 'test_secret');
    }
}
