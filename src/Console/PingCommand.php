<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing\Console;

use Illuminate\Console\Command;
use HiTechCloud\Licensing\LicensingClient;
use HiTechCloud\Licensing\Exception\ApiError;

/** Checks connectivity and credentials by calling listProducts (GET /products). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:licensing:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Licensing (ELMS)';

    public function handle(LicensingClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->products->listProducts();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /products');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
