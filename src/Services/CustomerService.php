<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class CustomerService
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
     * Харилцагчийн жагсаалт авах
     *
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @param array $orderBy
     * @return array
     */
    public function list(array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['name']): array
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

        return $this->client->post('/b10/customer_list/', $data);
    }

    /**
     * Харилцагчийн мэдээллийг ID-гаар авах
     *
     * @param string $uuid
     * @return array
     */
    public function getById(string $uuid): array
    {
        return $this->client->get("/b10/customer/{$uuid}/");
    }

    /**
     * Харилцагч нэмэх
     *
     * @param array $header
     * @param array $details Банкны дансны мэдээлэл
     * @return array
     */
    public function create(array $header, array $details = []): array
    {
        // Boolean утгуудыг хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);

        $data = [
            'hdr' => $formattedHeader,
        ];

        if (!empty($details)) {
            $data['dtl'] = $details;
        }

        return $this->client->post('/b10/customer/', $data);
    }

    /**
     * Харилцагч засах
     *
     * @param string $uuid
     * @param array $header
     * @param array $details Банкны дансны мэдээлэл
     * @return array
     */
    public function update(string $uuid, array $header, array $details = []): array
    {
        // Boolean утгуудыг хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);

        $data = [
            'hdr' => $formattedHeader,
        ];

        if (!empty($details)) {
            $data['dtl'] = $details;
        }

        return $this->client->post("/b10/customer/{$uuid}/", $data);
    }

    /**
     * Харилцагч устгах
     *
     * @param string $uuid
     * @return array
     */
    public function delete(string $uuid): array
    {
        return $this->client->delete("/b10/customer/{$uuid}/");
    }

    /**
     * Харилцагчийн ангилалын жагсаалт авах
     *
     * @param array $conditions Шүүлтүүр
     * @param int $pageSize Хуудсанд харагдах бичлэгийн тоо
     * @param int $pageNumber Хуудасны дугаар
     * @param array $orderBy Эрэмбэлэлт
     * @return array
     */
    public function getCategoryList(array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['name']): array
    {
        // Шүүлтүүрийн объект үүсгэх
        $formattedConditions = new \stdClass();
        
        foreach ($conditions as $key => $value) {
            if (is_array($value)) {
                // Боломжит операторууд: icontains, exact, gt, lt, gte, lte
                $formattedConditions->$key = $value;
            } elseif (is_bool($value)) {
                $formattedConditions->$key = ['exact' => $value];
            } else {
                $formattedConditions->$key = ['icontains' => $value];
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

        return $this->client->post('/b10/customer_category_list/', $data);
    }

    /**
     * Шинэ харилцагчийн ангилал үүсгэх
     *
     * @param string $name Ангилалын нэр
     * @param string $description Тайлбар
     * @return array
     */
    public function createCategory(string $name, string $description = ''): array
    {
        $data = [
            'hdr' => [
                'name' => $name,
                'description' => $description
            ]
        ];

        return $this->client->post('/b10/customer_category/', $data);
    }

    /**
     * Харилцагчийн ангилал засах
     *
     * @param string $uuid Ангилалын ID
     * @param string $name Шинэ нэр
     * @param string $description Шинэ тайлбар
     * @return array
     */
    public function updateCategory(string $uuid, string $name, string $description = ''): array
    {
        $data = [
            'hdr' => [
                'name' => $name,
                'description' => $description
            ]
        ];

        return $this->client->post("/b10/customer_category/{$uuid}/", $data);
    }

    /**
     * Харилцагчийн ангилал устгах
     *
     * @param string $uuid Ангилалын ID
     * @return array
     */
    public function deleteCategory(string $uuid): array
    {
        return $this->client->delete("/b10/customer_category/{$uuid}/");
    }

    /**
     * Ангилал устгахын өмнөх мэдээлэл авах
     *
     * @param string $uuid Ангилалын ID
     * @return array
     */
    public function getCategoryDeleteInfo(string $uuid): array
    {
        return $this->client->get("/b10/customer_category_delete_info/{$uuid}/");
    }

    /**
     * Boolean утгуудыг string болгон хөрвүүлэх
     *
     * @param array $data
     * @return array
     */
    private function formatBooleanValues(array $data): array
    {
        $formatted = [];
        foreach ($data as $key => $value) {
            if (is_bool($value)) {
                $formatted[$key] = $value ? '1' : '0';
            } else {
                $formatted[$key] = $value;
            }
        }
        return $formatted;
    }
} 