<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PropertyController extends Controller
{
    // Public
    public function index()
    {
        return response()->json(Property::with('seller:id,name,email')->get());
    }

    public function show($id)
    {
        $property = Property::with('seller:id,name,email')->findOrFail($id);
        return response()->json($property);
    }

    // Seller
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string',
            'property_type' => 'required|in:House,Condo,Lot',
            'bedrooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'lot_size' => 'nullable|numeric',
            'image_url' => 'nullable|string'
        ]);

        $property = $request->user()->properties()->create($validated);

        return response()->json(['message' => 'Property created', 'property' => $property], 201);
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        Gate::authorize('modify', $property);

        $property->update($request->all());

        return response()->json(['message' => 'Property updated', 'property' => $property]);
    }

    public function destroy(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        Gate::authorize('modify', $property);
        $property->delete();

        return response()->json(['message' => 'Property deleted']);
    }

    public function markSold(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        Gate::authorize('modify', $property);

        $property->update(['status' => 'Sold']);

        // Optional: Cancel all pending reservations automatically
        $property->reservations()->where('status', 'Pending')->update(['status' => 'Cancelled']);

        return response()->json(['message' => 'Property marked as sold', 'property' => $property]);
    }
}
