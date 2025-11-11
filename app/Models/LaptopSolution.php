<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaptopSolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_problem_id',
        'title',
        'description',
    ];

    // 👇 Добавь эту связь
    public function laptop_problem()
    {
        return $this->belongsTo(LaptopProblem::class);
    }
}
