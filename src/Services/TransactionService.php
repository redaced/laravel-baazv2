<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class TransactionService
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
     * Борлуулалтын гүйлгээнүүдийн жагсаалт авах
     *
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @param array $orderBy
     * @return array
     */
    public function getSales(array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['id']): array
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

        return $this->client->post('/b10/sale_list/', $data);
    }

    /**
     * Борлуулалтын гүйлгээ үүсгэх
     *
     * @param array $header
     * @param array $details
     * @return array
     */
    public function createSale(array $header, array $details): array
    {
        // Boolean утгуудыг string болгон хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);
        
        $data = [
            'hdr' => $formattedHeader,
            'dtl' => $details,
        ];

        return $this->client->post('/b10/sale/', $data);
    }

    /**
     * Худалдан авалтын гүйлгээнүүдийн жагсаалт авах
     *
     * @param array $conditions
     * @param int $pageSize
     * @param int $pageNumber
     * @param array $orderBy
     * @return array
     */
    public function getPurchases(array $conditions = [], int $pageSize = 20, int $pageNumber = 1, array $orderBy = ['id']): array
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

        return $this->client->post('/b10/purchase_list/', $data);
    }

    /**
     * Худалдан авалтын гүйлгээ үүсгэх
     *
     * @param array $header
     * @param array $details
     * @return array
     */
    public function createPurchase(array $header, array $details): array
    {
        // Boolean утгуудыг string болгон хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);
        
        $data = [
            'hdr' => $formattedHeader,
            'dtl' => $details,
        ];

        return $this->client->post('/b10/purchase/', $data);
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