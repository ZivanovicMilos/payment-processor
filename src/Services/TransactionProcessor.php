<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\TransactionSourceInterface;
use Psr\Log\LoggerInterface;

final readonly class TransactionProcessor {
    public function __construct(
            private TransactionSourceInterface $source,
            private LoggerInterface $logger,
            private float $riskControl = 1000.00
    ) {
        
    }
    
    /**
     * 
     * @return array {
     *  total_turnover: float,
     *  count_fraud: int,
     *  by_currency: array<string, array{total_turnover: float, count_completed: int}>
     * }
     */
    public function process(): array {
        $this->logger->info('Zapoceta obrada transakcija.');
        
        $transactions = $this->source->fetchTransactions();
        $total_turnover = 0.0;
        $count_fraud = 0;
        $by_currency = [];
        
        foreach ($transactions as $transaction) {
            if(!isset($by_currency[$transaction->currency])) {
                $by_currency[$transaction->currency] = [
                  'total_turnover' => 0.0,
                    'count_completed'=> 0
                ];
            }
            
            if($transaction->status === 'COMPLETED') {
                $total_turnover += $transaction->amount;
                
                $by_currency[$transaction->currency]['total_turnover'] += $transaction->amount;
                $by_currency[$transaction->currency]['count_completed']++;
            }
            
            if($transaction->amount > $this->riskControl) {
                $count_fraud++;
                $this->logger->warning(
                    "Detektovana visoka potrosnja za transakciju {$transaction->transactionId}",
                    [
                        'currency'=> $transaction->currency,
                        'amount' =>   $transaction->amount,
                        'fraudLimit'=> $this->riskControl
                    ]
                );
            }
            
            $this->logger->info('Obrada uspesno zavrsena',[
                'total_turnover' => $total_turnover,
                'fraud_total' => $count_fraud
            ]);
            
            return[
                'total_turnover' => $total_turnover,
                'fraud_total' => $count_fraud,
                'by_currency' => $by_currency
            ];
        }
    }
}