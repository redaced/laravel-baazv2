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

        $data = [
            'cnd' => $formattedConditions,
            'list' => [
                'rpp' => $pageSize,
                'pg' => $pageNumber
            ],
        ];

        // Борлуулалтын жагсаалтын эндпойнт
        return $this->client->post('/m20/sale_list/', $data);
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

        return $this->client->post('/m20/sale_insert/', $data);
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

        $data = [
            'cnd' => $formattedConditions,
            'list' => [
                'rpp' => $pageSize,
                'pg' => $pageNumber
            ],
        ];

        return $this->client->post('/m20/purchase_list/', $data);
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

        return $this->client->post('/m20/purchase_insert/', $data);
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

    /**
     * Борлуулалтын гүйлгээний дэлгэрэнгүй мэдээлэл авах
     *
     * @param int $id
     * @return array
     */
    public function getSaleById(int $id): array
    {
        return $this->client->post('/m20/sale_get_by_id/', ['id' => $id]);
    }

    /**
     * Борлуулалтын гүйлгээ устгах
     *
     * @param int $id
     * @return array
     */
    public function deleteSale(int $id): array
    {
        return $this->client->post('/m20/sale_delete_by_id/', ['id' => $id]);
    }

    /**
     * Борлуулалтын гүйлгээ засах
     *
     * @param array $header
     * @param array $details
     * @return array
     */
    public function updateSale(array $header, array $details): array
    {
        // Boolean утгуудыг string болгон хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);
        
        $data = [
            'hdr' => $formattedHeader,
            'dtl' => $details,
        ];

        return $this->client->post('/m20/sale_edit/', $data);
    }

    /**
     * Буцаалт хийх
     *
     * @param int $id
     * @param array $details
     * @return array
     */
    public function returnSale(int $id, array $details): array
    {
        $data = [
            'id' => $id,
            'dtl' => $details,
        ];

        return $this->client->post('/m20/sale_return/', $data);
    }

    /**
     * Захиалга баталгаажуулах
     *
     * @param int $id
     * @return array
     */
    public function confirmOrder(int $id): array
    {
        return $this->client->post('/m20/sale_confirm/', ['id' => $id]);
    }

    /**
     * Захиалга цуцлах
     *
     * @param int $id
     * @return array
     */
    public function cancelOrder(int $id): array
    {
        return $this->client->post('/m20/sale_cancel/', ['id' => $id]);
    }

    /**
     * Цахим баримт илгээх
     *
     * @param int $id
     * @return array
     */
    public function sendEBarimt(int $id): array
    {
        return $this->client->post('/m20/sale_send_eb/', ['id' => $id]);
    }

    /**
     * Худалдан авалтын гүйлгээний дэлгэрэнгүй мэдээлэл авах
     *
     * @param int $id
     * @return array
     */
    public function getPurchaseById(int $id): array
    {
        return $this->client->post('/m20/purchase_get_by_id/', ['id' => $id]);
    }

    /**
     * Худалдан авалтын гүйлгээ устгах
     *
     * @param int $id
     * @return array
     */
    public function deletePurchase(int $id): array
    {
        return $this->client->post('/m20/purchase_delete_by_id/', ['id' => $id]);
    }

    /**
     * Худалдан авалтын гүйлгээ засах
     *
     * @param array $header
     * @param array $details
     * @return array
     */
    public function updatePurchase(array $header, array $details): array
    {
        // Boolean утгуудыг string болгон хөрвүүлэх
        $formattedHeader = $this->formatBooleanValues($header);
        
        $data = [
            'hdr' => $formattedHeader,
            'dtl' => $details,
        ];

        return $this->client->post('/m20/purchase_edit/', $data);
    }

    /**
     * Худалдан авалтын буцаалт хийх
     *
     * @param int $id
     * @param array $details
     * @return array
     */
    public function returnPurchase(int $id, array $details): array
    {
        $data = [
            'id' => $id,
            'dtl' => $details,
        ];

        return $this->client->post('/m20/purchase_return/', $data);
    }
} 