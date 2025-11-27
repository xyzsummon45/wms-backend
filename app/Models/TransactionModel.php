<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionModel extends Model
{
    protected $table = 'Transaction';

    protected $fillable = [
        'item_id',
        'type',
        'quantity',
        'reason',
    ];

    public function getData()
    {
        $data = DB::select("SELECT 
        DATE(a.created_at) AS tanggal,
        SUM(CASE WHEN a.type = 'IN' THEN a.quantity ELSE 0 END) AS total_in,
        SUM(CASE WHEN a.type = 'OUT' THEN a.quantity ELSE 0 END) AS total_out
        FROM \"Transaction\" a
        GROUP BY DATE(a.created_at)
        ORDER BY tanggal ASC");

        return $data;
    }
}