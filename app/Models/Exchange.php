<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exchange extends Model
{
    //

    public function credential(): HasMany
    {
        return $this->hasMany(ExchangeCredential::class);
    }
}
