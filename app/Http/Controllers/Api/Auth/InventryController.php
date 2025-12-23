<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Product;;
use App\Models\Inventory;
use App\Models\PhoneModel;
use App\Http\Requests\InventoryValRequest;
use Illuminate\Http\Request;

class InventryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $models = PhoneModel::all();
        $products = Product::with('inventories')->get();
        $inventories = Inventory::with('product')->get();
        // return view('Inventories.index', compact('models', 'products', 'inventories'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'data' => [
                'models' => $models,
                'products' => $products,
                'inventories' => $inventories
            ],
            'message' => 'Inventory items retrieved successfully!'
        ], 200);
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InventoryValRequest $request)
    {
        $inventory = Inventory::create($request->validated());
        if ($inventory) {
            return response()->json([
                'success' => true,
                'code' => 201,
                'data' => $inventory,
                'message' => 'Inventory item created successfully!'
            ], 201);
        }
        return response()->json([
            'success' => false,
            'code' => 400,
            'message' => 'Failed to create inventory item.'
        ], 400);
            
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory) {
        $inventory = Inventory::find($inventory->id);
        if ($inventory) {
            return response()->json([
                'success' => true,
                'code' => 200,
                'data' => $inventory,
                'message' => 'Inventory item retrieved successfully!'
            ], 200);
        }
        return response()->json([
            'success' => false,
            'code' => 404,
            'message' => 'Inventory item not found!'
        ], 404);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(InventoryValRequest $request, Inventory $inventory)
    {
        $inventory = Inventory::findOrFail($inventory->id);
        if ($request->user()->role === 'USER') {
            return response()->json([
                'success' => false,
                'code' => 403,
                'message' => 'You are not allow to edit'
            ], 403);
        }
       
        $validated = $request->validate($request->updateRules($inventory));
        $inventory->update($validated);
        if ($inventory) {
            return response()->json([
                'success' => true,
                'code' => 200,
                'data' => $inventory,
                'message' => 'Inventory item updated successfully!'
            ], 200);
        }
        return response()->json([
            'success' => false,
            'code' => 400,
            'message' => 'Failed to update inventory item.'
        ], 400);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Inventory $inventory)
    {
        if ($request->user()->role === 'USER') {
            return response()->json([
                'success' => false,
                'code' => 403,
                'message' => 'You are not allow to delete'
            ], 403);
        }
        $inventory = Inventory::find($inventory->id);
        if (!$inventory) {
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Inventory item not found!'
            ], 404);
        }
        $inventory->delete();
        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Inventory item deleted successfully!'
        ], 200);
    }
}
