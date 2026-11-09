<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $connection = 'main_db';
    protected $table = 'departments';

    protected $fillable = [
        'id',
        'code',
        'name',
        'email_depthead',
        'email_spv',
        'email_members',
        'deleted_at',
    ];
}

