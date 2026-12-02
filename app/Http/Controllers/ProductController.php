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

    public function show(Product $product)  {
        $data = Product::find($product);

        if (!$data) {
            return response()->json([
                'message' => 'Product is not found'
            ], 404);
        }

        response()->json([
            'message' => 'Product get by id successfully',
            'data' => $product
        ], 200);
    }


    public function store(AddProductRequest $request)
    {
        $product = DB::transaction(function () use ($request) {

            if ($request->stock < 0) {
                return response()->json([
                    'Message' => 'Stock is invalid.'
                ], 400);
            }

            if ($request->price  < 0) {
                return response()->json([
                    'Message' => 'Stock is invalid.'
                ], 400);
            }

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'stock' => $request->stock,
                'price' => $request->price,
            ]);

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('product-picture', 'public');

                $product->update(['picture' => $path]);
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    public function update(UpdateProductRequest $request, string $id)
    {
        $product  = DB::transaction(function () use ($request, $id) {
            $product = Product::findOrFail($id);

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock
            ]);

            if ($request->hasFile('image')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $path = $request->file('image')->store('product-picture', 'public');

                $product->update(['image' => $path]);
            }

            return $product;
        });

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);
    }

    public function destroy(Product $product) {
        {
            $product->delete();

            return response()->json([
                'message' => 'Product deleted successfully',
                'data' => 'ok'
            ], 200);
        }
    }
}
