<?php

declare(strict_types=1);

namespace App\Dto;

use App\Exception\InvalidTransactionException;

final class TransactionReadingDto {
    public function __construct(
            public string $transactionId,
            public string $merchantId,
            public float $amount,
            public string $currency,
            public string $status
    ) {
        if($this->transactionId === '') {
            throw InvalidTransactionExceptio::emptyTransactionId();
        }
        
        if($this->merchantId === '') {
            throw InvalidTransactionException::emptyMerchantId();
        }
        
        if($this->amount < 0.0) {
            throw InvalidTransactionException::negativeAmount($this->transactionId, $this->merchantId);
        }
        
        if(!in_array($this->currency, ['RSD', 'EUR', 'USA'])) {
            throw InvalidTransactionException::allowedCurrencies($this->transactionId, $this->merchantId);
        }
    }
}

