<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaptopProblem extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description'];
    public function laptop_solutions()
{
    return $this->hasMany(LaptopSolution::class);
}

}
