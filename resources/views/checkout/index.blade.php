@extends('layouts.app')

@section('title', 'Checkout - Fresh Mart')

@section('content')
<style>
    .checkout-section {
        padding: 3rem 0;
    }

    .page-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 3rem;
        color: var(--text-dark);
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
    }

    .checkout-form {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .checkout-form h2 {
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 1rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary-color);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .order-summary {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .order-summary h2 {
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 1rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .order-item-details {
        flex: 1;
    }

    .order-item-name {
        font-weight: 600;
        color: var(--text-dark);
    }

    .order-item-qty {
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .order-item-price {
        font-weight: 600;
        color: var(--primary-color);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .summary-row.total {
        border-bottom: none;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-top: 1rem;
    }

    .place-order-btn {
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
    }

    .place-order-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .error-message {
        color: #ef4444;
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    @media (max-width: 768px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .order-summary {
            position: static;
        }
    }
</style>

<div class="checkout-section">
    <div class="container">
        <h1 class="page-title">
            <i class="fas fa-credit-card"></i> Checkout
        </h1>

        <div class="checkout-container">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <h2><i class="fas fa-user"></i> Shipping Information</h2>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" 
                               value="{{ old('customer_name') }}" required>
                        @error('customer_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_email">Email Address *</label>
                            <input type="email" id="customer_email" name="customer_email" 
                                   value="{{ old('customer_email') }}" required>
                            @error('customer_email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="customer_phone">Phone Number *</label>
                            <input type="tel" id="customer_phone" name="customer_phone" 
                                   value="{{ old('customer_phone') }}" required>
                            @error('customer_phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="shipping_address">Complete Address *</label>
                        <textarea id="shipping_address" name="shipping_address" 
                                  required>{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" 
                                   value="{{ old('city') }}" required>
                            @error('city')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input type="text" id="postal_code" name="postal_code" 
                                   value="{{ old('postal_code') }}">
                            @error('postal_code')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Order Notes (Optional)</label>
                        <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="place-order-btn">
                        <i class="fas fa-check-circle"></i> Place Order
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <h2><i class="fas fa-receipt"></i> Order Summary</h2>

                @foreach($cartItems as $item)
                <div class="order-item">
                    <div class="order-item-details">
                        <div class="order-item-name">{{ $item->product->name }}</div>
                        <div class="order-item-qty">Qty: {{ $item->quantity }} × Rs. {{ number_format($item->price, 0) }}</div>
                    </div>
                    <div class="order-item-price">
                        Rs. {{ number_format($item->quantity * $item->price, 0) }}
                    </div>
                </div>
                @endforeach

                <div class="summary-row">
                    <span>Subtotal:</span>
                    <strong>Rs. {{ number_format($subtotal, 0) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Delivery Charges:</span>
                    <strong>Rs. {{ number_format($deliveryCharges, 0) }}</strong>
                </div>

                <div class="summary-row total">
                    <span>Total Amount:</span>
                    <span>Rs. {{ number_format($total, 0) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
