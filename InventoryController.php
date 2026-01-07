<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return Inventory::latest()->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'sku' => 'nullable|string|max:50|unique:inventory,sku',
            'category' => 'nullable|string|max:50',
            'quantity' => 'integer|min:0',
            'reorder_level' => 'integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'minimum_quantity' => 'integer|min:0',
            'maximum_quantity' => 'integer|min:0',
            'last_restocked' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'is_active' => 'boolean',
            'branch_id' => 'nullable|integer',
        ]);

        return Inventory::create($data);
    }

    public function show(Inventory $inventory)
    {
        return $inventory;
    }

    public function update(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:100',
            'sku' => 'sometimes|string|max:50|unique:inventory,sku,' . $inventory->id,
            'category' => 'nullable|string|max:50',
            'quantity' => 'integer|min:0',
            'reorder_level' => 'integer|min:0',
            'unit_price' => 'numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'minimum_quantity' => 'integer|min:0',
            'maximum_quantity' => 'integer|min:0',
            'last_restocked' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'is_active' => 'boolean',
            'branch_id' => 'nullable|integer',
        ]);

        $inventory->update($data);

        return $inventory;
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return response()->noContent();
    }
}