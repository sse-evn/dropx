<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $casts = [
    'expires_at' => 'datetime',
];
}
