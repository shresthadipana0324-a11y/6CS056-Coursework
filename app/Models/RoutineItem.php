<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutineItem extends Model
{
    protected $fillable = [
        'shelf_item_id',
        'step_order',
    ];

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }

    public function shelfItem(): BelongsTo
    {
        return $this->belongsTo(ShelfItem::class);
    }
}