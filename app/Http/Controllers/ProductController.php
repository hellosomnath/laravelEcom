<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->paginate(5);
        return view('admin.products.list', ['products' => $products]);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name'  => 'required|min:5|max:255',
            'product_desc'  => 'required|min:20|max:255',
            'product_price' => 'required|numeric',
            'product_image' => 'mimes:png,jpeg',
        ]);

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('products', 'product_image');
        }

        $product = Product::create($data);
        session()->flash('status', 'Product created successfully');
        return redirect('admin/manage-products');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', ['product' => $product]);
    }



    public function update(Product $product, Request $request)
    {
        $data = $request->validate([
            'product_name'  => 'required|min:10|max:255',
            'product_desc'  => 'required|min:20|max:255',
            'product_price' => 'required|numeric',
            'product_image' => 'mimes:png,jpeg',
        ]);

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('products', 'product_image');
            if ($product->product_image) {
                unlink($product->product_image);
            }
        }

        $product->update($data);
        session()->flash('status', 'Product updated successfully');
        return redirect('admin/manage-products');
    }

    public function delete(Product $product)
    {
        $product->delete();
        session()->flash('status', 'Product deleted successfully');
        return redirect('admin/manage-products');
    }
}
