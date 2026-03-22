<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $service) {}

    public function index(): JsonResponse
    {
        return response()->json($this->service->paginate());
    }

    public function store(ProductRequest $request): JsonResponse
    {
        try {
            $product = $this->service->store($request->validated());

            return response()->json([
                'message' => 'Product created successfully.',
                'product' => $product,
            ], 201);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to create product.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($this->service->findWithRelations($product));
    }

    public function update(UpdateProductRequest  $request, Product $product): JsonResponse
    {
        try {
            $updated = $this->service->update($product, $request->validated());

            return response()->json([
                'message' => 'Product updated successfully.',
                'product' => $updated,
            ]);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to update product.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Product $product): JsonResponse
    {
        try {
            $this->service->destroy($product);

            return response()->json(['message' => 'Product deleted successfully.']);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete product.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
