<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Routine extends Model
{
    protected $fillable = [
        'name',
        'type',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function routineItems(): HasMany
    {
        return $this->hasMany(RoutineItem::class);
    }

    public function shelfItems(): BelongsToMany
    {
        return $this->belongsToMany(ShelfItem::class, 'routine_items')
                    ->withPivot('id', 'step_order')
                    ->withTimestamps()
                    ->orderByPivot('step_order');
    }
}