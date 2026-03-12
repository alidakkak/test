<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransferResponse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "from_account_id" => $this->from_account_id,
            "from_account_name" => $this->fromAccount->name,
            "to_account_id" => $this->to_account_id,
            "to_account_name" => $this->toAccount->name,
            "amount" => $this->amount,
            "status" => $this->status,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
        ];
    }
}
