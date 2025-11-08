<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhoneProblem extends Model
{
    use HasFactory;

    protected $table = 'phone_problems';

    protected $fillable = [
        'title',
        'description'
    ];

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function solutions(): HasMany
    {
        return $this->hasMany(PhoneSolution::class, 'problem_id');
    }

    public function phone_request()
    {
        return $this->hasMany(PhoneRequest::class);
    }
}
