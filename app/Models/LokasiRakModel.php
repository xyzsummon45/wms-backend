<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LokasiRakModel extends Model
{
    protected $table = 'LokasiRak';

    protected $fillable = [
        'namalokasi',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ItemModel::class, 'lokasirakid', 'id');
    }

    public function getData()
    {
        $data = DB::select("SELECT * FROM \"LokasiRak\"");

        return $data;
    }
}