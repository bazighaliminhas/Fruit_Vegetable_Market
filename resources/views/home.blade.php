@extends('layouts.app')

@section('title', 'Home - Fresh Mart')

@section('content')
<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(5, 150, 105, 0.9) 100%),
            url('https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=1920&h=1080&fit=crop') center/cover;
        color: var(--white);
        padding: 6rem 0;
        text-align: center;
    }


    .hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        animation: fadeInUp 1s ease;
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        animation: fadeInUp 1.2s ease;
    }

    .btn {
        display: inline-block;
        padding: 1rem 2.5rem;
        background-color: var(--secondary-color);
        color: var(--white);
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        animation: fadeInUp 1.4s ease;
    }

    .btn:hover {
        background-color: #d97706;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Categories Section */
    .categories-section {
        padding: 4rem 0;
    }

    .section-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 3rem;
        color: var(--text-dark);
    }

    .section-title span {
        color: var(--primary-color);
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .category-card {
        background: var(--white);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        text-decoration: none;
        color: var(--text-dark);
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .category-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .category-card-content {
        padding: 1.5rem;
        text-align: center;
    }

    .category-card h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: var(--primary-color);
    }

    /* Products Grid */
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
        color: var(--text-dark);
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

    .product-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-small {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        flex: 1;
    }

    .btn-primary {
        background-color: var(--primary-color);
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
    }

    .btn-secondary {
        background-color: var(--text-light);
    }

    .btn-secondary:hover {
        background-color: var(--text-dark);
    }

    /* Features Section */
    .features-section {
        background: var(--white);
        padding: 4rem 0;
        margin: 4rem 0;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .feature-card {
        text-align: center;
        padding: 2rem;
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        color: var(--white);
    }

    .feature-card h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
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
        .hero h1 {
            font-size: 2rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .section-title {
            font-size: 2rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>🌿 Fresh & Organic Fruits & Vegetables 🍎</h1>
        <p>Farm-fresh produce delivered to your doorstep. Quality you can trust!</p>
        <a href="{{ route('products.index') }}" class="btn">Shop Now</a>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Shop by <span>Category</span></h2>

        <div class="categories-grid">
            <a href="{{ route('products.index', ['category' => 'vegetables']) }}" class="category-card">
                <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400" alt="Vegetables">
                <div class="category-card-content">
                    <h3>🥬 Fresh Vegetables</h3>
                    <p>Farm-fresh vegetables daily</p>
                </div>
            </a>

            <a href="{{ route('products.index', ['category' => 'fruits']) }}" class="category-card">
                <img src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=400" alt="Fruits">
                <div class="category-card-content">
                    <h3>🍎 Fresh Fruits</h3>
                    <p>Seasonal fruits at best prices</p>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Featured <span>Products</span></h2>

        <div class="products-grid">
            @foreach($featuredProducts as $product)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="product-content">
                    <h3>{{ $product->name }}</h3>
                    <div class="product-price">
                        Rs. {{ number_format($product->price, 0) }}
                        <span class="product-unit">/ {{ $product->unit }}</span>
                    </div>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <div class="product-actions">
                            <button type="submit" class="btn btn-small btn-primary">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-small btn-secondary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('products.index') }}" class="btn">View All Products</a>
        </div>
    </div>
</section>
@endif

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Why Choose <span>Fresh Mart?</span></h2>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>100% Organic</h3>
                <p>All products are certified organic and pesticide-free</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Fast Delivery</h3>
                <p>Same-day delivery available in selected areas</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Quality Guaranteed</h3>
                <p>100% satisfaction or money-back guarantee</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Best Prices</h3>
                <p>Competitive prices with regular discounts</p>
            </div>
        </div>
    </div>
</section>
@endsection