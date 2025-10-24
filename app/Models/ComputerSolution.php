<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComputerSolution extends Model
{
    protected $table = 'computer_solutions';

    // РАЗРЕШАЕМ массовое заполнение
    protected $fillable = ['problem_id', 'title', 'is_deleted'];

    protected $casts = [
        'is_deleted' => 'boolean',
    ];

    public function problem()
    {
        return $this->belongsTo(ComputerProblem::class, 'problem_id');
    }
}
