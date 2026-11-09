<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarisClosingPeriod extends Model
{
    protected $table = 'maris_closing_periods';

    protected $fillable = [
        'period_number',
        'closed_at',
        'closed_by',
        'ticket_count',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'ticket_count' => 'integer',
        'total_amount' => 'decimal:2',
    ];

    public function closingTickets()
    {
        return $this->hasMany(MarisClosingTicket::class, 'period_id');
    }
}