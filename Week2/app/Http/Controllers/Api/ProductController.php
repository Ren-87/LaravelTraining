<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by minimum price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter by maximum price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');

        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $products = $query->paginate(10);

        return ProductResource::collection($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'category_id' => ['required', 'exists:categories,id'],
        'name' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'price' => ['required', 'numeric', 'min:0'],
    ]);

    $product = Product::create($validated);

    return new ProductResource($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return response()->json([
                'message' => 'Product not found',
                ], 404);
                }

        return new ProductResource($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $product = Product::find($id);

    if (! $product) {
        throw new \App\Exceptions\ApiException('Product not found');
    }

    $validated = $request->validate([
        'category_id' => ['sometimes', 'exists:categories,id'],
        'name' => ['sometimes', 'string', 'max:255'],
        'description' => ['sometimes', 'string'],
        'price' => ['sometimes', 'numeric', 'min:0'],
    ]);

    $product->update($validated);

    return new ProductResource($product->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $product = Product::find($id);

    if (! $product) {
        throw new \App\Exceptions\ApiException('Product not found');
    }

    $product->delete();

    return response()->json([
        'message' => 'Product deleted successfully',
    ]);
    }

    /**
     * Fetch products from an external API.
     */
    public function externalProducts()
    {
        try {
            $response = Http::timeout(5)
                ->get('https://fakestoreapi.com/products');

            // 200 - Successful response
            if ($response->successful()) {
                return response()->json([
                    'message' => 'Products fetched successfully',
                    'data' => $response->json(),
                ], 200);
            }

            // 404 - Not found
            if ($response->status() === 404) {
                return response()->json([
                    'message' => 'External API not found',
                ], 404);
            }

            // 500, 502, 503, etc. - Server error
            if ($response->serverError()) {
                return response()->json([
                    'message' => 'External server error',
                ], 502);
            }

            // Other errors
            return response()->json([
                'message' => 'External API request failed',
                'status' => $response->status(),
            ], $response->status());

        } catch (ConnectionException $e) {
            // Timeout or connection failure
            return response()->json([
                'message' => 'External API request timed out or connection failed',
            ], 504);
        }
    }
}