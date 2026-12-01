<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrushingTicket extends Model
{
    protected $table = 'crushing_tickets';

    protected $fillable = [
        'ticket_number',
        'line',
        'shift',
        'process_class',
        'status',
        'need_leader_reason',
        'leader_notes',
        'operator_npk',
        'operator_name',
        'approved_at',
        'approved_by',
        'remarks',
        'pulling_chat_alert',
        'maris_transaction_number',
        'maris_input_at',
        'maris_input_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'maris_input_at' => 'datetime',
    ];

    public function transactions()
    {
        return $this->hasMany(CrushingTransaction::class, 'ticket_id');
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class, 'ticket_id')->orderBy('created_at', 'asc');
    }

    public function closingTicket()
    {
        return $this->hasOne(MarisClosingTicket::class, 'ticket_id');
    }

    public function getTotalQuantityAttribute()
    {
        return $this->transactions->sum('quantity');
    }

    public function getTotalAmountAttribute()
    {
        return $this->transactions->sum(function ($item) {
            return $item->quantity * ($item->price ?? 0);
        });
    }
}