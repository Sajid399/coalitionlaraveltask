<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditProductRequest;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Product;

class ProductController extends Controller
{
    protected $filePath = 'products.json';
    public function index()
    {
        return view('product');
    }
    public function store(ProductRequest $request)
    {
        $products = $this->readProducts();

        // Add unique ID
        $newProduct = $request->only(['name', 'price', 'description']);
        $newProduct['id'] = (string) Str::uuid();

        $products[] = $newProduct;

        $this->writeProducts($products);

        return response()->json(['status' => 'success', 'message' => 'Product added!', 'product' => $newProduct]);
    }
    public function get()
    {
        try {
            $products = $this->readProducts();
            return response()->json(['status' => 'success', 'message' => 'Products fetched!', 'allProduct' => $products]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong!',
                'error' => $th->getMessage()
            ], 500);
        }
    }
    public function edit(EditProductRequest $request)
    {
        try {
            $products = $this->readProducts();

            $updated = false;
            foreach ($products as &$product) {
                if ($product['id'] === $request->id) {
                    $product['name'] = $request->name;
                    $product['price'] = $request->price;
                    $product['description'] = $request->description;
                    $updated = true;
                    break;
                }
            }

            if (!$updated) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Product not found!'
                ], 404);
            }

            $this->writeProducts($products);

            return response()->json(['status' => 'success', 'message' => 'Product updated!', 'product' => $request->all()]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong!',
                'error' => $th->getMessage()
            ], 500);
        }
    }
    private function readProducts()
    {
        if (!Storage::exists($this->filePath)) {
            Storage::put($this->filePath, json_encode([]));
        }

        return json_decode(Storage::get($this->filePath), true);
    }

    private function writeProducts(array $products)
    {
        Storage::put($this->filePath, json_encode($products, JSON_PRETTY_PRINT));
    }
}
