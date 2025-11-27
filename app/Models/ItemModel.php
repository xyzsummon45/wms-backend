<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemModel extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $table = 'Item';

    protected $fillable = [
        'itemname',
        'itemsku',
        'lokasirakid',
        'stock',
    ];

    protected $casts = [
        'lokasirakid' => 'integer',
    ];

    public function lokasiRak(): BelongsTo
    {
        return $this->belongsTo(LokasiRakModel::class, 'lokasirakid', 'id');
    }

    public function getData()
    {
        $data = DB::select("SELECT a.*, b.namalokasi FROM \"Item\" a INNER JOIN \"LokasiRak\" b ON a.lokasirakid = b.id");

        return $data;
    }

    public function getDataById($id)
    {
        $data = DB::select("SELECT a.*, b.namalokasi FROM \"Item\" a INNER JOIN \"LokasiRak\" b ON a.lokasirakid = b.id WHERE a.id = $id");

        return $data;
    }
}