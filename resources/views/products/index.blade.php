@extends('layouts.app')

@section('title', 'Products - Fresh Mart')

@section('content')
<style>
    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 3rem 0;
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .page-header p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    /* Filter Section */
    .filter-section {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 3rem;
    }

    .filter-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .filter-btn {
        padding: 0.75rem 2rem;
        border: 2px solid #10b981;
        background: white;
        color: #10b981;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-btn:hover {
        background: #10b981;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .filter-btn.active {
        background: #10b981;
        color: white;
    }

    /* Products Container */
    .products-container {
        padding: 2rem 0;
        min-height: 60vh;
    }

    /* Products Grid - THIS IS THE KEY FIX */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
        margin-bottom: 3rem;
    }

    /* Product Card */
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    /* Product Image */
    .product-image-wrapper {
        width: 100%;
        height: 250px;
        overflow: hidden;
        position: relative;
        background: #f3f4f6;
    }

    .product-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image-wrapper img {
        transform: scale(1.1);
    }

    .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #f59e0b;
        color: white;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 10;
    }

    /* Product Content */
    .product-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 0.85rem;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .product-content h3 {
        font-size: 1.3rem;
        margin-bottom: 0.8rem;
        color: #1f2937;
        font-weight: 600;
    }

    .product-description {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 1rem;
        line-height: 1.6;
        flex: 1;
    }

    .product-price-section {
        margin-bottom: 1rem;
    }

    .product-price {
        font-size: 1.8rem;
        font-weight: 700;
        color: #10b981;
    }

    .product-unit {
        font-size: 0.9rem;
        color: #6b7280;
        margin-left: 0.3rem;
    }

    /* Product Actions */
    .product-actions {
        display: flex;
        gap: 0.5rem;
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
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.95rem;
    }

    .btn-small {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
        flex: 1;
    }

    .btn-primary {
        background-color: #10b981;
        color: white;
    }

    .btn-primary:hover {
        background-color: #059669;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-secondary {
        background-color: #6b7280;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #4b5563;
        transform: translateY(-2px);
    }

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 3rem;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pagination .page-item {
        display: inline-block;
    }

    .pagination .page-link {
        padding: 0.7rem 1.2rem;
        border: 2px solid #10b981;
        border-radius: 10px;
        text-decoration: none;
        color: #10b981;
        font-weight: 600;
        transition: all 0.3s ease;
        display: block;
        min-width: 45px;
        text-align: center;
    }

    .pagination .page-link:hover {
        background: #10b981;
        color: white;
        transform: translateY(-2px);
    }

    .pagination .page-item.active .page-link {
        background: #10b981;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        border-color: #d1d5db;
        color: #9ca3af;
    }

    .pagination .page-item.disabled .page-link:hover {
        background: transparent;
        transform: none;
    }

    /* Empty State */
    .no-products {
        text-align: center;
        padding: 5rem 2rem;
        color: #6b7280;
    }

    .no-products i {
        font-size: 6rem;
        margin-bottom: 1.5rem;
        color: #d1d5db;
    }

    .no-products h2 {
        font-size: 2rem;
        margin-bottom: 1rem;
        color: #1f2937;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .products-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 992px) {
        .products-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .products-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .filter-buttons {
            flex-direction: column;
        }

        .filter-btn {
            width: 100%;
            justify-content: center;
        }

        .product-image-wrapper {
            height: 220px;
        }
    }
</style>

<div class="page-header">
    <div class="container">
        <h1>🛒 Our Fresh Products</h1>
        <p>Quality fruits and vegetables at your fingertips</p>
    </div>
</div>

<div class="container">
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-buttons">
            <a href="{{ route('products.index') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">
                <i class="fas fa-th"></i> All Products
            </a>
            <a href="{{ route('products.index', ['category' => 'vegetables']) }}" 
               class="filter-btn {{ request('category') == 'vegetables' ? 'active' : '' }}">
                <i class="fas fa-carrot"></i> Vegetables
            </a>
            <a href="{{ route('products.index', ['category' => 'fruits']) }}" 
               class="filter-btn {{ request('category') == 'fruits' ? 'active' : '' }}">
                <i class="fas fa-apple-alt"></i> Fruits
            </a>
        </div>
    </div>

    <!-- Products Container -->
    <div class="products-container">
        @if($products->count() > 0)
            <!-- Products Grid -->
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <!-- Product Image -->
                    <div class="product-image-wrapper">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
                        @if($product->is_featured)
                            <span class="product-badge">⭐ Featured</span>
                        @endif
                    </div>
                    
                    <!-- Product Content -->
                    <div class="product-content">
                        <div class="product-category">
                            {{ $product->category->name }}
                        </div>
                        
                        <h3>{{ $product->name }}</h3>
                        
                        <p class="product-description">
                            {{ Str::limit($product->description, 80) }}
                        </p>
                        
                        <div class="product-price-section">
                            <span class="product-price">Rs. {{ number_format($product->price, 0) }}</span>
                            <span class="product-unit">/ {{ $product->unit }}</span>
                        </div>
                        
                        <!-- Product Actions -->
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <div class="product-actions">
                                <button type="submit" class="btn btn-small btn-primary">
                                    <i class="fas fa-cart-plus"></i> Add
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

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="no-products">
                <i class="fas fa-shopping-basket"></i>
                <h2>No products found</h2>
                <p>Try adjusting your filters or check back later</p>
            </div>
        @endif
    </div>
</div>
@endsection
