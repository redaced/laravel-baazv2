# Laravel BaazV2 Package

BaazV2 API-тай холбогдох Laravel пакет. Энэ пакетийн тусламжтай Laravel аппликейшнаас BaazV2 системтэй хялбархан холбогдох боломжтой.

## Суулгах

Composer ашиглан суулгах:

```bash
composer require yourusername/laravel-baazv2
```

## Тохиргоо

Laravel 5.5+ хувилбарт энэ пакет автоматаар бүртгэгдэнэ. Хэрэв та 5.5-с доош хувилбар ашиглаж байгаа бол дараах service provider-г `config/app.php` файлд нэмнэ:

```php
'providers' => [
    // ...
    YourUsername\LaravelBaazV2\BaazV2ServiceProvider::class,
];

'aliases' => [
    // ...
    'BaazV2' => YourUsername\LaravelBaazV2\Facades\BaazV2::class,
];
```

Тохиргооны файлыг хуулах:

```bash
php artisan vendor:publish --provider="YourUsername\LaravelBaazV2\BaazV2ServiceProvider" --tag="config"
```

`.env` файлдаа BaazV2 API түлхүүрээ тохируулна:

```
BAAZV2_API_KEY=таны-api-түлхүүр
BAAZV2_BASE_URL=https://apistg.baaz.mn
```

## Ашиглах

### Харилцагчтай ажиллах

```php
// Харилцагчийн жагсаалт авах
$customers = BaazV2::customers()->list([
    'name_code' => 'Тест',
    'is_active' => true,
]);

// Харилцагч нэмэх
$newCustomer = BaazV2::customers()->create([
    'customer_category' => '550e8400-e29b-41d4-a716-446655440001',
    'name' => 'Шинэ ХХК',
    'code' => 'NEW123',
    'register_no' => '1234567',
    'is_taxable' => true,
    'is_person' => false,
    'is_active' => true,
    'is_supplier' => true,
    'is_customer' => true,
]);

// Харилцагч засах
$updatedCustomer = BaazV2::customers()->update('550e8400-e29b-41d4-a716-446655440000', [
    'name' => 'Шинэчилсэн нэр ХХК',
    'is_active' => false,
]);

// Харилцагч устгах
$deletedCustomer = BaazV2::customers()->delete('550e8400-e29b-41d4-a716-446655440000');
```

### Гүйлгээтэй ажиллах

```php
// Борлуулалтын жагсаалт авах
$sales = BaazV2::transactions()->getSales([
    'invoice_date_from' => '2024-01-01',
    'invoice_date_to' => '2024-12-31',
]);

// Борлуулалт үүсгэх
$sale = BaazV2::transactions()->createSale(
    [
        'customer_uuid' => '550e8400-e29b-41d4-a716-446655440000',
        'invoice_date' => '2024-05-10',
        'invoice_no' => 'INV-001',
        'description' => 'Борлуулалт',
    ],
    [
        [
            'item_uuid' => '550e8400-e29b-41d4-a716-446655440001',
            'quantity' => 2,
            'price' => 10000,
            'amount' => 20000,
            'description' => 'Бараа 1',
        ],
        [
            'item_uuid' => '550e8400-e29b-41d4-a716-446655440002',
            'quantity' => 1,
            'price' => 15000,
            'amount' => 15000,
            'description' => 'Бараа 2',
        ],
    ]
);

// Худалдан авалтын жагсаалт авах
$purchases = BaazV2::transactions()->getPurchases([
    'invoice_date_from' => '2024-01-01',
    'invoice_date_to' => '2024-12-31',
]);

// Худалдан авалт үүсгэх
$purchase = BaazV2::transactions()->createPurchase(
    [
        'customer_uuid' => '550e8400-e29b-41d4-a716-446655440000',
        'invoice_date' => '2024-05-10',
        'invoice_no' => 'INV-001',
        'description' => 'Худалдан авалт',
    ],
    [
        [
            'item_uuid' => '550e8400-e29b-41d4-a716-446655440001',
            'quantity' => 5,
            'price' => 8000,
            'amount' => 40000,
            'description' => 'Бараа 1',
        ],
    ]
);
```

### Шууд API хүсэлт

Хэрэв танд дээрх интерфейсүүдэд байхгүй API хүсэлт шаардлагатай бол, шууд BaazV2 клиентийг ашиглах боломжтой:

```php
// GET хүсэлт
$response = BaazV2::get('/b10/some_endpoint', [
    'param1' => 'value1',
    'param2' => 'value2',
]);

// POST хүсэлт
$response = BaazV2::post('/b10/some_endpoint', [
    'data1' => 'value1',
    'data2' => 'value2',
]);

// DELETE хүсэлт
$response = BaazV2::delete('/b10/some_endpoint/uuid');
```

## Лиценз

MIT
