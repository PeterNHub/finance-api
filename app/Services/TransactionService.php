<?php

namespace App\Services;

use App\DataTransferObjects\TransactionData;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class TransactionService
{
    /**
     * Create a deposit or withdrawal transaction.
     */
    public function createTransaction(Account $account, TransactionData $data): Transaction
    {
        return DB::transaction(function () use ($account, $data): Transaction {
            $balanceBefore = (float) $account->balance;
            $balanceAfter = $balanceBefore;

            if ($data->type === 'deposit') {
                $balanceAfter += $data->amount;
            } elseif ($data->type === 'withdrawal') {
                if ($data->amount > $balanceBefore) {
                    throw new UnprocessableEntityHttpException('Insufficient balance.');
                }

                $balanceAfter -= $data->amount;
            }

            $account->update([
                'balance' => $balanceAfter,
            ]);

            return Transaction::create([
                'account_id'     => $account->id,
                'type'           => $data->type,
                'amount'         => $data->amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceAfter,
                'description'    => $data->description,
            ]);
        });
    }
}
