<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['country', 'referrer', 'browser', 'ip_hash', 'visited_at'])]
class Click extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }
}
