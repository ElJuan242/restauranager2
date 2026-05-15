<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with('creator')->where('active', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('low_stock')) {
            $query->whereColumn('quantity', '<=', 'min_stock');
        }

        $items      = $query->orderBy('name')->paginate(12)->withQueryString();
        $categories = Inventory::getCategories();

        return view('inventory.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Inventory::getCategories();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'category'    => 'required|string|max:50',
            'quantity'    => 'required|numeric|min:0',
            'unit'        => 'required|string|max:30',
            'price'       => 'required|numeric|min:0',
            'min_stock'   => 'required|numeric|min:0',
        ], [
            'name.required'      => 'El nombre del producto es obligatorio.',
            'category.required'  => 'La categoría es obligatoria.',
            'quantity.required'  => 'La cantidad es obligatoria.',
            'quantity.numeric'   => 'La cantidad debe ser un número.',
            'price.required'     => 'El precio es obligatorio.',
            'price.numeric'      => 'El precio debe ser un número.',
            'min_stock.required' => 'El stock mínimo es obligatorio.',
        ]);

        $validated['created_by'] = Auth::id();
        Inventory::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Producto "' . $validated['name'] . '" agregado al inventario.');
    }

    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        $categories = Inventory::getCategories();
        return view('inventory.edit', compact('inventory', 'categories'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'category'    => 'required|string|max:50',
            'quantity'    => 'required|numeric|min:0',
            'unit'        => 'required|string|max:30',
            'price'       => 'required|numeric|min:0',
            'min_stock'   => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function adjustQuantity(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'adjustment' => 'required|numeric',
            'operation'  => 'required|in:add,subtract',
        ]);

        $quantity = $validated['adjustment'];
        if ($validated['operation'] === 'subtract') {
            $quantity = -$quantity;
        }

        $newQuantity = $inventory->quantity + $quantity;

        if ($newQuantity < 0) {
            return back()->with(
                'error',
                "No hay suficiente stock de \"{$inventory->name}\". "
                    . "Cantidad actual: " . number_format($inventory->quantity, 2) . " "
                    . rtrim($inventory->unit, 's') . "(s)."
            );
        }

        $inventory->update(['quantity' => $newQuantity]);

        $action = $validated['operation'] === 'add' ? 'agregada' : 'restada';

        return redirect()->route('inventory.index')
            ->with(
                'success',
                "Cantidad de \"{$inventory->name}\" ajustada: "
                    . number_format($validated['adjustment'], 2) . " {$inventory->unit} ({$action}). "
                    . "Nuevo stock: " . number_format($newQuantity, 2) . " {$inventory->unit}."
            );
    }

    public function destroy(Inventory $inventory)
    {
        $name = $inventory->name;
        $inventory->update(['active' => false]);
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Producto "' . $name . '" eliminado del inventario.');
    }
}
