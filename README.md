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
    redaced\LaravelBaazV2\BaazV2ServiceProvider::class,
];

'aliases' => [
    // ...
    'BaazV2' => redaced\LaravelBaazV2\Facades\BaazV2::class,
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

### Дансуудтай ажиллах

```php
// Дансны жагсаалт авах
$accounts = BaazV2::accounts()->list([
    'type' => 'ASSET',
    'is_parent' => true,
]);

// Дансны төрлөөр жагсаалт авах
$assetAccounts = BaazV2::accounts()->listByType('ASSET', true);

// Эцэг дансны дэд дансуудыг авах
$childAccounts = BaazV2::accounts()->listChildren(1);

// Шинэ данс үүсгэх
$newAccount = BaazV2::accounts()->create([
    'custom_code' => '1100',
    'name' => 'Шинэ данс',
    'is_parent' => false,
    'is_active' => true,
    'type' => 'ASSET'
]);

// Данс засах
$updatedAccount = BaazV2::accounts()->update(1, [
    'name' => 'Шинэчилсэн данс',
    'is_active' => false,
]);

// Дансны дэлгэрэнгүй мэдээлэл авах
$accountDetails = BaazV2::accounts()->getById(1);

// Данс устгах
$deletedAccount = BaazV2::accounts()->delete(1);
```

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

### Хаягуудтай ажиллах

```php
// Хаягийн жагсаалт авах
$addresses = BaazV2::addresses()->list([
    'region' => 'Улаанбаатар',
]);

// Шинэ хаяг үүсгэх
$newAddress = BaazV2::addresses()->create([
    'owner_id' => '550e8400-e29b-41d4-a716-446655440000',
    'owner_type' => 'customer',
    'address_type' => 'billing',
    'country' => 'Монгол',
    'region' => 'Улаанбаатар',
    'district' => 'Баянзүрх',
    'street' => '10-р хороо',
    'address_line' => '202 тоот',
    'is_default' => true,
]);

// Хаяг засах
$updatedAddress = BaazV2::addresses()->update('550e8400-e29b-41d4-a716-446655440002', [
    'region' => 'Дархан-Уул',
    'district' => 'Дархан сум',
]);

// Хаяг устгах
$deletedAddress = BaazV2::addresses()->delete('550e8400-e29b-41d4-a716-446655440002');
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

## Тестийг ажиллуулах

```bash
vendor/bin/phpunit
```

## Лиценз

MIT
