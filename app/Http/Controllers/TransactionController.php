<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ItemModel;
use App\Models\TransactionModel;
use Laravel\Lumen\Routing\Controller as BaseController;

class transactionController extends BaseController
{
    public function index()
    {
        $getData = (new TransactionModel())->getData();

        return $getData;
    }

    public function process(Request $request)
{
    $this->validate($request, [
        'item_id' => 'required|integer|exists:Item,id',
        'type'    => 'required|in:IN,OUT',
        'quantity'=> 'required|integer|min:1',
    ]);

    $itemId = $request->input('item_id');
    $type = $request->input('type');
    $quantity = $request->input('quantity');

    DB::beginTransaction();

    try {
        $transaksi = TransactionModel::create([
            'item_id' => $itemId,
            'type' => $type,
            'quantity' => $quantity,
        ]);

        $item = ItemModel::find($itemId);

        if ($type === 'IN') {
            $item->stock += $quantity;
        } elseif ($type === 'OUT') {
            if ($item->stock < $quantity) {
                 DB::rollBack();
                 return response()->json(['message' => 'Insufficient stock'], 400);
            }
            $item->stock -= $quantity;
        }

        $item->save();
        DB::commit();

        return response()->json(['message' => 'Stock updated and transaction logged'], 200);

    } catch (\Exception $e) {
        DB::rollBack(); 
        return response()->json(['message' => 'Transaction failed: ' . $e->getMessage()], 500);
    }
}
}