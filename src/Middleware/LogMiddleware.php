<?php

namespace FurkanMeclis\SuratKargo\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogMiddleware
{
    protected array $config;
    protected ?string $logChannel = null;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->logChannel = $this->config['log_enabled'] ?? true ? 'suratkargo' : null;
    }

    /**
     * Handle the middleware call
     *
     * @param mixed $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!$this->logChannel) {
            return $next($request);
        }

        $startTime = microtime(true);
        $requestXml = null;
        $responseXml = null;
        $error = null;

        $client = $request['client'] ?? null;
        
        try {
            $response = $next($request);

            // Response XML'i al (eğer SoapClient ise)
            if ($client && method_exists($client, '__getLastResponse')) {
                $responseXml = $client->__getLastResponse();
            }

            return $response;
        } catch (\Exception $e) {
            $error = $e->getMessage();

            // Request XML'i al (eğer SoapClient ise)
            if ($client && method_exists($client, '__getLastRequest')) {
                $requestXml = $client->__getLastRequest();
            }

            throw $e;
        } finally {
            $duration = round((microtime(true) - $startTime) * 1000, 2); // ms

            $this->log([
                'method' => $request['method'] ?? 'unknown',
                'duration_ms' => $duration,
                'request_xml' => $requestXml,
                'response_xml' => $responseXml,
                'error' => $error,
            ]);
        }
    }

    /**
     * Log to file
     *
     * @param array $data
     * @return void
     */
    protected function log(array $data): void
    {
        $logPath = storage_path('logs/suratkargo.log');
        $logDir = dirname($logPath);

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $logEntry = sprintf(
            "[%s] Method: %s | Duration: %sms | Error: %s\n",
            now()->toDateTimeString(),
            $data['method'],
            $data['duration_ms'],
            $data['error'] ?? 'none'
        );

        if ($data['request_xml']) {
            $logEntry .= "Request XML:\n" . $data['request_xml'] . "\n";
        }

        if ($data['response_xml']) {
            $logEntry .= "Response XML:\n" . $data['response_xml'] . "\n";
        }

        $logEntry .= str_repeat('-', 80) . "\n";

        @file_put_contents($logPath, $logEntry, FILE_APPEND);
    }
}
