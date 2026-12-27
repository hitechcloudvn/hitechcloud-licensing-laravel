<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Licensing\HttpSender;

/** Registers the HiTechCloud Licensing (ELMS) client, facade alias, commands. */
final class LicensingServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-licensing';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-licensing.php';
    }

    protected function clientClass(): string
    {
        return LicensingClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/licensing-laravel';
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

        return new LicensingClient($options);
    }
}
