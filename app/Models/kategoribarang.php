<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class kategoribarang extends Model
{
    use HasFactory;
    protected $table = 'kategoribarang';

    public function barangtetap(): HasMany
    {
        return $this->hasMany(barangatk::class, 'kategori_brg_tetap', 'id');
    }
    public function barangatk(): HasMany
    {
        return $this->hasMany(barangatk::class, 'kategori_brg_atk', 'id');
    }
}
