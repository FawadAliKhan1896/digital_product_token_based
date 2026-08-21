<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductToken;
use App\Models\User;
use App\Models\PurchaseToken;
use App\Models\ProductRequest;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $totalUsers = User::count();
        $totalProdcucts = $products->count();
        $totalCategories = $products->groupBy('category_id')->count();
        $soldProducts = ProductToken::where('used', 1)->count();
        return view('home', compact('products', 'totalProdcucts', 'totalCategories', 'totalUsers', 'soldProducts'));
    }

    public function dashboard(){
        $user_id = Auth::user()->id;
        $products = Product::all();
        $userProducts = Product::
        $requests = ProductRequest::with('user', 'product')->get();
        $purchased = PurchaseToken::where('user_id', $user_id)->get();
        $usedTokens = ProductToken::with('product')->where('product_id', $user_id)->where('used', 1)->get();
        dd($usedTokens);
        $totalProducts = PurchaseToken::where('user_id', $user_id)->count();
        $totalRequest = ProductRequest::where('user_id', $user_id)->count();
        return view('users.dashboard', compact('products', 'requests', 'purchased', 'totalProducts', 'totalRequest', 'usedTokens'));
    }

    public function requestToken(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);
        
        ProductRequest::create([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Token request submitted successfully.');
    }
}
