<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Rdap\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud RDAP endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/health', 'system->health()', 'public'],
        ['GET', '/help', 'rdap->help()', 'public'],
        ['GET', '/domain/{name}', 'rdap->getDomain()', 'public'],
        ['GET', '/nameserver/{name}', 'rdap->getNameserver()', 'public'],
        ['GET', '/entity/{handle}', 'rdap->getEntity()', 'public'],
        ['GET', '/api2/check_exists.php', 'legacy->legacyCheckExists()', 'public'],
        ['GET', '/api2/rdap_check.php', 'legacy->legacyRdapCheck()', 'public'],
        ['GET', '/api2/whois.php', 'legacy->legacyWhois()', 'public'],
        ['GET', '/api2/rdap_whois.php', 'legacy->legacyRdapWhois()', 'public'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:rdap:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud RDAP API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudRdap::client()->...');

        return self::SUCCESS;
    }
}
