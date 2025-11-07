<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conditioner extends Model
{
    use HasFactory;

    protected $fillable = ['status', 'system_id', 'address', 'serial_number'];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];

    public function requests()
    {
      return $this->hasMany(ConditionerRequest::class, 'conditioner_id');    
    }
}
