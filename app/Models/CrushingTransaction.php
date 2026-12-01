<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrushingTransaction extends Model
{
    protected $table = 'crushing_transactions';

    protected $fillable = [
        'temp_ticket',
        'ticket_id',
        'line',
        'model',
        'part_number',
        'part_name',
        'quantity',
        'uom',
        'jenis_ng',
        'source_type',
        'price',
        'shift',
        'validation_status',
        'validated_at',
        'validated_by',
        'photo_path',
        'description',
    ];

    public function getPhotoUrlAttribute()
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'validated_at' => 'datetime',
    ];

    public function ticket()
    {
        return $this->belongsTo(CrushingTicket::class, 'ticket_id');
    }

    public function partMaster()
    {
        return $this->belongsTo(Part::class, 'part_number', 'part_number');
    }

    public function getSubtotalAttribute()
    {
        return $this->quantity * ($this->price ?? 0);
    }
}