<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class barangatk extends Model
{
    use HasFactory;
    protected $table = 'barangatk';

    public function kategoribarang(): BelongsTo
    {
        return $this->belongsTo(kategoribarang::class);
    }

    
        public function kodebarang(): BelongsTo
    {
        return $this->belongsTo(kodebarang::class);
    }


    public function barangatk(): BelongsTo
    {
        return $this->belongsTo(barangatk::class);
    }

}
