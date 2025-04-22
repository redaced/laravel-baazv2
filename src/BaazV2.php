<?php

namespace redaced\LaravelBaazV2;

use redaced\LaravelBaazV2\Services\CustomerService;
use redaced\LaravelBaazV2\Services\ItemService;
use redaced\LaravelBaazV2\Services\LocationService;
use redaced\LaravelBaazV2\Services\TransactionService;
use redaced\LaravelBaazV2\Services\AddressService;
use redaced\LaravelBaazV2\Services\AccountService;

class BaazV2
{
    /**
     * CustomerService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\CustomerService
     */
    public function customers(): CustomerService
    {
        return new CustomerService($this->client);
    }

    /**
     * LocationService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\LocationService
     */
    public function locations(): LocationService
    {
        return new LocationService($this->client);
    }

    /**
     * TransactionService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\TransactionService
     */
    public function transactions(): TransactionService
    {
        return new TransactionService($this->client);
    }

    /**
     * ItemService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\ItemService
     */
    public function items(): ItemService
    {
        return new ItemService($this->client);
    }

    /**
     * AddressService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\AddressService
     */
    public function addresses(): AddressService
    {
        return new AddressService($this->client);
    }

    /**
     * AccountService-н экземпляр авах
     *
     * @return \redaced\LaravelBaazV2\Services\AccountService
     */
    public function accounts(): AccountService
    {
        return new AccountService($this->client);
    }
} 