<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cart_item;

class CartItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cartItems = cart_item::all();
        return response()->json([
            'message' => 'Cart items retrieved successfully',
            'data' => $cartItems
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'message' => 'Create cart item form',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = cart_item::create($request->all());

        return response()->json([
            'message' => 'Cart item created successfully',
            'data' => $cartItem
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cartItem = cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Cart item retrieved successfully',
            'data' => $cartItem
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cartItem = cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Edit cart item form',
            'data' => $cartItem
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cartItem = cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update($request->all());

        return response()->json([
            'message' => 'Cart item updated successfully',
            'data' => $cartItem
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cartItem = cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'message' => 'Cart item deleted successfully',
        ], 200);
    }
}
