<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhoneSolution extends Model
{
    use HasFactory;

    protected $table = 'phone_solutions';

    protected $fillable = [
        'problem_id',
        'title'
    ];

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function problems(): BelongsTo
    {
        return $this->belongsTo(PhoneProblem::class, 'problem_id');
    }

    public function phone_request()
    {
        return $this->hasMany(PhoneRequest::class);
    }
}
