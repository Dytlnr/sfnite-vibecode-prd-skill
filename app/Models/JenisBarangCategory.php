<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBarangCategory extends Model
{
    protected $fillable = ['nama', 'deskripsi'];

    public function variants(): HasMany
    {
        return $this->hasMany(JenisBarangVariant::class, 'category_id')->orderBy('nama');
    }
}
