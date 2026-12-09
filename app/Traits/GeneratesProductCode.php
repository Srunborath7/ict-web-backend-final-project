<?php

namespace App\Traits;

use App\Models\Product;

trait GeneratesProductCode
{
    protected static function bootGeneratesProductCode()
    {
        Product::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = self::generateNextProductCode();
            }
        });
    }

    protected static function generateNextProductCode()
    {
        $latest = Product::query()->orderByDesc('code')->first();
        $nextNumber = 1;

        if ($latest && preg_match('/^PR(\d+)$/', (string) $latest->code, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return 'PR' . str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
    }
}