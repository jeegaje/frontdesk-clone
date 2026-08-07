<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    // Atribut yang bisa diisi (fillable)
    protected $fillable = [
        'user_id',
        'rating',
        'description',
    ];

    public function scopeFilterDate($query, $date)
    {
        if (is_array($date)) {
            $startDate = Carbon::parse($date[0])->format('Y-m-d H:i:s');
            $endDate = Carbon::parse($date[1])->add(86399, 'seconds')->format('Y-m-d H:i:s');

            $query->whereBetween('created_at', [$startDate, $endDate]);
        } else {
            $query->whereDate('created_at', Carbon::parse($date)->format('Y-m-d H:i:s'));
        }
    }
}
