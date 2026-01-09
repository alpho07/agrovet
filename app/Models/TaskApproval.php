<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaskApproval extends Model
{
    use SoftDeletes;
    protected $fillable = ['task_id', 'approved_by', 'status', 'reason'];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
