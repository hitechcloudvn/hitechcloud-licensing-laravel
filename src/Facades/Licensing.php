<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Licensing\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Licensing\LicensingClient.
 *
 * @property-read \HiTechCloud\Licensing\Resources\LicenseResource $license
 * @property-read \HiTechCloud\Licensing\Resources\UpdatesResource $updates
 * @property-read \HiTechCloud\Licensing\Resources\ProductsResource $products
 * @property-read \HiTechCloud\Licensing\Resources\PartnerResource $partner
 * @property-read \HiTechCloud\Licensing\Resources\ContractResource $contract
 * @property-read \HiTechCloud\Licensing\Resources\DownloadsResource $downloads
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Licensing\LicensingClient
 */
final class Licensing extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-licensing';
    }

    /** The underlying client, for resource access: Licensing::client()->license->... */
    public static function client(): \HiTechCloud\Licensing\LicensingClient
    {
        /** @var \HiTechCloud\Licensing\LicensingClient */
        return static::getFacadeRoot();
    }
}
