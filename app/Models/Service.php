<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Problem;
use App\Models\Status;
use App\Models\User;
use Carbon\Carbon;

class Service extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $dates = ['date'];
    protected $appends = ['type'];

    const CATEGORY_SOFTWARE = 1;
    const CATEGORY_HARDWARE = 2;
    const STATUS_WAITING = 1;
    const STATUS_PROCESSED = 2;
    const STATUS_PENDING = 3;
    const STATUS_CANCELLED = 4;
    const STATUS_DONE = 5;

    const CATEGORIES = [
        self::CATEGORY_SOFTWARE => 'Software',
        self::CATEGORY_HARDWARE => 'Hardware',
    ];

    const STATUS = [
        self::STATUS_WAITING => 'Waiting',
        self::STATUS_PROCESSED => 'Processed',
        self::STATUS_PENDING => 'Pending',
        self::STATUS_CANCELLED => 'Cancelled',
        self::STATUS_DONE => 'Done',
    ];

    public function scopeActive($query)
    {
        $query->whereIn('status_id', [self::STATUS_WAITING, self::STATUS_PENDING, self::STATUS_PROCESSED]);
    }

    public function scopeWaiting($query, $isWaiting = true)
    {
        $query->where('status_id', ($isWaiting ? '=' : '!='), self::STATUS_WAITING);
    }

    public function scopeProcessedPending($query)
    {
        $query->whereIn('status_id', [self::STATUS_PENDING, self::STATUS_PROCESSED]);
    }

    public function scopeProcessed($query, $isProcessed)
    {
        $query->where('status_id', ($isProcessed ? '=' : '!='), self::STATUS_PROCESSED);
    }

    public function scopeDone($query, $isDone)
    {
        $query->where('status_id', ($isDone ? '=' : '!='), self::STATUS_DONE);
    }

    public function scopeFilterCategory($query, $category)
    {
        $query->whereHas('problem', function ($query) use ($category) {
            if (is_array($category)) {
                $query->whereIn('category_id', $category);
            } else {
                $query->where('category_id', $category);
            }
        });
    }

    public function scopeFilterStatus($query, $status)
    {
        if (is_array($status)) {
            $query->whereIn('status_id', $status);
        } else {
            $query->where('status_id', $status);
        }
    }

    public function scopeFilterDate($query, $date)
    {
        if (is_array($date)) {
            $startDate = Carbon::parse($date[0])->format('Y-m-d');
            $endDate = Carbon::parse($date[1])->format('Y-m-d');

            $query->whereBetween('date', [$startDate, $endDate]);
        } else {
            $query->whereDate('date', Carbon::parse($date)->format('Y-m-d'));
        }
    }

    public function getTypeAttribute()
    {
        if ($this->employee_number) {
            return 'GMF Employee';
        } else {
            return 'Third Party';
        }
    }

    public function problem(): BelongsTo
    {
        return $this->belongsTo(Problem::class, 'problem_id', 'id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id', 'id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id', 'id');
    }

    public function missed(): HasOne
    {
        return $this->hasOne(MissedCall::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }
}
