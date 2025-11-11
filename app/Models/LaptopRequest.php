<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaptopRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_id',
        'problem_id',
        'solution_id',
        'status',
        'expires_at',
    ];

    // Связь с ноутбуком
    public function laptop()
    {
        return $this->belongsTo(Laptop::class);
    }

    // Связь с проблемой
    public function problem()
    {
        return $this->belongsTo(LaptopProblem::class);
    }

    // Связь с решением
    public function solution()
    {
        return $this->belongsTo(LaptopSolution::class);
    }
}
