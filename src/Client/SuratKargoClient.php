<?php

namespace FurkanMeclis\SuratKargo\Client;

use SoapClient;
use SoapFault;
use FurkanMeclis\SuratKargo\Exceptions\SoapException;
use FurkanMeclis\SuratKargo\Middleware\RetryMiddleware;
use FurkanMeclis\SuratKargo\Middleware\LogMiddleware;
use FurkanMeclis\SuratKargo\Data\Services;

class SuratKargoClient
{
    protected Services $client;
    protected array $config;
    protected array $middleware = [];

    /**
     * SuratKargoClient constructor.
     *
     * @param array $config
     * @throws SoapException
     */
    public function __construct(array $config)
    {
        $this->config = $config;

        if (empty($config['wsdl'])) {
            throw new SoapException('SURATKARGO_WSDL configuration is required');
        }

        try {
            $soapOptions = array_merge([
                'trace' => true,
                'exceptions' => true,
                'cache_wsdl' => WSDL_CACHE_NONE,
                'connection_timeout' => $config['timeout'] ?? 30,
            ], $config['soap_options'] ?? []);

            // Use Generated Services class
            $this->client = new Services($soapOptions, $config['wsdl']);

            // Add SOAP Authentication header
            if (!empty($config['username']) && !empty($config['password'])) {
                $this->setAuthHeaders();
            }

            // Setup middleware
            $this->setupMiddleware();
        } catch (SoapFault $e) {
            throw new SoapException("SOAP Client could not be created: " . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Set SOAP Authentication headers
     *
     * @return void
     */
    protected function setAuthHeaders(): void
    {
        $authHeader = new \SoapHeader(
            'http://schemas.xmlsoap.org/soap/envelope/',
            'Authentication',
            [
                'Username' => $this->config['username'],
                'Password' => $this->config['password'],
            ]
        );

        $this->client->__setSoapHeaders($authHeader);
    }

    /**
     * Setup middleware
     *
     * @return void
     */
    protected function setupMiddleware(): void
    {
        // Retry → Log → SOAP order
        $this->middleware = [
            new RetryMiddleware($this->config),
            new LogMiddleware($this->config),
        ];
    }

    /**
     * Call SOAP method (with middleware chain)
     *
     * @param string $method
     * @param array $params
     * @return mixed
     * @throws SoapException
     */
    public function call(string $method, array $params = [])
    {
        $request = [
            'method' => $method,
            'params' => $params,
            'client' => $this->client,
        ];

        // Execute middleware chain
        $pipeline = $this->buildPipeline();
        return $pipeline($request);
    }

    /**
     * Build middleware pipeline
     *
     * @return \Closure
     */
    protected function buildPipeline(): \Closure
    {
        $pipeline = function ($request) {
            // Last middleware: SOAP call
            return $this->executeSoapCall($request);
        };

        // Add middleware in reverse order (last added runs first)
        foreach (array_reverse($this->middleware) as $middleware) {
            $pipeline = function ($request) use ($middleware, $pipeline) {
                return $middleware->handle($request, $pipeline);
            };
        }

        return $pipeline;
    }

    /**
     * Execute SOAP call
     *
     * @param array $request
     * @return mixed
     * @throws SoapException
     */
    protected function executeSoapCall(array $request)
    {
        try {
            $method = $request['method'];
            $params = $request['params'];

            // If there's only one parameter, send it as an array
            if (count($params) === 1) {
                $params = reset($params);
            }

            return $this->client->__soapCall($method, [$params]);
        } catch (SoapFault $e) {
            throw new SoapException("SOAP error: " . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Get SOAP client (for direct access)
     *
     * @return Services
     */
    public function getClient(): Services
    {
        return $this->client;
    }

    /**
     * Get last request XML
     *
     * @return string
     */
    public function getLastRequest(): string
    {
        return $this->client->__getLastRequest();
    }

    /**
     * Get last response XML
     *
     * @return string
     */
    public function getLastResponse(): string
    {
        return $this->client->__getLastResponse();
    }

    /**
     * Magic method: Call SOAP methods directly
     *
     * @param string $method
     * @param array $arguments
     * @return mixed
     * @throws SoapException
     */
    public function __call(string $method, array $arguments)
    {
        $params = $arguments[0] ?? [];
        return $this->call($method, $params);
    }
}
