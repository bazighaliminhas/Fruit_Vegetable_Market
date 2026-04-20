@extends('layouts.app')

@section('title', 'Shopping Cart - Fresh Mart')

@section('content')
<style>
    .cart-section {
        padding: 3rem 0;
        min-height: 60vh;
    }

    .page-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 3rem;
        color: var(--text-dark);
    }

    .page-title i {
        color: var(--primary-color);
    }

    .cart-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
    }

    .cart-items {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .cart-item {
        display: grid;
        grid-template-columns: 120px 1fr auto;
        gap: 1.5rem;
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        align-items: center;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-details h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
        font-weight: 600;
    }

    .item-price {
        font-size: 1.1rem;
        color: var(--primary-color);
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .item-category {
        display: inline-block;
        font-size: 0.85rem;
        color: var(--white);
        background: var(--primary-color);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .item-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        align-items: flex-end;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        border: 2px solid var(--primary-color);
        border-radius: 50px;
        overflow: hidden;
        background: var(--white);
    }

    .quantity-control button {
        background: var(--primary-color);
        color: var(--white);
        border: none;
        padding: 0.6rem 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .quantity-control button:hover {
        background: var(--primary-dark);
    }

    .quantity-control input {
        border: none;
        width: 70px;
        text-align: center;
        font-weight: 600;
        padding: 0.6rem;
        font-size: 1rem;
    }

    .item-total {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .remove-btn {
        background: #ef4444;
        color: var(--white);
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .remove-btn:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .cart-summary {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .cart-summary h2 {
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 1rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 1.1rem;
    }

    .summary-row.total {
        border-bottom: none;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-top: 1rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--primary-color);
    }

    .checkout-btn {
        width: 100%;
        padding: 1.2rem;
        background: var(--primary-color);
        color: var(--white);
        border: none;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 1.5rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .checkout-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .clear-cart-btn {
        width: 100%;
        padding: 0.9rem;
        background: #ef4444;
        color: var(--white);
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .clear-cart-btn:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    .empty-cart {
        text-align: center;
        padding: 5rem 2rem;
        background: var(--white);
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .empty-cart i {
        font-size: 6rem;
        color: var(--text-light);
        margin-bottom: 1.5rem;
    }

    .empty-cart h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: var(--text-dark);
    }

    .empty-cart p {
        color: var(--text-light);
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .btn {
        padding: 1rem 2rem;
        background: var(--primary-color);
        color: var(--white);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .cart-container {
            grid-template-columns: 1fr;
        }

        .cart-item {
            grid-template-columns: 100px 1fr;
            gap: 1rem;
        }

        .item-image {
            width: 100px;
            height: 100px;
        }

        .item-actions {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }

        .cart-summary {
            position: static;
        }

        .page-title {
            font-size: 2rem;
        }
    }
</style>

<div class="cart-section">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-shopping-cart"></i> Your Shopping Cart
        </h1>

        @if($cartItems->count() > 0)
        <div class="cart-container">
            <!-- Cart Items -->
            <div class="cart-items">
                @foreach($cartItems as $item)
                <div class="cart-item">
                    <div class="item-image">
                        @if($item->product && $item->product->image)
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" loading="lazy">
                        @else
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white;">
                                🛒
                            </div>
                        @endif
                    </div>

                    <div class="item-details">
                        @if($item->product && $item->product->category)
                            <span class="item-category">{{ $item->product->category->name }}</span>
                        @endif
                        
                        <h3>{{ $item->product ? $item->product->name : 'Product' }}</h3>
                        
                        <div class="item-price">
                            Rs. {{ number_format($item->price, 0) }}
                            @if($item->product)
                                <span style="font-size: 0.9rem; color: var(--text-light);">/ {{ $item->product->unit }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="item-actions">
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="quantity-form">
                            @csrf
                            @method('PATCH')
                            <div class="quantity-control">
                                <button type="button" onclick="updateQuantity({{ $item->id }}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" name="quantity" id="qty-{{ $item->id }}" value="{{ $item->quantity }}" min="1" readonly>
                                <button type="button" onclick="updateQuantity({{ $item->id }}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </form>

                        <div class="item-total">
                            Rs. {{ number_format($item->quantity * $item->price, 0) }}
                        </div>

                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item from cart?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="remove-btn">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2><i class="fas fa-receipt"></i> Order Summary</h2>
                
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <strong>Rs. {{ number_format($subtotal, 0) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Delivery Charges:</span>
                    <strong>Rs. {{ number_format($deliveryCharges, 0) }}</strong>
                </div>

                <div class="summary-row total">
                    <span>Total:</span>
                    <span>Rs. {{ number_format($total, 0) }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="checkout-btn">
                    <i class="fas fa-lock"></i> Proceed to Checkout
                </a>

                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear your entire cart?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="clear-cart-btn">
                        <i class="fas fa-trash-alt"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Add some fresh fruits and vegetables to get started!</p>
            <a href="{{ route('products.index') }}" class="btn">
                <i class="fas fa-shopping-bag"></i> Start Shopping
            </a>
        </div>
        @endif
    </div>
</div>

<script>
    function updateQuantity(itemId, change) {
        const input = document.getElementById('qty-' + itemId);
        let currentValue = parseInt(input.value);
        let newValue = currentValue + change;
        
        if (newValue >= 1 && newValue <= 99) {
            input.value = newValue;
            
            // Submit the form
            const form = input.closest('form');
            form.submit();
        }
    }
</script>
@endsection
