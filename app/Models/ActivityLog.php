<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'ticket_id',
        'actor',
        'activity',
    ];

    public function ticket()
    {
        return $this->belongsTo(CrushingTicket::class, 'ticket_id');
    }
}