<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolutionConditioner extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'is_deleted', 'problem_id'];


    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];
    public function problem()
    {
        return $this->belongsTo(ProblemConditioner::class, 'problem_id');
    }
}
