<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ruangan extends Model
{
    use HasFactory;
    protected $table='ruangan';

    public function barangtetap (): HasMany
    {
        return $this->hasMany(barangtetap::class, 'ruangan', 'id');
    }
}
