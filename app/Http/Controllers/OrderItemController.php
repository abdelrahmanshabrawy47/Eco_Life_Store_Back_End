<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\order_item;

class OrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderItems = order_item::all();
        return response()->json([
            'message' => 'Order items retrieved successfully',
            'data' => $orderItems
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'message' => 'Create order item form',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $orderItem = order_item::create($request->all());

        return response()->json([
            'message' => 'Order item created successfully',
            'data' => $orderItem
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $orderItem = order_item::find($id);

        if (!$orderItem) {
            return response()->json([
                'message' => 'Order item not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Order item retrieved successfully',
            'data' => $orderItem
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $orderItem = order_item::find($id);

        if (!$orderItem) {
            return response()->json([
                'message' => 'Order item not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Edit order item form',
            'data' => $orderItem
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $orderItem = order_item::find($id);

        if (!$orderItem) {
            return response()->json([
                'message' => 'Order item not found',
            ], 404);
        }

        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $orderItem->update($request->all());

        return response()->json([
            'message' => 'Order item updated successfully',
            'data' => $orderItem
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orderItem = order_item::find($id);

        if (!$orderItem) {
            return response()->json([
                'message' => 'Order item not found',
            ], 404);
        }

        $orderItem->delete();

        return response()->json([
            'message' => 'Order item deleted successfully',
        ], 200);
    }
}
