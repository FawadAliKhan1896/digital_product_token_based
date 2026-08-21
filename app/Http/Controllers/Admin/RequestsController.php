<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductRequest;
use App\Models\ProductToken;
use App\Models\PurchaseToken;

class RequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requests = ProductRequest::all();
        $usedTokenIds = PurchaseToken::pluck('token_id');
        $productToken = ProductToken::where('used', 0)
        ->whereNotIn('id', $usedTokenIds)->get();
        return view('admin.requests.index', compact('requests', 'productToken'));
    }

    public function approveRequest(ProductRequest $id)
    {
        $request = $id;
        if($request->assigned == 0){
            $request->assigned = 1;
            $request->save();
        }else{
            throw new \Exception("Already Approved");
        }
    }

    public function assignRequest(Request $request)
    {
        $validate = $request->validate([
            'token_id' => 'required|integer|exists:product_tokens,id',
            'user_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id'
        ]);

        $verifyToken = PurchaseToken::where('product_id', $validate['product_id'])
        ->where('user_id', $validate['user_id'])->first();

        if($verifyToken){
            throw new \Exception("Already Assigned");
        }else{
            $validate['status'] = 1;
            $purchaseToken = PurchaseToken::create($validate);
        }


        return redirect()->route('admin.requests.index')->with('success', 'Token Assigned Successfully');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
