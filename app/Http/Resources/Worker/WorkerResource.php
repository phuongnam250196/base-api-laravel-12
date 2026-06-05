<?php

namespace App\Http\Resources\Worker;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'company_id' => $this->company_id,
            'company_name' => $this->company->name,
            'date_of_birth' => $this->date_of_birth,
            'post_code' => $this->post_code,
            'prefecture' => $this->prefecture,
            'address_1' => $this->address_1,
            'address_2' => $this->address_2,
            'expiry_of_stay' => $this->expiry_of_stay,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
