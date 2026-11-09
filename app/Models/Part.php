<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $table = 'parts';

    protected $fillable = [
        'line',
        'model',
        'part_number',
        'sku',
        'qty_child',
        'part_name',
        'return_location',
        'price',
        'photo',
    ];

    protected $casts = [
        'qty_child' => 'decimal:3',
        'price' => 'decimal:2',
    ];

    public function transactions()
    {
        return $this->hasMany(CrushingTransaction::class, 'part_number', 'part_number');
    }
}