<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParcelaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'numero'          => $this->numero,
            'data_vencimento' => $this->data_vencimento->format('d/m/Y'),
            'valor'           => number_format($this->valor, 2, ',', '.'),
        ];
    }
}