<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class barangtetap extends Model
{
    use HasFactory;
    protected $table = 'barangtetap';

        public function kategoribarang(): BelongsTo
    {
        return $this->belongsTo(kategoribarang::class);
    }
        public function kodebarang(): BelongsTo
    {
        return $this->belongsTo(kodebarang::class);
    }

}
