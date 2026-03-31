<?php

namespace App\Service;

use App\Models\Exchange;

class VaultService 
{
    public function getCredentials(string $exchangeSlug): array
    {
        $exchange = Exchange::with('credentials')
            ->where('slug', $exchangeSlug)
            ->firstOrfail();

        return $exchange->credentials->pluck('key_value', 'key_name')->toArray();
    }
}