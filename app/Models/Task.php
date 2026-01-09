<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
     use SoftDeletes;
    protected $fillable=['user_id','title','description','planned_at','location','status'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function approvals(): HasMany { return $this->hasMany(TaskApproval::class); }
}
