@extends('layouts.app')

@section('title', 'Order Successful - Fresh Mart')

@section('content')
<style>
    .success-section {
        padding: 4rem 0;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .success-container {
        background: var(--white);
        padding: 3rem;
        border-radius: 20px;
        box-shadow: var(--shadow-lg);
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }

    .success-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        animation: scaleIn 0.5s ease;
    }

    .success-icon i {
        font-size: 4rem;
        color: var(--white);
    }

    .success-container h1 {
        font-size: 2.5rem;
        color: var(--text-dark);
        margin-bottom: 1rem;
        animation: fadeInUp 0.6s ease;
    }

    .success-container p {
        font-size: 1.2rem;
        color: var(--text-light);
        margin-bottom: 2rem;
        animation: fadeInUp 0.8s ease;
    }

    .order-details {
        background: var(--bg-light);
        padding: 2rem;
        border-radius: 15px;
        margin: 2rem 0;
        text-align: left;
        animation: fadeInUp 1s ease;
    }

    .order-details h2 {
        font-size: 1.5rem;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        text-align: center;
        border-bottom: 2px solid var(--primary-color);
        padding-bottom: 1rem;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: var(--text-dark);
    }

    .detail-value {
        color: var(--text-light);
    }

    .order-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .total-amount {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        animation: fadeInUp 1.2s ease;
    }

    .btn {
        padding: 1rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: var(--primary-color);
        color: var(--white);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-secondary {
        background: var(--white);
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
    }

    .btn-secondary:hover {
        background: var(--primary-color);
        color: var(--white);
    }

    .info-box {
        background: #dbeafe;
        border-left: 4px solid #3b82f6;
        padding: 1.5rem;
        border-radius: 10px;
        margin-top: 2rem;
        text-align: left;
        animation: fadeInUp 1.4s ease;
    }

    .info-box i {
        color: #3b82f6;
        margin-right: 0.5rem;
    }

    .info-box p {
        margin: 0.5rem 0;
        font-size: 1rem;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .success-container {
            padding: 2rem 1.5rem;
        }

        .success-container h1 {
            font-size: 2rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="success-section">
    <div class="container">
        <div class="success-container">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>

            <h1>🎉 Order Placed Successfully!</h1>
            <p>Thank you for your order. We've received your order and will start processing it soon.</p>

            <div class="order-details">
                <h2><i class="fas fa-receipt"></i> Order Details</h2>

                <div class="detail-row">
                    <span class="detail-label">Order Number:</span>
                    <span class="order-number">{{ $order->order_number }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Customer Name:</span>
                    <span class="detail-value">{{ $order->customer_name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">{{ $order->customer_email }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">{{ $order->customer_phone }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Delivery Address:</span>
                    <span class="detail-value">{{ $order->shipping_address }}, {{ $order->city }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Subtotal:</span>
                    <span class="detail-value">Rs. {{ number_format($order->subtotal, 0) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Delivery Charges:</span>
                    <span class="detail-value">Rs. {{ number_format($order->delivery_charges, 0) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="total-amount">Rs. {{ number_format($order->total, 0) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Order Status:</span>
                    <span class="detail-value" style="color: var(--secondary-color); font-weight: 600;">
                        <i class="fas fa-clock"></i> {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> <strong>What's Next?</strong></p>
                <p>✓ You will receive an order confirmation email shortly</p>
                <p>✓ We'll notify you when your order is out for delivery</p>
                <p>✓ Expected delivery time: 1-2 business days</p>
                <p>✓ Payment will be collected upon delivery (Cash on Delivery)</p>
            </div>

            <div class="action-buttons">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> Back to Home
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
