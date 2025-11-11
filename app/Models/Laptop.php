<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $fillable = [
        'system_id',
        'address',
        'serial_number',
        'status'
    ];

    protected $attributes = [
        'status' => true,
    ];
}
