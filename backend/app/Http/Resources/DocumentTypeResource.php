<?php

namespace App\Http\Resources;

use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin DocumentType */
class DocumentTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'code' => $this->code,
            'name' => $this->tr('name'),
            'required_for_verification' => $this->required_for_verification,
            'required_for_overseas' => $this->required_for_overseas,
            'has_expiry' => $this->has_expiry,
        ];
    }
}
