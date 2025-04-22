<?php

namespace redaced\LaravelBaazV2\Tests;

use redaced\LaravelBaazV2\BaazV2;
use redaced\LaravelBaazV2\BaazV2Client;
use redaced\LaravelBaazV2\Services\TransactionService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Middleware;
use Mockery;

class TransactionServiceTest extends TestCase
{
    protected $client;
    protected $transactionService;
    protected $history = [];

    public function setUp(): void
    {
        parent::setUp();

        $this->history = [];
        $historyMiddleware = Middleware::history($this->history);

        $mock = new MockHandler([
            // Борлуулалтын жагсаалт авах
            new Response(200, [], json_encode([
                'data' => [
                    [
                        'uuid' => '550e8400-e29b-41d4-a716-446655440000',
                        'name' => 'SALE-0001',
                        'date' => '2024-03-20',
                        'customer' => [
                            'key' => '550e8400-e29b-41d4-a716-446655440001',
                            'value' => 'Харилцагч 1'
                        ],
                        'location' => [
                            'key' => '550e8400-e29b-41d4-a716-446655440002',
                            'value' => 'Төв агуулах'
                        ],
                        'total_amount' => 35000,
                        'status' => [
                            'key' => 'draft',
                            'value' => 'Ноорог'
                        ]
                    ]
                ],
                'recordsTotal' => 1,
                'recordsFiltered' => 1
            ])),
            // Борлуулалт үүсгэх
            new Response(200, [], json_encode([
                'status_code' => 'ok',
                'code' => '000',
                'msg' => [
                    'body' => 'Борлуулалт амжилттай бүртгэгдлээ'
                ],
                'data' => [
                    'uuid' => '550e8400-e29b-41d4-a716-446655440003',
                    'name' => 'SALE-0002',
                    'date' => '2024-03-20',
                    'customer' => [
                        'key' => '550e8400-e29b-41d4-a716-446655440001',
                        'value' => 'Харилцагч 1'
                    ],
                    'location' => [
                        'key' => '550e8400-e29b-41d4-a716-446655440002',
                        'value' => 'Төв агуулах'
                    ],
                    'total_amount' => 35000,
                    'status' => [
                        'key' => 'draft',
                        'value' => 'Ноорог'
                    ]
                ]
            ])),
            // Худалдан авалтын жагсаалт авах
            new Response(200, [], json_encode([
                'data' => [
                    [
                        'uuid' => '550e8400-e29b-41d4-a716-446655440004',
                        'name' => 'PURCHASE-0001',
                        'date' => '2024-03-20',
                        'customer' => [
                            'key' => '550e8400-e29b-41d4-a716-446655440005',
                            'value' => 'Нийлүүлэгч 1'
                        ],
                        'location' => [
                            'key' => '550e8400-e29b-41d4-a716-446655440002',
                            'value' => 'Төв агуулах'
                        ],
                        'total_amount' => 40000,
                        'status' => [
                            'key' => 'draft',
                            'value' => 'Ноорог'
                        ]
                    ]
                ],
                'recordsTotal' => 1,
                'recordsFiltered' => 1
            ])),
            // Худалдан авалт үүсгэх
            new Response(200, [], json_encode([
                'status_code' => 'ok',
                'code' => '000',
                'msg' => [
                    'body' => 'Худалдан авалт амжилттай бүртгэгдлээ'
                ],
                'data' => [
                    'uuid' => '550e8400-e29b-41d4-a716-446655440006',
                    'name' => 'PURCHASE-0002',
                    'date' => '2024-03-20',
                    'customer' => [
                        'key' => '550e8400-e29b-41d4-a716-446655440005',
                        'value' => 'Нийлүүлэгч 1'
                    ],
                    'location' => [
                        'key' => '550e8400-e29b-41d4-a716-446655440002',
                        'value' => 'Төв агуулах'
                    ],
                    'total_amount' => 40000,
                    'status' => [
                        'key' => 'draft',
                        'value' => 'Ноорог'
                    ]
                ]
            ]))
        ]);

        $handler = HandlerStack::create($mock);
        $handler->push($historyMiddleware);

        $httpClient = new Client(['handler' => $handler]);
        $this->client = new BaazV2Client($httpClient, 'test-api-key', 'https://api.example.com');
        $this->transactionService = new TransactionService($this->client);
    }

    public function testGetSales()
    {
        $result = $this->transactionService->getSales(['date_from' => '2024-03-01', 'date_to' => '2024-03-31']);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m20/sale_list/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertArrayHasKey('cnd', $requestBody);
        $this->assertArrayHasKey('date_from', (array)$requestBody['cnd']);
        $this->assertEquals('2024-03-01', $requestBody['cnd']->date_from);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertCount(1, $result['data']);
        $this->assertEquals('SALE-0001', $result['data'][0]['name']);
    }

    public function testCreateSale()
    {
        $header = [
            'brc' => 'BRC001',
            'reference' => 'REF001',
            'check_qty' => true,
            'is_draft' => false,
            'is_order' => false,
            'name' => 'SALE-0002',
            'date' => '2024-03-20',
            'payment_date' => '2024-03-20',
            'customer_id' => '550e8400-e29b-41d4-a716-446655440001',
            'customer_name' => 'Харилцагч 1',
            'customer_code' => 'CUST001',
            'contract_number' => 'CNT001',
            'origin' => 'POS',
            'description' => 'Борлуулалтын тайлбар',
            'status' => 'draft',
            'location_id' => '550e8400-e29b-41d4-a716-446655440002',
            'location_name' => 'Төв агуулах',
            'lines' => [
                [
                    'item_id' => '550e8400-e29b-41d4-a716-446655440007',
                    'uom_id' => '550e8400-e29b-41d4-a716-446655440008',
                    'qty' => 2,
                    'price_unit' => 10000,
                    'amount' => 20000,
                    'description' => 'Бараа 1'
                ],
                [
                    'item_id' => '550e8400-e29b-41d4-a716-446655440009',
                    'uom_id' => '550e8400-e29b-41d4-a716-446655440008',
                    'qty' => 1,
                    'price_unit' => 15000,
                    'amount' => 15000,
                    'description' => 'Бараа 2'
                ]
            ]
        ];

        $details = [];  // Хоосон массив, параметрийн бүтцийг хадгалахын тулд

        $result = $this->transactionService->createSale($header, $details);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m20/sale_insert/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertArrayHasKey('hdr', $requestBody);
        $this->assertEquals('SALE-0002', $requestBody['hdr']['name']);
        $this->assertEquals('550e8400-e29b-41d4-a716-446655440001', $requestBody['hdr']['customer_id']);
        $this->assertEquals(2, count($requestBody['hdr']['lines']));
        
        $this->assertIsArray($result);
        $this->assertEquals('ok', $result['status_code']);
        $this->assertEquals('Борлуулалт амжилттай бүртгэгдлээ', $result['msg']['body']);
        $this->assertEquals('550e8400-e29b-41d4-a716-446655440003', $result['data']['uuid']);
    }

    public function testGetPurchases()
    {
        $result = $this->transactionService->getPurchases(['date_from' => '2024-03-01', 'date_to' => '2024-03-31']);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m20/purchase_list/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertArrayHasKey('cnd', $requestBody);
        $this->assertArrayHasKey('date_from', (array)$requestBody['cnd']);
        $this->assertEquals('2024-03-01', $requestBody['cnd']->date_from);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result);
        $this->assertCount(1, $result['data']);
        $this->assertEquals('PURCHASE-0001', $result['data'][0]['name']);
    }

    public function testCreatePurchase()
    {
        $header = [
            'brc' => 'BRC001',
            'reference' => 'REF001',
            'check_qty' => true,
            'is_draft' => false,
            'name' => 'PURCHASE-0002',
            'date' => '2024-03-20',
            'payment_date' => '2024-03-20',
            'customer_id' => '550e8400-e29b-41d4-a716-446655440005',
            'customer_name' => 'Нийлүүлэгч 1',
            'customer_code' => 'SUPP001',
            'contract_number' => 'CNT001',
            'description' => 'Худалдан авалтын тайлбар',
            'status' => 'draft',
            'location_id' => '550e8400-e29b-41d4-a716-446655440002',
            'location_name' => 'Төв агуулах',
            'lines' => [
                [
                    'item_id' => '550e8400-e29b-41d4-a716-446655440007',
                    'uom_id' => '550e8400-e29b-41d4-a716-446655440008',
                    'qty' => 5,
                    'price_unit' => 8000,
                    'amount' => 40000,
                    'description' => 'Бараа 1'
                ]
            ]
        ];

        $details = [];  // Хоосон массив, параметрийн бүтцийг хадгалахын тулд

        $result = $this->transactionService->createPurchase($header, $details);

        $this->assertCount(1, $this->history);
        $request = $this->history[0]['request'];
        
        $this->assertEquals('POST', $request->getMethod());
        $this->assertEquals('/m20/purchase_insert/', $request->getUri()->getPath());
        
        $requestBody = json_decode($this->history[0]['request']->getBody(), true);
        $this->assertArrayHasKey('hdr', $requestBody);
        $this->assertEquals('PURCHASE-0002', $requestBody['hdr']['name']);
        $this->assertEquals('550e8400-e29b-41d4-a716-446655440005', $requestBody['hdr']['customer_id']);
        $this->assertEquals(1, count($requestBody['hdr']['lines']));
        
        $this->assertIsArray($result);
        $this->assertEquals('ok', $result['status_code']);
        $this->assertEquals('Худалдан авалт амжилттай бүртгэгдлээ', $result['msg']['body']);
        $this->assertEquals('550e8400-e29b-41d4-a716-446655440006', $result['data']['uuid']);
    }
} 