<?php

namespace redaced\LaravelBaazV2\Services;

use redaced\LaravelBaazV2\BaazV2Client;

class AddressService
{
    /**
     * @var BaazV2Client
     */
    protected $client;

    /**
     * AddressService constructor.
     *
     * @param BaazV2Client $client
     */
    public function __construct(BaazV2Client $client)
    {
        $this->client = $client;
    }

    /**
     * Хотуудын жагсаалт авах
     *
     * @param array $conditions
     * @return array
     */
    public function getCities(array $conditions = [])
    {
        $conditions = $this->formatConditions($conditions);
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/city_list/', [
            'form_params' => $conditions,
            'headers' => $headers
        ]);
    }

    /**
     * Хот нэмэх
     *
     * @param array $data
     * @return array
     */
    public function createCity(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/city_insert/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Хот засах
     *
     * @param array $data
     * @return array
     */
    public function updateCity(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/city_edit/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Хот устгах
     *
     * @param array $data
     * @return array
     */
    public function deleteCity(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/city_delete/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Дүүргүүдийн жагсаалт авах
     *
     * @param array $conditions
     * @return array
     */
    public function getDistricts(array $conditions = [])
    {
        $conditions = $this->formatConditions($conditions);
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/district_list/', [
            'form_params' => $conditions,
            'headers' => $headers
        ]);
    }

    /**
     * Дүүрэг нэмэх
     *
     * @param array $data
     * @return array
     */
    public function createDistrict(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/district_insert/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Дүүрэг засах
     *
     * @param array $data
     * @return array
     */
    public function updateDistrict(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/district_edit/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Дүүрэг устгах
     *
     * @param array $data
     * @return array
     */
    public function deleteDistrict(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/district_delete/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Хороо/багийн жагсаалт авах
     *
     * @param array $conditions
     * @return array
     */
    public function getQuarters(array $conditions = [])
    {
        $conditions = $this->formatConditions($conditions);
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/quarter_list/', [
            'form_params' => $conditions,
            'headers' => $headers
        ]);
    }

    /**
     * Хороо/баг нэмэх
     *
     * @param array $data
     * @return array
     */
    public function createQuarter(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/quarter_insert/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Хороо/баг засах
     *
     * @param array $data
     * @return array
     */
    public function updateQuarter(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/quarter_edit/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Хороо/баг устгах
     *
     * @param array $data
     * @return array
     */
    public function deleteQuarter(array $data)
    {
        $headers = $this->formatHeaders();

        return $this->client->request('POST', '/m20/quarter_delete/', [
            'form_params' => $data,
            'headers' => $headers
        ]);
    }

    /**
     * Нөхцөл форматлах
     *
     * @param array $conditions
     * @return array
     */
    protected function formatConditions(array $conditions)
    {
        return $conditions;
    }

    /**
     * HTTP header форматлах
     *
     * @return array
     */
    protected function formatHeaders()
    {
        return [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ];
    }
} 