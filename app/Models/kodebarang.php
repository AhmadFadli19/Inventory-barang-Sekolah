<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kodebarang extends Model
{
    use HasFactory;
    protected $table = 'kodebarang';

    public function barangtetap(): HasMany
    {
        return $this->hasMany(barangtetap::class, 'kode_brg_tetap', 'id');
    }
    public function barangatk(): HasMany
    {
        return $this->hasMany(barangatk::class, 'kode_brg_atk', 'id');
    }
}
