<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhoneRequest extends Model
{
    use HasFactory;

    protected $table = 'phone_request';

    protected $fillable = [
        'phone_id',
        'problem_id',
        'solution_id',
        'status',
        'expires_at'
    ];

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime:Y-m-d H:i:s',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s'
    ];

    public function phones()
    {
        return $this->belongsTo(Phone::class, 'phone_id');
    }

    public function problems()
    {
        return $this->belongsTo(PhoneProblem::class, 'problem_id');
    }

    public function solutions()
    {
        return $this->belongsTo(PhoneSolution::class, 'solution_id');
    }

    public function status()
    {
        return match ($this->status) {
            0 => 'Открыто',
            1 => 'В работе',
            2 => 'Закрыто',
            3 => 'Отменена',
            4 => 'Просрочено'
        };
    }
}
