<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComputerRequest extends Model
{
    protected $fillable = [
        'computer_id',
        'problem_id',
        'solution_id',
        'status',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Связи (для удобного вывода)
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }
    public function problem()
    {
        return $this->belongsTo(ComputerProblem::class, 'problem_id');
    }
    public function solution()
    {
        return $this->belongsTo(ComputerSolution::class, 'solution_id');
    }
}
