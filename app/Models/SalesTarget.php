<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesTarget extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'target_month',
        'target_amount',
        'achieved_amount',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
