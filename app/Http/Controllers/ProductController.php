<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::latest()->get();

        return response()->json([
            'message' => 'ok',
            'data' => $product,
        ], 200);
    }

    public function show(int $id)
    {
        $data = Product::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Product is not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Product get by id successfully',
            'data' => $data,
        ], 200);
    }

    public function store(AddProductRequest $request)
    {
        $product = DB::transaction(function () use ($request) {

            if ($request->stock < 0) {
                return response()->json([
                    'Message' => 'Stock is invalid.',
                ], 400);
            }

            if ($request->price < 0) {
                return response()->json([
                    'Message' => 'Stock is invalid.',
                ], 400);
            }

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'stock' => $request->stock,
                'price' => $request->price,
                'picture' => '',
            ]);

            if ($request->hasFile('picture')) {
                $file = $request->file('picture');
                $path = Storage::disk('public')->put('product-picture', $file);
                $product->update(['picture' => $path]);
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product,
        ], 201);
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        $product = DB::transaction(function () use ($request, $id) {
            $product = Product::findOrFail($id);

            if (!$product) {
                return response()->json([
                    'message' => 'Product is not found.'
                ]);
            }

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            if ($request->hasFile('picture')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $file = $request->file('picture');
                $path = Storage::disk('public')->put('product-picture', $file);
                $product->update(['picture' => $path]);
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product,
        ], 200);
    }

    public function destroy(int $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product is not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully',
        ], 200);
    }
}
