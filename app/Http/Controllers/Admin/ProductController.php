<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;
use App\Models\ProductToken;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct(
        private ProductService $productService
    ){}

    public function index(Request $request)
    {
        $search = $request->input('search');
        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $this->productService->createProduct($validate);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'bulk_add' => 'nullable|integer|min:0',
            'bulk_reduce' => 'nullable|integer|min:0',
        ]);

        $product = Product::findOrFail($id);
        $result = $this->productService->updateProduct($validate, $product);
        if(!$result['success']){
            return redirect()->route('admin.products.edit', $product->id)->with('error', $result['message']);
        }
        return redirect()->route('admin.products.index')->with('success', $result['message']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function generateToken(Product $product)
    {
        if($product->stock < 1){
            return back()->with('error', 'Product is out of stock');
        }

        $token = ProductToken::create([
            'product_id' => $product->id,
            'token' => Str::random(48),
        ]);

        $url = route('product.token', $token->token);

        return back()->with('success', 'Token Generated Successfully' . $url);
    }

    public function showToken(string $token){
        $productToken = ProductToken::where('token', $token)->with('product')->firstOrFail();
        $product = $productToken->product;

        if($productToken->used != 0){
            return view('admin.products.token-used', compact('productToken', 'product'))->with('error', 'Token has already been used.');
        }
        return view('admin.products.token', compact('productToken', 'product'));
    }

    public function confirmToken(string $token){
        $productToken = ProductToken::where('token', $token)->with('product')->firstOrFail();
        if($productToken->used){
            return [
                'success' => false,
                'message' => 'Token has already been used.',
            ];
        }

        $product = $productToken->product;
        
        $result = $this->productService->decreaseStock($product, 1);

        if(!$result['success']){
            return back()->with('error', $result['message']);
        }

        $productToken->update([
            'used' => true,
        ]);

        return view('admin.products.token-success', [
            'product' => $product,
        ]);
    }

    public function logToken(Product $product){
        $productTokens = ProductToken::where('product_id', $product->id)->get();
        return view('admin.products.token-log', compact('productTokens', 'product'));
    }
}

