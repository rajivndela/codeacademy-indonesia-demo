<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodeClueUsage extends Model
{
    protected $fillable = [
        'user_id',
        'usage_month',
        'clues_used',
        'context_hash',
        'context_clues_used',
    ];

    protected function casts(): array
    {
        return [
            'usage_month' => 'date',
            'clues_used' => 'integer',
            'context_clues_used' => 'integer',
        ];
    }
}
