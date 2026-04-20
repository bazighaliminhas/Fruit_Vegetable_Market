@extends('layouts.app')

@section('title', $product->name . ' - Fresh Mart')

@section('content')
<style>
    .product-detail-section {
        padding: 3rem 0;
    }

    .product-detail-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow-lg);
    }

    .product-image-large {
        width: 100%;
        height: 500px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10rem;
        color: var(--white);
    }

    .product-info h1 {
        font-size: 2.5rem;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .product-category-badge {
        display: inline-block;
        background: var(--primary-color);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .product-price-large {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
        margin: 1.5rem 0;
    }

    .product-price-large span {
        font-size: 1.5rem;
        color: var(--text-light);
    }

    .product-description {
        color: var(--text-light);
        line-height: 1.8;
        margin: 1.5rem 0;
        font-size: 1.1rem;
    }

    .product-meta {
        display: flex;
        gap: 2rem;
        margin: 2rem 0;
        padding: 1.5rem;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .meta-item i {
        color: var(--primary-color);
        font-size: 1.5rem;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 2rem 0;
    }

    .quantity-selector label {
        font-weight: 600;
        font-size: 1.1rem;
    }

    .quantity-input {
        display: flex;
        align-items: center;
        border: 2px solid var(--primary-color);
        border-radius: 50px;
        overflow: hidden;
    }

    .quantity-input button {
        background: var(--primary-color);
        color: var(--white);
        border: none;
        padding: 0.75rem 1.5rem;
        cursor: pointer;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .quantity-input button:hover {
        background: var(--primary-dark);
    }

    .quantity-input input {
        border: none;
        width: 80px;
        text-align: center;
        font-size: 1.2rem;
        font-weight: 600;
        padding: 0.75rem;
    }

    .add-to-cart-btn {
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
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .add-to-cart-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .related-products {
        margin-top: 4rem;
    }

    .related-products h2 {
        font-size: 2rem;
        margin-bottom: 2rem;
        text-align: center;
    }

    .related-products h2 span {
        color: var(--primary-color);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: var(--white);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: var(--white);
    }

    .product-content {
        padding: 1.5rem;
    }

    .product-content h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .product-unit {
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-block;
    }

    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        flex: 1;
    }

    .btn-primary {
        background-color: var(--primary-color);
        color: var(--white);
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
    }

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    @media (max-width: 768px) {
        .product-detail-container {
            grid-template-columns: 1fr;
        }

        .product-image-large {
            height: 300px;
            font-size: 6rem;
        }

        .product-info h1 {
            font-size: 1.8rem;
        }

        .product-price-large {
            font-size: 2rem;
        }

        .product-meta {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>

<div class="product-detail-section">
    <div class="container">
        <div class="product-detail-container">
            <!-- Product Image -->
            <div>
                <div class="product-image-large">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <span class="product-category-badge">
                    <i class="fas fa-tag"></i> {{ $product->category->name }}
                </span>
                
                <h1>{{ $product->name }}</h1>
                
                <div class="product-price-large">
                    Rs. {{ number_format($product->price, 0) }}
                    <span>/ {{ $product->unit }}</span>
                </div>

                <p class="product-description">
                    {{ $product->description ?? 'Fresh and organic ' . strtolower($product->name) . ' directly from local farms. High quality, pesticide-free, and delivered fresh to your doorstep.' }}
                </p>

                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-box"></i>
                        <div>
                            <strong>Unit:</strong><br>
                            {{ ucfirst($product->unit) }}
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <strong>Stock:</strong><br>
                            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </div>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-leaf"></i>
                        <div>
                            <strong>Quality:</strong><br>
                            100% Organic
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <div class="quantity-input">
                            <button type="button" onclick="decreaseQuantity()">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="50" readonly>
                            <button type="button" onclick="increaseQuantity()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="add-to-cart-btn">
                        <i class="fas fa-cart-plus"></i>
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="related-products">
            <h2>Related <span>Products</span></h2>
            <div class="products-grid">
                @foreach($relatedProducts as $relatedProduct)
                <div class="product-card">
                    <div class="product-image">
                        <img src="{{ $relatedProduct->image }}" alt="{{ $relatedProduct->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="product-content">
                        <h3>{{ $relatedProduct->name }}</h3>
                        <div class="product-price">
                            Rs. {{ number_format($relatedProduct->price, 0) }}
                            <span class="product-unit">/ {{ $relatedProduct->unit }}</span>
                        </div>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $relatedProduct->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <div class="product-actions">
                                <button type="submit" class="btn btn-small btn-primary">
                                    <i class="fas fa-cart-plus"></i> Add
                                </button>
                                <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn btn-small btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<script>
    function increaseQuantity() {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue < 50) {
            input.value = currentValue + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    }
</script>
@endsection
