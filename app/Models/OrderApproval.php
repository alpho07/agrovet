<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderApproval extends Model
{
    use SoftDeletes;
    protected $fillable = ['order_id', 'approved_by', 'type', 'status', 'reason'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
