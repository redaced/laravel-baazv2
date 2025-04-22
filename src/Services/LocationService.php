<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class LocationService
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
     * Байршлуудын жагсаалт авах
     *
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @param array $orderBy
     * @return array
     */
    public function getList(array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['name']): array
    {
        // API шаардлагын дагуу бүтэц үүсгэх
        $formattedConditions = new \stdClass();
        
        foreach ($conditions as $key => $value) {
            // Boolean утгуудыг хоосон объект болгох
            if (is_bool($value)) {
                $formattedConditions->$key = $value ? new \stdClass() : null;
            } else {
                $formattedConditions->$key = $value;
            }
        }

        // Эрэмбэлэлтийн бүтэц үүсгэх
        $formattedOrderBy = [];
        foreach ($orderBy as $field) {
            $reverse = 0;
            if (strpos($field, '-') === 0) {
                $field = substr($field, 1);
                $reverse = 1;
            }
            $formattedOrderBy[] = [
                'field' => $field,
                'reverse' => $reverse
            ];
        }

        $data = [
            'cnd' => $formattedConditions,
            'list' => [
                'rpp' => $pageSize,
                'pg' => $pageNumber,
                'odr' => $formattedOrderBy
            ],
        ];

        return $this->client->post('/m20/inventory_location_list/', $data);
    }

    /**
     * Байршилын мэдээлэл авах
     *
     * @param string $uuid
     * @return array
     */
    public function getById(string $uuid): array
    {
        return $this->client->get("/m20/inventory_location/{$uuid}/");
    }

    /**
     * Шинэ байршил үүсгэх
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        return $this->client->post('/m20/inventory_location/', $data);
    }

    /**
     * Байршил засварлах
     *
     * @param string $uuid
     * @param array $data
     * @return array
     */
    public function update(string $uuid, array $data): array
    {
        return $this->client->put("/m20/inventory_location/{$uuid}/", $data);
    }

    /**
     * Байршил устгах
     *
     * @param string $uuid
     * @return array
     */
    public function delete(string $uuid): array
    {
        return $this->client->delete("/m20/inventory_location/{$uuid}/");
    }
    
    /**
     * Байршлын барааны үлдэгдэл авах
     *
     * @param string $uuid
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @param array $orderBy
     * @return array
     */
    public function getInventory(string $uuid, array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['name']): array
    {
        // API шаардлагын дагуу бүтэц үүсгэх
        $formattedConditions = new \stdClass();
        
        // Тогтмол нөхцөл нэмэх
        $formattedConditions->location_id = [
            'exact' => $uuid
        ];
        
        foreach ($conditions as $key => $value) {
            // Boolean утгуудыг хоосон объект болгох
            if (is_bool($value)) {
                $formattedConditions->$key = $value ? new \stdClass() : null;
            } else {
                $formattedConditions->$key = $value;
            }
        }

        // Эрэмбэлэлтийн бүтэц үүсгэх
        $formattedOrderBy = [];
        foreach ($orderBy as $field) {
            $reverse = 0;
            if (strpos($field, '-') === 0) {
                $field = substr($field, 1);
                $reverse = 1;
            }
            $formattedOrderBy[] = [
                'field' => $field,
                'reverse' => $reverse
            ];
        }

        $data = [
            'cnd' => $formattedConditions,
            'list' => [
                'rpp' => $pageSize,
                'pg' => $pageNumber,
                'odr' => $formattedOrderBy
            ],
        ];

        return $this->client->post('/m20/inventory_item_balances/', $data);
    }
} 