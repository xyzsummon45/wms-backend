<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ItemModel;
use App\Models\LokasiRakModel;
use Laravel\Lumen\Routing\Controller as BaseController;

class itemController extends BaseController
{
    public function index()
    {
        $getData = (new ItemModel())->getData();

        return $getData;
    }

    public function indexrak()
    {
        $getData = (new LokasiRakModel())->getData();

        return $getData;
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'itemname' => 'required|string|max:255',
            'itemsku' => 'required|string|max:50|unique:Item,itemsku',
            'lokasirakid' => 'required|integer|exists:LokasiRak,id',
            'stock' => 'required|string|max:255',
        ]);

        $item = ItemModel::create($request->all());

        return response()->json($item, 201);
    }

    public function show($id)
    {
        $getData = (new ItemModel())->getDataById($id);

        return $getData;
    }

    public function update(Request $request, $id)
    {
        $item = ItemModel::find($id);

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $this->validate($request, [
            'itemname' => 'string|max:255',
            'itemsku' => 'string|max:50|unique:Item,itemsku,' . $id . ',id',
            'lokasirakid' => 'integer|exists:LokasiRak,id',
            'stock' => 'string|max:255',
        ]);

        $item->update($request->all());

        return response()->json($item, 200);
    }

    public function destroy($id)
    {
        $item = ItemModel::find($id); 

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }
        $item->delete(); 

        return response()->json(['message' => 'Item deleted successfully'], 200);
    }
}