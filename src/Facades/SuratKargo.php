<?php

namespace FurkanMeclis\SuratKargo\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed call(string $method, array $params = [])
 * @method static mixed __call(string $method, array $arguments)
 * @method static string getLastRequest()
 * @method static string getLastResponse()
 * @method static \FurkanMeclis\SuratKargo\Data\Services getClient()
 *
 * @see \FurkanMeclis\SuratKargo\Client\SuratKargoClient
 */
class SuratKargo extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'suratkargo';
    }
}
