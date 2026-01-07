<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryTransactionController extends Controller
{
    public function index()
    {
        return InventoryTransaction::with('inventory')
            ->latest()
            ->paginate(15);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'inventory_id' => 'required|exists:inventory,id',
            'transaction_type' => 'required|in:in,out,adjust,transfer_in,transfer_out,return,damage',
            'quantity_change' => 'required|integer',
            'unit_price' => 'required|numeric|min:0',
            'related_order_id' => 'nullable|exists:orders,id',
            'reference_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $inventory = Inventory::findOrFail($data['inventory_id']);

        $newQuantity = $inventory->quantity + $data['quantity_change'];

        if ($newQuantity < 0) {
            return response()->json([
                'message' => 'الكمية غير كافية في المخزون'
            ], 422);
        }

        $inventory->update([
            'quantity' => $newQuantity
        ]);

        $data['new_quantity'] = $newQuantity;
        $data['total_value'] = $data['quantity_change'] * $data['unit_price'];
        $data['created_by'] = Auth::id();

        return InventoryTransaction::create($data);
    }

    public function show(InventoryTransaction $inventoryTransaction)
    {
        return $inventoryTransaction->load('inventory');
    }
}