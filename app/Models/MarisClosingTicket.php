<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarisClosingTicket extends Model
{
    protected $table = 'maris_closing_tickets';

    protected $fillable = [
        'period_id',
        'ticket_id',
        'ticket_number_snapshot',
        'maris_number_snapshot',
        'amount_snapshot',
    ];

    protected $casts = [
        'amount_snapshot' => 'decimal:2',
    ];

    public function period()
    {
        return $this->belongsTo(MarisClosingPeriod::class, 'period_id');
    }

    public function ticket()
    {
        return $this->belongsTo(CrushingTicket::class, 'ticket_id');
    }
}