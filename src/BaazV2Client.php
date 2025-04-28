<?php

namespace redaced\LaravelBaazV2;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use redaced\LaravelBaazV2\Services\CustomerService;
use redaced\LaravelBaazV2\Services\ItemService;
use redaced\LaravelBaazV2\Services\LocationService;
use redaced\LaravelBaazV2\Services\TransactionService;
use redaced\LaravelBaazV2\Services\AddressService;

class BaazV2Client
{
    /**
     * API түлхүүр
     *
     * @var string
     */
    protected $apiKey;

    /**
     * API үндсэн URL
     *
     * @var string
     */
    protected $baseUrl;

    /**
     * HTTP клиент
     *
     * @var \GuzzleHttp\Client
     */
    protected $httpClient;

    /**
     * Харилцагчийн үйлчилгээ
     *
     * @var \redaced\LaravelBaazV2\Services\CustomerService
     */
    protected $customerService;

    /**
     * Байршлын үйлчилгээ
     *
     * @var \redaced\LaravelBaazV2\Services\LocationService
     */
    protected $locationService;

    /**
     * Бараа материалын үйлчилгээ
     *
     * @var \redaced\LaravelBaazV2\Services\ItemService
     */
    protected $itemService;

    /**
     * Хаягийн үйлчилгээ
     *
     * @var \redaced\LaravelBaazV2\Services\AddressService
     */
    protected $addressService;

    /**
     * Гүйлгээний үйлчилгээ
     *
     * @var \redaced\LaravelBaazV2\Services\TransactionService
     */
    protected $transactionService;

    /**
     * BaazV2Client үүсгэх
     *
     * @param string $apiKey
     * @param string $baseUrl
     * @param array $options
     */
    public function __construct(string $apiKey, string $baseUrl, array $options = [])
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl;
        
        $this->httpClient = new Client(array_merge([
            'base_uri' => $this->baseUrl,
            'timeout' => Config::get('baazv2.timeout', 30),
            'verify' => false,
            'debug' => false,
            'headers' => [
                'Baaz-Api-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ], $options));
    }

    /**
     * Харилцагчийн үйлчилгээ авах
     *
     * @return \redaced\LaravelBaazV2\Services\CustomerService
     */
    public function customers(): CustomerService
    {
        if (!isset($this->customerService)) {
            $this->customerService = new CustomerService($this);
        }

        return $this->customerService;
    }

    /**
     * Байршлын үйлчилгээ авах
     *
     * @return \redaced\LaravelBaazV2\Services\LocationService
     */
    public function locations(): LocationService
    {
        if (!isset($this->locationService)) {
            $this->locationService = new LocationService($this);
        }

        return $this->locationService;
    }

    /**
     * Бараа материалын үйлчилгээ авах
     *
     * @return \redaced\LaravelBaazV2\Services\ItemService
     */
    public function items(): ItemService
    {
        if (!isset($this->itemService)) {
            $this->itemService = new ItemService($this);
        }

        return $this->itemService;
    }

    /**
     * Хаягийн үйлчилгээ авах
     *
     * @return \redaced\LaravelBaazV2\Services\AddressService
     */
    public function addresses(): AddressService
    {
        if (!isset($this->addressService)) {
            $this->addressService = new AddressService($this);
        }

        return $this->addressService;
    }

    /**
     * Гүйлгээний үйлчилгээ авах
     *
     * @return \redaced\LaravelBaazV2\Services\TransactionService
     */
    public function transactions(): TransactionService
    {
        if (!isset($this->transactionService)) {
            $this->transactionService = new TransactionService($this);
        }

        return $this->transactionService;
    }

    /**
     * GET хүсэлт илгээх
     *
     * @param string $endpoint
     * @param array $params
     * @return array
     * @throws \Exception
     */
    public function get(string $endpoint, array $params = []): array
    {
        return $this->request('GET', $endpoint, ['query' => $params]);
    }

    /**
     * POST хүсэлт илгээх
     *
     * @param string $endpoint
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    /**
     * DELETE хүсэлт илгээх
     *
     * @param string $endpoint
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function delete(string $endpoint, array $data = []): array
    {
        return $this->request('DELETE', $endpoint, ['json' => $data]);
    }

    /**
     * PUT хүсэлт илгээх
     *
     * @param string $endpoint
     * @param array $data
     * @return array
     * @throws \Exception
     */
    public function put(string $endpoint, array $data = []): array
    {
        return $this->request('PUT', $endpoint, ['json' => $data]);
    }

    /**
     * Хүсэлт илгээх
     *
     * @param string $method
     * @param string $endpoint
     * @param array $options
     * @return array
     * @throws \Exception
     */
    protected function request(string $method, string $endpoint, array $options = []): array
    {
        if (Config::get('baazv2.debug', false)) {
            Log::debug('BaazV2 API Request', [
                'method' => $method,
                'endpoint' => $endpoint,
                'options' => $options,
            ]);
        }

        try {
            $response = $this->httpClient->request($method, $endpoint, $options);
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);

            if (Config::get('baazv2.debug', false)) {
                Log::debug('BaazV2 API Response', [
                    'statusCode' => $response->getStatusCode(),
                    'data' => $data,
                ]);
            }

            return $data;
        } catch (GuzzleException $e) {
            Log::error('BaazV2 API Error', [
                'message' => $e->getMessage(),
                'method' => $method,
                'endpoint' => $endpoint,
                'options' => $options,
            ]);

            if ($e->hasResponse()) {
                $response = $e->getResponse();
                $body = $response->getBody()->getContents();
                $error = json_decode($body, true);

                if (isset($error['error'])) {
                    throw new \Exception($error['error']['message'] ?? 'BaazV2 API Error', $response->getStatusCode());
                }
            }

            throw new \Exception('BaazV2 API Error: ' . $e->getMessage(), 500);
        }
    }
} 