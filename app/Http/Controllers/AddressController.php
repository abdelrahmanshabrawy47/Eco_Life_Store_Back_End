<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = request()->user();
        $addresses = !$user->is_admin
            ? Address::where('user_id', $user->id)->get()
            : Address::all();
        return response()->json([
            'message' => 'Addresses retrieved successfully',
            'data' => $addresses
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'message' => 'Create address form',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->filled('phone')) {
            $phone = preg_replace('/\s+/', '', (string) $request->input('phone'));
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
            }
            $request->merge(['phone' => $phone]);
        }

        $validated = $request->validate([
            'recipient_name' => 'nullable|string|max:255',
            'phone' => 'nullable|regex:/^\d{1,10}$/|lte:2147483647',
            'city' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'is_default' => 'sometimes|boolean',
        ]);
        if (isset($validated['phone'])) {
            $validated['phone'] = (int) $validated['phone'];
        }
        $validated['user_id'] = $request->user()->id;

        $address = Address::create($validated);

        return response()->json([
            'message' => 'Address created successfully',
            'data' => $address
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Address not found'
            ], 404);
        }
        if (!request()->user()->is_admin && $address->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'message' => 'Address retrieved successfully',
            'data' => $address
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Address not found'
            ], 404);
        }
        if (!request()->user()->is_admin && $address->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'message' => 'Edit address form',
            'data' => $address
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Address not found'
            ], 404);
        }

        if (!$request->user()->is_admin && $address->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($request->filled('phone')) {
            $phone = preg_replace('/\s+/', '', (string) $request->input('phone'));
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
            }
            $request->merge(['phone' => $phone]);
        }

        $validated = $request->validate([
            'recipient_name' => 'nullable|string|max:255',
            'phone' => 'nullable|regex:/^\d{1,10}$/|lte:2147483647',
            'city' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'is_default' => 'sometimes|boolean',
        ]);
        if (isset($validated['phone'])) {
            $validated['phone'] = (int) $validated['phone'];
        }

        $address->update($validated);

        return response()->json([
            'message' => 'Address updated successfully',
            'data' => $address
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Address not found'
            ], 404);
        }
        if (!request()->user()->is_admin && $address->user_id !== request()->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $address->delete();

        return response()->json([
            'message' => 'Address deleted successfully'
        ], 200);
    }
}
