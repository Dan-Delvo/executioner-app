<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['exchange_id', 'key_name', 'key_value'])]
class ExchangeCredential extends Model
{
    protected function casts(): array
    {
        return ['key_value' => 'encrypted'];
    }
}
