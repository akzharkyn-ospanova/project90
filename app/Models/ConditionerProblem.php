<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConditionerProblem extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description'];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];
    public function solutions()
    {
        return $this->hasMany(ConditionerSolution::class, 'problem_id');
    }


    public function requests()
    {
        return $this->hasMany(ConditionerRequest::class, 'problem_id');
    }    
}
