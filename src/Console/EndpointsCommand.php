<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Licensing (ELMS) endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['POST', '/license/verify', 'license->verifyLicense()', 'public'],
        ['POST', '/license/activate', 'license->activateLicense()', 'public'],
        ['POST', '/license/deactivate', 'license->deactivateLicense()', 'public'],
        ['POST', '/license/verify_local', 'license->verifyLocalKey()', 'public'],
        ['POST', '/license/public_verify', 'license->publicVerifyLicense()', 'public'],
        ['POST', '/updates/check', 'updates->checkUpdates()', 'public'],
        ['GET', '/products', 'products->listProducts()', 'public'],
        ['GET', '/products/{product_key}/version.json', 'products->getProductVersionJson()', 'public'],
        ['POST', '/license/create', 'partner->createLicense()', 'dangerous'],
        ['POST', '/license/renew', 'partner->renewLicense()', 'dangerous'],
        ['POST', '/license/reset', 'partner->resetLicense()', ''],
        ['POST', '/license/reissue', 'partner->reissueLicense()', ''],
        ['POST', '/license/revoke', 'partner->revokeLicense()', 'dangerous'],
        ['POST', '/license/suspend', 'partner->suspendLicense()', ''],
        ['POST', '/license/unsuspend', 'partner->unsuspendLicense()', ''],
        ['POST', '/license/terminate', 'partner->terminateLicense()', 'dangerous'],
        ['POST', '/contract/create', 'contract->contractCreateLicense()', 'dangerous'],
        ['POST', '/contract/destroy', 'contract->contractDestroyLicense()', 'dangerous'],
        ['POST', '/contract/info', 'contract->contractInfo()', ''],
        ['POST', '/downloads/get', 'downloads->getDownload()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:licensing:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Licensing (ELMS) API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudLicensing::client()->...');

        return self::SUCCESS;
    }
}
