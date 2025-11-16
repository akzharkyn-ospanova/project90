<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PrinterRequest extends Model
{
    use HasFactory;

    const STATUS_OPEN = 0;
    const STATUS_IN_WORK = 1;
    const STATUS_CLOSE = 2;
    const STATUS_CANCEL = 3;
    const STATUS_OVERDUE = 4;

    protected $fillable = [
        'printer_id',
        'problem_id',
        'solution_id',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
        'expires_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected static function booted()
    {
        static::creating(function ($request) {
            if (!$request->expires_at) {
                $request->expires_at = Carbon::now()->addHours(2);
            }
        });
    }

    public function printer() {
        return $this->belongsTo(Printer::class);
    }

    public function problem() {
        return $this->belongsTo(PrinterProblems::class, 'problem_id');
    }

    public function solution() {
        return $this->belongsTo(PrinterSolutions::class, 'solution_id')->withDefault();
    }


    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_OPEN => 'Открыто',
            self::STATUS_IN_WORK => 'В работе',
            self::STATUS_CLOSE => 'Закрыто',
            self::STATUS_CANCEL => 'Отменена',
            self::STATUS_OVERDUE => 'Просрочено',
        };
    }

    public function getCurrentStatusAttribute()
    {
        if ($this->status === 0 && $this->expires_at && $this->expires_at->isPast()) {
            return self::STATUS_OVERDUE;
        }
        return $this->status;
    }
}
