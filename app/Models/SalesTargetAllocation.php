<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesTargetAllocation extends Model
{

    use SoftDeletes;
    protected $fillable = ['target_id', 'allocated_to', 'allocated_amount'];

    public function target(): BelongsTo
    {
        return $this->belongsTo(SalesTarget::class, 'target_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_to');
    }
}
