<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function makeOrder(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
        'payment' => 'required|in:Transfer,QRIS,COD'
    ]);

    $product = Product::findOrFail($request->product_id);

    $order = Order::create([
        'product_id' => $request->product_id,
        'qty' => $request->quantity,
        'total_price' => $product->price * $request->quantity,
        'payment' => strtolower($request->payment), // biar sesuai enum
        'user_id' => auth()->id() ?? 1,
    ]);

    return redirect()->back()->with('success', 'Order placed successfully!');
}

    public function getOrders()
    {
        $orders = Order::with('product')->where('user_id', Auth::id())->get();
        return view('landing.orders', compact('orders'));
        
    }


}
