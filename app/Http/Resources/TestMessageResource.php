<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => (string) $this->_id,
            'text'       => $this->text,
            'sender_id'  => $this->sender_id,
            'created_at' => $this->created_at,
        ];
    }
}