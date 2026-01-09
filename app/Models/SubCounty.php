<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubCounty extends Model
{
    use SoftDeletes;
    protected $fillable = ['county_id', 'name'];

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }
}
