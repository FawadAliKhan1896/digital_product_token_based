<?php

namespace App\Services;
use App\Models\Product;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getStatus(int $stock){
        return $stock > 0 ? 'in_stock' : 'out_of_stock';
    }

    public function createProduct(array $data){

        $data['status'] = $this->getStatus($data['stock']);
        return Product::create($data);

    }

    public function updateProduct(array $data, Product $product){
        $data['status'] = $this->getStatus($data['stock']);
        if($data['bulk_add']){
            return $this->increaseStock($product, $data['bulk_add']);
        }
        if($data['bulk_reduce']){
            return $this->decreaseStock($product, $data['bulk_reduce']);
        }

        $product->update($data);

        return [
            'success' => true,
            'message' => 'Product updated successfully.',
            'product' => $product
        ];
    }

    public function increaseStock(Product $product, int $quantity){
        $product->stock += $quantity;
        $product->status = $product->stock > 0 ? 'in_stock' : 'out_of_stock';
        $product->save();

        return [
            'success' => true,
            'message' => 'Stock increased successfully.',
            'new_stock' => $product->stock
        ];
    }

    public function decreaseStock(Product $product, int $quantity){
        if($product->stock < $quantity){
            return [
                'success' => false,
                'message' => 'Insufficient stock to reduce by the specified quantity.',
                'current_stock' => $product->stock,
                'requested_reduction' => $quantity
            ];
        }else{
            $product->stock -= $quantity;
            $product->status = $product->stock > 0 ? 'in_stock' : 'out_of_stock';
            $product->save();
            return [
                'success' => true,
                'message' => 'Stock reduced successfully.',
                'new_stock' => $product->stock
            ];
        }
    }

}
