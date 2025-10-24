<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrinterProblems extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function solutions()
    {
        return $this->hasMany(PrinterSolutions::class, 'problem_id');
    }
}
