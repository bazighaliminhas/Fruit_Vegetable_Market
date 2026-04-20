<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Get or create session ID
    private function getSessionId()
    {
        if (!session()->has('cart_session')) {
            session(['cart_session' => uniqid('cart_', true)]);
        }
        return session('cart_session');
    }

    // Display cart
    public function index()
    {
        try {
            $sessionId = $this->getSessionId();
            
            // Load cart items with relationships
            $cartItems = Cart::where('session_id', $sessionId)
                            ->with(['product.category'])
                            ->get();
            
            // Calculate totals
            $subtotal = 0;
            foreach ($cartItems as $item) {
                if ($item->product) {
                    $subtotal += $item->quantity * $item->price;
                }
            }

            // Delivery charges
            $deliveryCharges = $subtotal > 0 ? 200 : 0;
            $total = $subtotal + $deliveryCharges;

            return view('cart.index', compact('cartItems', 'subtotal', 'deliveryCharges', 'total'));
            
        } catch (\Exception $e) {
            \Log::error('Cart Index Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading cart: ' . $e->getMessage());
        }
    }

    // Add product to cart
    public function add(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1|max:99'
            ]);

            $product = Product::findOrFail($request->product_id);
            $sessionId = $this->getSessionId();

            // Check if product already in cart
            $cartItem = Cart::where('session_id', $sessionId)
                           ->where('product_id', $product->id)
                           ->first();

            if ($cartItem) {
                // Update existing item
                $cartItem->quantity += $request->quantity;
                $cartItem->save();
                
                return redirect()->back()->with('success', 'Product quantity updated in cart!');
            } else {
                // Add new item
                Cart::create([
                    'session_id' => $sessionId,
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'price' => $product->price
                ]);
                
                return redirect()->back()->with('success', 'Product added to cart successfully!');
            }
            
        } catch (\Exception $e) {
            \Log::error('Cart Add Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error adding to cart: ' . $e->getMessage());
        }
    }

    // Update cart item quantity
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'quantity' => 'required|integer|min:1|max:99'
            ]);

            $sessionId = $this->getSessionId();
            
            $cartItem = Cart::where('id', $id)
                           ->where('session_id', $sessionId)
                           ->firstOrFail();
            
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return redirect()->back()->with('success', 'Cart updated successfully!');
            
        } catch (\Exception $e) {
            \Log::error('Cart Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating cart: ' . $e->getMessage());
        }
    }

    // Remove item from cart
    public function remove($id)
    {
        try {
            $sessionId = $this->getSessionId();
            
            $deleted = Cart::where('id', $id)
                          ->where('session_id', $sessionId)
                          ->delete();
            
            if ($deleted) {
                return redirect()->back()->with('success', 'Item removed from cart!');
            } else {
                return redirect()->back()->with('error', 'Item not found in cart!');
            }
            
        } catch (\Exception $e) {
            \Log::error('Cart Remove Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error removing item: ' . $e->getMessage());
        }
    }

    // Clear entire cart
    public function clear()
    {
        try {
            $sessionId = $this->getSessionId();
            Cart::where('session_id', $sessionId)->delete();
            
            return redirect()->back()->with('success', 'Cart cleared successfully!');
            
        } catch (\Exception $e) {
            \Log::error('Cart Clear Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error clearing cart: ' . $e->getMessage());
        }
    }
}
