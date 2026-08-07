<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Category;
use App\Models\Service;

class Problem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category_id',
        'position'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (is_null($item->position)) {
                $item->position = Problem::where('category_id', $item->category_id)->max('position') + 1;
            }
        });

        static::updating(function ($item) {
            if ($item->isDirty('category_id')) {
                $originalCategoryId = $item->getOriginal('category_id');

                Problem::where('category_id', $originalCategoryId)
                    ->where('position', '>', $item->getOriginal('position'))
                    ->decrement('position');

                $item->position = Problem::where('category_id', $item->category_id)->max('position') + 1;
            } else if ($item->isDirty('position')) {
                $originalPosition = $item->getOriginal('position');
                $newPosition = $item->position;

                if ($newPosition < $originalPosition) {
                    Problem::where('category_id', $item->category_id)
                        ->where('position', '>=', $newPosition)
                        ->where('position', '<', $originalPosition)
                        ->increment('position');
                } elseif ($newPosition > $originalPosition) {
                    Problem::where('category_id', $item->category_id)
                        ->where('position', '>', $originalPosition)
                        ->where('position', '<=', $newPosition)
                        ->decrement('position');
                }

                $item->position = $newPosition;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
