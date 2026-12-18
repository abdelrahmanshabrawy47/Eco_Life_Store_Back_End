<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Address;
use App\Models\Cart_item;
use App\Models\Order_item;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Order::with('items');
        if (!request()->user()->is_admin) {
            $query->where('user_id', request()->user()->id);
        }
        $orders = $query->get();
        return response()->json([
            'message' => "Orders Retrieved Successfully",
            'data' => $orders
        ],200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'message' => 'create order form',
        
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'nullable|string|max:50',
        ]);

        try {
            $order = DB::transaction(function () use ($request, $validated) {
                $user = $request->user();

                $address = Address::where('id', $validated['address_id'])
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (!$address) {
                    throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                        403,
                        'Address does not belong to the authenticated user.'
                    );
                }

                $cartItems = Cart_item::where('user_id', $user->id)
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                        422,
                        'The cart is empty.'
                    );
                }

                $subtotal = 0;
                $lockedProducts = [];

                foreach ($cartItems as $cartItem) {
                    $product = Product::where('id', $cartItem->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                            422,
                            'A product in the cart no longer exists.'
                        );
                    }

                    if ($cartItem->quantity < 1) {
                        throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                            422,
                            'Cart quantities must be at least 1.'
                        );
                    }

                    if ($product->stock < $cartItem->quantity) {
                        throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                            422,
                            'Insufficient stock for product: ' . $product->name
                        );
                    }

                    $subtotal += (float) $product->price * $cartItem->quantity;
                    $lockedProducts[$product->id] = $product;
                }

                $shippingFee = 0;
                $discount = 0;
                $total = $subtotal - $discount + $shippingFee;

                $order = Order::create([
                    'user_id' => $user->id,
                    'address_id' => $address->id,
                    'order_number' => 'ORD-' . strtoupper(Str::random(12)),
                    'status' => 'pending',
                    'payment_method' => $validated['payment_method'] ?? null,
                    'payment_status' => 'unpaid',
                    'total_amount' => round($subtotal, 2),
                    'discount' => $discount,
                    'shipping_fee' => $shippingFee,
                    'total' => round($total, 2),
                    'placed_at' => now(),
                ]);

                foreach ($cartItems as $cartItem) {
                    $product = $lockedProducts[$cartItem->product_id];

                    Order_item::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $cartItem->quantity,
                        'unit_price' => $product->price,
                    ]);

                    $product->decrement('stock', $cartItem->quantity);
                }

                Cart_item::where('user_id', $user->id)->delete();

                return $order->load('items');
            });

            return response()->json([
                'message' => 'Order created successfully',
                'data' => $order,
            ], 201);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->getStatusCode());
        } catch (Throwable $exception) {
            report($exception);
            return response()->json([
                'message' => 'Checkout could not be completed.',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $order->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $order->load('items');

        return response()->json([
            'message' => 'Order retrieved successfully',
            'data' => $order
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $order->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'message' => 'Edit order form',
            'data' => $order
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }

        if (!$request->user()->is_admin && $order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'order_number' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'payment_method' => 'required|string|max:50',
            'payment_status' => 'required|string|max:50',
            'total_amount' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        $address = Address::findOrFail($validated['address_id']);
        if ($address->user_id !== $request->user()->id && !$request->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $order->update($validated);

        return response()->json([
            'message' => 'Order updated successfully',
            'data' => $order
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }
        if (!request()->user()->is_admin && $order->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully',
        ], 200);
    }
}
