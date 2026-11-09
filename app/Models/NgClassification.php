<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NgClassification extends Model
{
    protected $table = 'ng_classifications';

    protected $fillable = ['name'];
}