<?php

declare(strict_types=1);

namespace App\Readings;

//composer require monolog/monolog


use App\Contracts\TransactionSourceInterface;
use App\Dto\TransactionReadingDto;
use Psr\Log\LoggerInterface;
use RuntimeException;

final readonly class CSVTransactionSource {
    public function __construct(
            private string $filePath,
            private LoggerInterface $logger
    ) {
        
    }
    
    public function fetchTransactions():array {
        if(!is_file($this->filePath) || !is_readable($this->filePath)) {
            throw new RuntimeException("CSV fajl  ne postoji ili nije citljiv: {$this->filePath}");
        }
        
        $handle = fopen($this->filePath, 'r');
        if($handle === false) {
            throw new RuntimeException("Neuspesno otvaranje fajla: {$this->filePath}");
        }
        
        $transactions = [];
        $lineNubmer = 0;
        
        try {
            fgets($handle);
            $lineNubmer++;
            
            while (($row = fgetcsv($handle)) !== false) {
                if(count($row) < 5) {
                    $this->logger->warning('Preskocen nepotpun red u CSV fajlu.', ['line' => $lineNumber]);
                    continue; //bitno
                }
                
                try {
                    $transactions [] = new TransactionReadingDto(
                            transactionId: (string) $row[0],
                            merchantId: (string) $row[1],
                            amount: (float) $row[2],
                            currency: (string) $row[3],
                            status: (string) $row[4]
                    );
                } catch (Exception $e) {
                    $this->logger->warning($e->getMessage(), ['line' => $lineNumber]);
                }
            }
        } finally {
            fclose($handle);       
        }
        
        return $transactions;
    }
}
