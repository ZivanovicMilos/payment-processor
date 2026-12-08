<?php

declare(strict_types=1);

namespace App\Exception;

use DomainException;

final class InvalidTransactionException extends DomainException {
    public static function emptyTransactionId (): self {
        return new self('Transaction Id ne sme biti prazan.');
    }
    
    public static function emptyMerchantId(): self {
        return new self('Merchant Id ne sme biti prazan.');
    }
    
    public static function negativeAmount(string $transactionId, string $merchantId): self {
        return new self("Amount za {$transactionId} i $merchantId nije pozitivan.");
    }
    
    public static function allowedCurrencies(string $transactionId, string $merchantId): self {
        return new self("Dozvoljene valute su RSD, EUR and USA za $transactionId i $merchantId");
    }
}