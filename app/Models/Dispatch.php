<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $fillable = [
        'supply_request_id',
        'dispatched_by',
        'dispatched_at',
        'notes',
    ];

    protected $casts = [
        'dispatched_at' => 'datetime',
    ];

    public function supplyRequest()
    {
        return $this->belongsTo(SupplyRequest::class);
    }

    public function dispatcher()
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }
}
