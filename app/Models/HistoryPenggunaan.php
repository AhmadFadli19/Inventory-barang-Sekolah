<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HistoryPenggunaan extends Model
{
    use HasFactory;
    protected $table = 'history_penggunaans';
    protected $fillable = ['kode_brg_atk', 'nama_brg', 'kuantitas'];

    public function barangtetap(): HasMany
    {
        return $this->hasMany(barangatk::class);
    }
    public function barangatk(): HasMany
    {
        return $this->hasMany(barangatk::class);
    }


    
}
