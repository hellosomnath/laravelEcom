<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->paginate(6);
        return view('frontend.shop', ['products' => $products]);
    }

    public function productDetails(Product $product)
    {
        return view('frontend.product_details', ['product' => $product]);
    }

    public function add_to_cart(Request $request)
    {
        $product = Product::find($request->product_id);

        $cartItem = Cart::add([
            'id'    => $product->id,
            'name'  => $product->product_name,
            'qty'   => $request->qty,
            'price' => $product->product_price,
        ]);

        Cart::associate($cartItem->rowId, 'App\Models\Product');

        flash()->success('Item added to cart');
        
        return redirect('cart');
    }

    public function cart()
    {
        return view('frontend.cart');
    }

    public function cart_delete($id)
    {
        Cart::remove($id);
        flash()->info('Item removed from cart');
        return redirect('cart');
    }

    public function cart_incr($id, $qty)
    {
        Cart::update($id, $qty+1);
        flash()->info('Cart updated');
        return back();
    }

    public function cart_decr($id, $qty)
    {
        Cart::update($id, $qty-1);
        flash()->info('Cart updated');
        return back();
    }

    public function checkout()
    {
        return view('frontend.checkout');
    }
}
