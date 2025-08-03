<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $guarded = ['id'];

    public function prestasis()
    {
        return $this->HasMany(Prestasi::class);
    }

    public function sertifikasis()
    {
        return $this->hasMany(Sertifikasi::class);
    }
}