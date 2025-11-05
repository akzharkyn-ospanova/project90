<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConditionerRequest extends Model
{
    use HasFactory;

    protected $fillable = ['status', 'problem_id', 'solution_id','conditioner_id', 'expires_at'];


    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
            'status' => 'integer',
   ];

        
    public function conditioner()
    {
        return $this->belongsTo(Conditioner::class, 'conditioner_id');
    }

    
    public function conditionerProblem()
    {
        return $this->belongsTo(ConditionerProblem::class, 'problem_id');
    }

    public function conditionerSolution()
    {
        return $this->belongsTo(ConditionerSolution::class, 'solution_id');
    }
}
