<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poliklinik extends Model
{
    protected $fillable = ['nama', 'deskripsi'];

    public function dokters(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }
}
