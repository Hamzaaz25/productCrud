<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private string $filePath =  "C:\Users\DELL\Desktop\product.json";

    /**
     * Get all products from the JSON file.
     *
     * @return array
     */
    private function getProducts()
    {
        if (!file_exists($this->filePath)) {
            return ["Not found"];
        }

        return json_decode(file_get_contents($this->filePath), true) ?? [];
    }

    private function saveProducts(array $products)
    {
        file_put_contents(
            $this->filePath,
            json_encode($products, JSON_PRETTY_PRINT)
        );
    }

    // GET /products
    public function index()
    {
        return response()->json($this->getProducts());
    }

    // GET /products/{id}
    public function show(string $id)
    {
        $products = $this->getProducts();

        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }

        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    // POST /products
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'brand' => 'required|string'
        ]);

        $products = $this->getProducts();

        $newProduct = [
            'id' => empty($products)
                ? 1
                : max(array_column($products, 'id')) + 1,
            ...$validated
        ];

        $products[] = $newProduct;

        $this->saveProducts($products);

        return response()->json($newProduct, 201);
    }

    // PUT /products/{id}
    public function update(Request $request, string $id)
    {
        $products = $this->getProducts();

        foreach ($products as &$product) {
            if ($product['id'] == $id) {

                $validated = $request->validate([
                    'name' => 'sometimes|required|string',
                    'description' => 'sometimes|required|string',
                    'price' => 'sometimes|required|numeric|min:0',
                    'brand' => 'sometimes|required|string'
                ]);

                $product = array_merge($product, $validated);

                $this->saveProducts($products);

                return response()->json($product);
            }
        }

        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }

    // DELETE /products/{id}
    public function destroy(string $id)
    {
        $products = $this->getProducts();

        $filteredProducts = array_filter(
            $products,
            fn($product) => $product['id'] != $id
        );

        if (count($filteredProducts) === count($products)) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $this->saveProducts(array_values($filteredProducts));

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }
}
