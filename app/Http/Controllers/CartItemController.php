<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart_item;
use App\Models\Product;

class CartItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Cart_item::query();
        if (!request()->user()->is_admin) {
            $query->where('user_id', request()->user()->id);
        }
        $cartItems = $query->get();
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
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $validated['user_id'] = $request->user()->id;

        $cartItem = Cart_item::create($validated);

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
        $cartItem = Cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $cartItem->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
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
        $cartItem = Cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $cartItem->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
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
        $cartItem = Cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }

        if (!$request->user()->is_admin && $cartItem->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'product_id' => 'sometimes|exists:products,id',
            'quantity' => 'sometimes|integer|min:1',
        ]);

        if (isset($validated['product_id'])) {
            $productId = $validated['product_id'];
        } else {
            $productId = $cartItem->product_id;
        }

        $product = Product::find($productId);

        if (isset($validated['quantity'])) {
            if ($product && $validated['quantity'] > $product->stock) {
                return response()->json([
                    'message' => 'The requested quantity exceeds available stock.',
                ], 422);
            }
        }

        $cartItem->update($validated);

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
        $cartItem = Cart_item::find($id);

        if (!$cartItem) {
            return response()->json([
                'message' => 'Cart item not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $cartItem->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $cartItem->delete();

        return response()->json([
            'message' => 'Cart item deleted successfully',
        ], 200);
    }
}
