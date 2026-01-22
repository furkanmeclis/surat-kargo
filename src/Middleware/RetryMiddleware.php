<?php

namespace FurkanMeclis\SuratKargo\Middleware;

use Closure;
use FurkanMeclis\SuratKargo\Exceptions\SoapException;

class RetryMiddleware
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Handle the middleware call
     *
     * @param mixed $request
     * @param Closure $next
     * @return mixed
     * @throws SoapException
     */
    public function handle($request, Closure $next)
    {
        $retryCount = $this->config['retry_count'] ?? 3;
        $retryDelays = $this->config['retry_delays'] ?? [500, 1000, 2000];
        $lastException = null;

        for ($attempt = 0; $attempt < $retryCount; $attempt++) {
            try {
                return $next($request);
            } catch (\SoapFault $e) {
                $lastException = $e;

                // If not the last attempt, wait and retry
                if ($attempt < $retryCount - 1) {
                    $delay = $retryDelays[$attempt] ?? ($retryDelays[count($retryDelays) - 1] ?? 2000);
                    usleep($delay * 1000); // in microseconds
                    continue;
                }
            } catch (\Exception $e) {
                // Don't retry for errors other than SoapFault
                throw new SoapException($e->getMessage(), $e->getCode(), $e);
            }
        }

        // All attempts failed
        throw new SoapException(
            "SOAP request failed after {$retryCount} attempts: " . $lastException->getMessage(),
            $lastException->getCode(),
            $lastException
        );
    }
}
