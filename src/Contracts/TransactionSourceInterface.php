<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Dto\TransactionReadingDto;

interface TransactionSourceInterface {
    /**
     * @return array<int, TransactionReadingDto> 
     */
    public function fetchTransactions(): array;
}
