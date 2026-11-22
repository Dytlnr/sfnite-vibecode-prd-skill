<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JenisBarangVariant extends Model
{
    protected $fillable = ['category_id', 'kode', 'nama', 'harga'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(JenisBarangCategory::class, 'category_id');
    }
}
