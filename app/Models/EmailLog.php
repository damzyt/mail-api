<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $guarded = []; // Pozwalamy na mass assignment wszystkich pól
    
    protected $casts = [
        'payload_data' => 'array',
    ];
}