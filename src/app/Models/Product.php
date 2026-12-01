<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'petshop_user_id',
        'name',
        'category',
        'species_target',
        'price',
        'stock',
        'description',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function petshopUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petshop_user_id');
    }
}
