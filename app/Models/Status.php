<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Service;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = ['name', 'description'];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
