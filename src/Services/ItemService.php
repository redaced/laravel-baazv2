<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class ItemService
{
    /**
     * BaazV2 клиент
     *
     * @var \redaced\LaravelBaazV2\BaazV2Client
     */
    protected $client;

    /**
     * Үүсгэгч
     *
     * @param \redaced\LaravelBaazV2\BaazV2Client $client
     */
    public function __construct(BaazV2Client $client)
    {
        $this->client = $client;
    }

    /**
     * Барааны жагсаалт авах
     *
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @return array
     */
    public function getList(array $conditions = [], int $pageSize = 20, int $pageNumber = 1): array
    {
        // Хуудаслалтыг тохируулах
        $conditions['pg'] = $pageNumber;
        $conditions['rpp'] = $pageSize;

        $data = ['hdr' => $conditions];

        return $this->client->post('/m20/item_list/', $data);
    }

    /**
     * Барааны товч жагсаалт авах
     *
     * @param array $itemIds Барааны ID-уудын массив
     * @return array
     */
    public function getQuickList(array $itemIds = []): array
    {
        $data = [
            'hdr' => [
                'item_ids' => $itemIds
            ]
        ];

        return $this->client->post('/m20/item_quick_list/', $data);
    }

    /**
     * Бараа нэмэх
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        return $this->client->post('/m20/item_insert/', ['hdr' => $data]);
    }

    /**
     * Барааны мэдээлэл авах
     *
     * @param string $id
     * @param bool $withQty Үлдэгдэл тооны мэдээлэл авах эсэх
     * @return array
     */
    public function getById(string $id, bool $withQty = false): array
    {
        $data = [
            'hdr' => [
                'item_id' => $id,
                'with_qty' => $withQty
            ]
        ];

        return $this->client->post('/m20/item_get_by_id/', $data);
    }

    /**
     * Барааны мэдээлэл засах
     *
     * @param string $id Барааны ID
     * @param array $data
     * @return array
     */
    public function update(string $id, array $data): array
    {
        $data['item_id'] = $id;
        
        return $this->client->post('/m20/item_edit/', ['hdr' => $data]);
    }

    /**
     * Барааны үлдэгдэл авах
     *
     * @param string $itemId
     * @param string $locationId
     * @return array
     */
    public function getQuantity(string $itemId, string $locationId): array
    {
        $data = [
            'hdr' => [
                'item_id' => $itemId,
                'location_id' => $locationId
            ]
        ];

        return $this->client->post('/m20/item_quant_get_by_id/', $data);
    }

    /**
     * Барааны өртөг авах
     *
     * @param string $itemId
     * @param string $locationId
     * @param float $quantity
     * @return array
     */
    public function getCost(string $itemId, string $locationId, float $quantity): array
    {
        $data = [
            'hdr' => [
                'item_id' => $itemId,
                'location_id' => $locationId,
                'qty' => $quantity
            ]
        ];

        return $this->client->post('/m20/item_cost_get_by_id/', $data);
    }

    /**
     * Байршил, огноогоор барааны өртөг авах
     *
     * @param string $itemId
     * @param string $locationId
     * @param string $date Огноо (Y-m-d)
     * @return array
     */
    public function getCostByLocationDate(string $itemId, string $locationId, string $date): array
    {
        $data = [
            'hdr' => [
                'item_id' => $itemId,
                'location_id' => $locationId,
                'date' => $date
            ]
        ];

        return $this->client->post('/m20/item_cost_get_by_location_date/', $data);
    }

    /**
     * Барааны ангилалын жагсаалт авах
     *
     * @param array $conditions
     * @return array
     */
    public function getCategoryList(array $conditions = []): array
    {
        // Task code-г заавал оруулах
        $conditions['brc'] = $conditions['brc'] ?? 'task';

        return $this->client->post('/m20/item_category_list/', ['hdr' => $conditions]);
    }

    /**
     * Барааны ангилал нэмэх
     *
     * @param array $data
     * @return array
     */
    public function createCategory(array $data): array
    {
        // Task code-г заавал оруулах
        $data['brc'] = $data['brc'] ?? 'task';

        return $this->client->post('/m20/item_category_insert/', ['hdr' => $data]);
    }

    /**
     * Барааны ангилалын мэдээлэл авах
     *
     * @param string $id
     * @return array
     */
    public function getCategoryById(string $id): array
    {
        $data = [
            'hdr' => [
                'brc' => 'task',
                'category_id' => $id
            ]
        ];

        return $this->client->post('/m20/item_category_get_by_id/', $data);
    }

    /**
     * Барааны ангилалын мэдээлэл засах
     *
     * @param string $id
     * @param array $data
     * @return array
     */
    public function updateCategory(string $id, array $data): array
    {
        // Task code-г заавал оруулах
        $data['brc'] = $data['brc'] ?? 'task';
        $data['category_id'] = $id;

        return $this->client->post('/m20/item_category_edit/', ['hdr' => $data]);
    }

    /**
     * Барааны ангилал устгах
     *
     * @param string $id
     * @return array
     */
    public function deleteCategory(string $id): array
    {
        $data = [
            'hdr' => [
                'brc' => 'task',
                'category_id' => $id
            ]
        ];

        return $this->client->post('/m20/item_category_delete_by_id/', $data);
    }
} 