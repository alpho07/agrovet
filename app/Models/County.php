<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class County extends Model
{

    use SoftDeletes;

    protected $fillable = ['name'];


    public function subCounties(): HasMany
    {
        return $this->hasMany(SubCounty::class);
    }
}
