<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\StoreAccountRequest;
use App\Http\Resources\AccountResource;
use App\Models\Account;
use App\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AccountController extends Controller
{
    public function __construct(
        private readonly AccountService $accountService,
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        $accounts = auth()->user()
            ->accounts()
            ->latest()
            ->get();

        return AccountResource::collection($accounts);
    }

    public function show(Account $account): AccountResource
    {
        $this->authorize('view', $account);

        return new AccountResource($account);
    }

    public function store(StoreAccountRequest $request): JsonResponse
    {
        $account = $this->accountService->createForUser(
            auth()->user(),
            $request->validated()
        );

        return (new AccountResource($account))
            ->response()
            ->setStatusCode(201);
    }
}
