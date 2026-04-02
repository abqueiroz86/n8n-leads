<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $casts = [
        'created_at' => 'datetime',
        'date' => 'datetime',
    ];

    protected $fillable = [
        'project_id',
        'name',
        'phone',
        'date',
        'bought'
    ];
}
