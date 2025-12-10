<?php

namespace App\DataTransferObjects;

class TransactionData
{
    public function __construct(
        public readonly string $type,
        public readonly float $amount,
        public readonly ?string $description = null,
    ) {
    }
}
