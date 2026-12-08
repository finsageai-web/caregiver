<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    use HasTranslations;

    protected $fillable = [
        'code', 'name', 'required_for_verification', 'required_for_overseas', 'has_expiry',
        'is_sensitive', 'is_active', 'position',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'required_for_verification' => 'boolean',
            'required_for_overseas' => 'boolean',
            'has_expiry' => 'boolean',
            'is_sensitive' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
