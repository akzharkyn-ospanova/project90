<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConditionerSolution extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'problem_id'];


    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];
   
   
    public function conditionerProblem()
    {
        return $this->belongsTo(ConditionerProblem::class, 'problem_id');
    }

   
    public function requests()
    {
        return $this->hasMany(ConditionerRequest::class, 'solution_id');
    }
}
