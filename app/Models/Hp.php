<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hp extends Model
{
    protected $table = 'hp';
    protected $primaryKey = 'id_hp';
    public $timestamps = false;

    public function brand(): BelongsTo
    {
        return $this->belongsTo(BrandHp::class, 'id_brand', 'id_brand');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHp::class, 'id_jenis', 'id_jenis');
    }
}
