<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    private function getSessionId()
    {
        return session('cart_session');
    }

    public function index()
    {
        $sessionId = $this->getSessionId();
        
        // Load product with category relationship
        $cartItems = Cart::where('session_id', $sessionId)
                        ->with(['product.category'])  // ← Changed this line
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        $deliveryCharges = 200; // Fixed delivery charges
        $total = $subtotal + $deliveryCharges;

        return view('checkout.index', compact('cartItems', 'subtotal', 'deliveryCharges', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10'
        ]);

        $sessionId = $this->getSessionId();
        
        // Load product relationship
        $cartItems = Cart::where('session_id', $sessionId)
                        ->with('product')  // ← Added this
                        ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $subtotal = $cartItems->sum(function($item) {
            return $item->quantity * $item->price;
        });

        $deliveryCharges = 200;
        $total = $subtotal + $deliveryCharges;

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'subtotal' => $subtotal,
            'delivery_charges' => $deliveryCharges,
            'total' => $total,
            'notes' => $request->notes
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->quantity * $item->price
            ]);
        }

        // Clear cart
        Cart::where('session_id', $sessionId)->delete();
        session()->forget('cart_session');

        return redirect()->route('order.success', $order->order_number);
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return view('checkout.success', compact('order'));
    }
}
