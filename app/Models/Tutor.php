<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tutor extends Model
{
    protected $fillable = ['nombre', 'telefono'];

    public function user(): HasMany
    {
        return $this->hasMany(User::class);
    }
}