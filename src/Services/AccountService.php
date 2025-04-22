<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class AccountService
{
    /**
     * @var BaazV2Client
     */
    protected $client;

    /**
     * AccountService constructor.
     *
     * @param BaazV2Client $client
     */
    public function __construct(BaazV2Client $client)
    {
        $this->client = $client;
    }

    /**
     * Дансны жагсаалт авах
     *
     * @param array $filters Шүүлтүүр (account_id, name, type, is_parent, is_core, is_active, is_owner_customer)
     * @param int $page Хуудасны дугаар
     * @param int $limit Хуудсанд харуулах тоо
     * @param string $orderBy Эрэмбэлэх талбар
     * @param string $orderDir Эрэмбэлэх чиглэл (ASC, DESC)
     * @return array
     */
    public function list(array $filters = [], int $page = 1, int $limit = 25, string $orderBy = 'account_id', string $orderDir = 'ASC'): array
    {
        $conditions = $filters;
        $conditions['page'] = $page;
        $conditions['limit'] = $limit;
        $conditions['order_by'] = $orderBy;
        $conditions['order_dir'] = $orderDir;

        return $this->client->post('/m10/account_list/', $conditions);
    }

    /**
     * Шинэ данс үүсгэх
     *
     * @param array $data Дансны мэдээлэл
     * @return array
     */
    public function create(array $data): array
    {
        return $this->client->post('/m10/account_insert/', $data);
    }

    /**
     * Дансны мэдээлэл засах
     *
     * @param int $accountId Дансны ID
     * @param array $data Шинэчлэх мэдээлэл
     * @return array
     */
    public function update(int $accountId, array $data): array
    {
        $data['account_id'] = $accountId;
        return $this->client->post('/m10/account_edit/', $data);
    }

    /**
     * Данс устгах
     *
     * @param int $accountId Дансны ID
     * @return array
     */
    public function delete(int $accountId): array
    {
        return $this->client->post('/m10/account_delete/', [
            'account_id' => $accountId
        ]);
    }

    /**
     * Дансны дэлгэрэнгүй мэдээлэл авах
     *
     * @param int $accountId Дансны ID
     * @return array
     */
    public function getById(int $accountId): array
    {
        return $this->client->post('/m10/account_get/', [
            'account_id' => $accountId
        ]);
    }

    /**
     * Төрлөөр нь шүүж дансны жагсаалт авах
     *
     * @param string $type Дансны төрөл
     * @param bool $isParent Үндсэн данс эсэх
     * @param int $page Хуудасны дугаар
     * @param int $limit Хуудсанд харуулах тоо
     * @return array
     */
    public function listByType(string $type, bool $isParent = false, int $page = 1, int $limit = 25): array
    {
        return $this->list([
            'type' => $type,
            'is_parent' => $isParent ? 1 : 0
        ], $page, $limit);
    }

    /**
     * Толгой дансны дэд дансууд авах
     *
     * @param int $parentId Толгой дансны ID
     * @param int $page Хуудасны дугаар
     * @param int $limit Хуудсанд харуулах тоо
     * @return array
     */
    public function listChildren(int $parentId, int $page = 1, int $limit = 25): array
    {
        return $this->list([
            'parent_account_id' => $parentId
        ], $page, $limit);
    }
} 