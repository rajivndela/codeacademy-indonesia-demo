<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    protected $fillable = ['transaction_id', 'event', 'payload', 'source'];

    protected function casts(): array
    {
        return ['payload' => 'array'];
    }
}
