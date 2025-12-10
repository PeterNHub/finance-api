<?php

namespace App\Http\Controllers;

use App\DataTransferObjects\TransactionData;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Account;
use App\Services\TransactionService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionService $transactionService,
    ) {
    }

    public function index(Account $account): AnonymousResourceCollection
    {
        $this->authorize('viewTransactions', $account);

        $transactions = $account->transactions()
            ->latest()
            ->paginate(10);

        return TransactionResource::collection($transactions);
    }

    public function store(StoreTransactionRequest $request, Account $account)
    {
        $this->authorize('createTransaction', $account);

        $validated = $request->validated();

        $transactionData = new TransactionData(
            type: $validated['type'],
            amount: (float) $validated['amount'],
            description: $validated['description'] ?? null,
        );

        $transaction = $this->transactionService->createTransaction(
            $account,
            $transactionData
        );

        return (new TransactionResource($transaction))
            ->response()
            ->setStatusCode(201);
    }
}
