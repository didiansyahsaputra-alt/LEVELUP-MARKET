<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'game',
        'title',
        'description',
        'price',
        'rank_label',
        'private_notes',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'private_notes' => 'encrypted',
            'is_active' => 'boolean',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

