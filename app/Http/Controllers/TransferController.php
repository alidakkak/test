<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransferRequest;
use App\Http\Resources\TransferResponse;
use App\Models\Account;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    function transfer(TransferRequest $request)
    {
        DB::beginTransaction();
        try {
            $fromAccount = Account::where('id', $request->from_account_id)->lockForUpdate()->first();

            $toAccount = Account::where('id', $request->to_account_id)->lockForUpdate()->first();

            if ($fromAccount->balance < $request->amount) {
                DB::rollBack();
                return response()->json(['message' => 'Insufficient balance'], 422);
            }
            $fromAccount->decrement('balance', $request->amount);
            $toAccount->increment('balance', $request->amount);
            $transfer = Transfer::create($request->validated());
            DB::commit();
            return response()->json([
                'message' => 'Transfer successful',
                'data' => TransferResponse::make($transfer),
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Transfer failed', 'error' => $e->getMessage()], 500);
        }
    }
}
