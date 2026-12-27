<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Rdap\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Rdap\RdapClient.
 *
 * @property-read \HiTechCloud\Rdap\Resources\SystemResource $system
 * @property-read \HiTechCloud\Rdap\Resources\RdapResource $rdap
 * @property-read \HiTechCloud\Rdap\Resources\LegacyResource $legacy
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Rdap\RdapClient
 */
final class Rdap extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-rdap';
    }

    /** The underlying client, for resource access: Rdap::client()->system->... */
    public static function client(): \HiTechCloud\Rdap\RdapClient
    {
        /** @var \HiTechCloud\Rdap\RdapClient */
        return static::getFacadeRoot();
    }
}
