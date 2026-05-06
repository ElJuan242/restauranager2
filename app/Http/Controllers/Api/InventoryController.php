<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryResource;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::where('active', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('quantity', '<=', 'min_stock');
        }

        $items = $query->orderBy('name')->paginate(20);

        return InventoryResource::collection($items);
    }

    public function show(Inventory $inventory)
    {
        return new InventoryResource($inventory->load('creator'));
    }

    public function categories()
    {
        return response()->json([
            'categories' => Inventory::getCategories(),
        ]);
    }
}
