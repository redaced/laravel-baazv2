<?php

namespace redaced\LaravelBaazV2\Tests;

use redaced\LaravelBaazV2\BaazV2;
use redaced\LaravelBaazV2\BaazV2Client;
use redaced\LaravelBaazV2\Services\AccountService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Middleware;
use Mockery;

class AccountServiceTest extends TestCase
{
    protected $client;
    protected $accountService;
    protected $history = [];

    public function setUp(): void
    {
        parent::setUp();

        $this->history = [];
        $historyMiddleware = Middleware::history($this->history);

        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'data' => [
                    [
                        'account_id' => 1,
                        'custom_code' => '1000',
                        'name' => 'Эргэлтийн хөрөнгө',
                        'is_parent' => true,
                        'is_active' => true,
                        'type' => 'ASSET'
                    ]
                ],
                'recordsTotal' => 1,
                'recordsFiltered' => 1
            ])),
            new Response(200, [], json_encode([
                'account_id' => 2,
                'custom_code' => '2000',
                'name' => 'Шинэ данс',
                'is_parent' => false,
                'is_active' => true,
                'type' => 'ASSET'
            ])),
            new Response(200, [], json_encode([
                'account_id' => 1,
                'custom_code' => '1000',
                'name' => 'Шинэчилсэн данс',
                'is_parent' => true,
                'is_active' => true,
                'type' => 'ASSET'
            ])),
            new Response(200, [], json_encode([
                'success' => true,
                'message' => 'Данс устгагдлаа'
            ])),
            new Response(200, [], json_encode([
                'account_id' => 1,
                'custom_code' => '1000',
                'name' => 'Эргэлтийн хөрөнгө',
                'is_parent' => true,
                'is_active' => true,
                'type' => 'ASSET'
            ]))
        ]);

        $handler = HandlerStack::create($mock);
        $handler->push($historyMiddleware);

        $httpClient = new Client(['handler' => $handler]);
        $this->client = new BaazV2Client($httpClient, 'test-api-key', 'https://api.example.com');
        $this->accountService = new AccountService($this->client);
    }

    public function testList()
    {
        $result = $this->accountService->list(['type' => 'ASSET'], 1, 10, 'name', 'ASC');

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m10/account_list/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertEquals('ASSET', $requestBody['type']);
        $this->assertEquals(1, $requestBody['page']);
        $this->assertEquals(10, $requestBody['limit']);
        $this->assertEquals('name', $requestBody['order_by']);
        $this->assertEquals('ASC', $requestBody['order_dir']);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertCount(1, $result['data']);
        $this->assertEquals('Эргэлтийн хөрөнгө', $result['data'][0]['name']);
    }

    public function testCreate()
    {
        $data = [
            'custom_code' => '2000',
            'name' => 'Шинэ данс',
            'is_parent' => false,
            'is_active' => true,
            'type' => 'ASSET'
        ];

        $result = $this->accountService->create($data);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m10/account_insert/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertEquals($data, $requestBody);
        
        $this->assertIsArray($result);
        $this->assertEquals(2, $result['account_id']);
        $this->assertEquals('Шинэ данс', $result['name']);
    }

    public function testUpdate()
    {
        $data = [
            'name' => 'Шинэчилсэн данс'
        ];

        $result = $this->accountService->update(1, $data);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m10/account_edit/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertEquals(1, $requestBody['account_id']);
        $this->assertEquals('Шинэчилсэн данс', $requestBody['name']);
        
        $this->assertIsArray($result);
        $this->assertEquals(1, $result['account_id']);
        $this->assertEquals('Шинэчилсэн данс', $result['name']);
    }

    public function testDelete()
    {
        $result = $this->accountService->delete(1);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m10/account_delete/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertEquals(1, $requestBody['account_id']);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['success']);
    }

    public function testGetById()
    {
        $result = $this->accountService->getById(1);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m10/account_get/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertEquals(1, $requestBody['account_id']);
        
        $this->assertIsArray($result);
        $this->assertEquals(1, $result['account_id']);
        $this->assertEquals('Эргэлтийн хөрөнгө', $result['name']);
    }
} 