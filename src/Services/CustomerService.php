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
        // API баримтжуулалт дээрх бүтцийн дагуу шүүлтүүр үүсгэх
        $formattedConditions = [];
        
        foreach ($conditions as $key => $value) {
            // Boolean утгуудыг bool төрлөөр өгнө
            $formattedConditions[$key] = $value;
        }

        $data = [
            'cnd' => $formattedConditions,
            'list' => [
                'page_size' => $pageSize,
                'page_number' => $pageNumber,
                'order_by' => $orderBy
            ],
        ];

        return $this->client->post('/b10/customer_list/', $data);
    }

    /**
     * Харилцагч нэмэх
     *
     * @param array $header
     * @param array $details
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
     * @param array $details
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