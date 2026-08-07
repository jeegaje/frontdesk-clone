<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QueueLog extends Model
{
    use HasFactory;

    protected $table = 'queue_logs';

    protected $fillable = [
        'service_id',
        'current_status',
        'description',
        'changed_at',
        'changed_by',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'current_status');
    }

    public function scopeFilterDateChangedAt($query, $date)
    {
        if (is_array($date)) {
            $startDate = Carbon::parse($date[0])->format('Y-m-d H:i:s');
            $endDate = Carbon::parse($date[1])->format('Y-m-d H:i:s');

            $query->whereBetween('changed_at', [$startDate, $endDate]);
        } else {
            $query->whereDate('changed_at', Carbon::parse($date)->format('Y-m-d H:i:s'));
        }
    }

    /**
     * @param Service $service
     * @param User $changedBy
     */
    public static function createLog(Service $service, User $changedBy = null)
    {
        // Generate deskripsi
        $description = self::generateDescription($service, $changedBy);

        // Simpan log ke database
        return self::create([
            'service_id' => $service->id,
            'current_status' => $service->status_id,
            'description' => $description,
            'changed_at' => now(),
            'changed_by' => $changedBy ? $changedBy->id : null,
        ]);
    }

    /**
     * Generate description from status.
     *
     * @param Service $service
     * @param User $changedBy
     */
    protected static function generateDescription(Service $service, User $changedBy = null)
    {
        $changedByName = $changedBy ? $changedBy->name : null;
        $description = '';

        switch ($service->status_id) {
            case 1: // Status Waiting
                if ($service->missed) {
                    $description = "The user has joined the queue and is now waiting to be attended by the operator.";
                } else {
                    $description = "The queue has been created by the user and is waiting to be processed by the admin.";
                }
                break;
            case 2: // Status Processed
                $description = "The queue is being processed by $changedByName.";
                break;
            case 3: // Status Pending
                if ($service->missed->total_call == 1) {
                    $description = "The queue has been postponed for the first time by $changedByName.";
                } elseif ($service->missed->total_call == 2) {
                    $description = "The queue has been postponed for the second time by $changedByName.";
                } elseif ($service->missed->total_call == 3) {
                    $description = "The queue has been postponed for the third time by $changedByName.";
                }
                break;
            case 4: // Status Cancelled
                if ($changedBy) {
                    $description = "The queue has been cancelled by $changedByName.";
                } else {
                    $description = "The queue has been cancelled by user.";
                }
                break;
            case 5: // Status Done
                $description = "The queue has been completed by $changedByName.";
                break;
            default:
                $description = "The queue status is unknown.";
        }

        return $description;
    }
}
