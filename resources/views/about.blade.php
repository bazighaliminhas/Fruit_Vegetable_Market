@extends('layouts.app')

@section('title', 'About Us - Fresh Mart')

@section('content')
<style>
    .about-section {
        padding: 3rem 0;
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: var(--white);
        padding: 3rem 0;
        text-align: center;
        margin-bottom: 3rem;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .about-content {
        background: var(--white);
        padding: 3rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        margin-bottom: 3rem;
    }

    .about-content h2 {
        font-size: 2rem;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
    }

    .about-content h2 span {
        color: var(--primary-color);
    }

    .about-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-light);
        margin-bottom: 1.5rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
    }

    .feature-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        text-align: center;
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2rem;
        color: var(--white);
    }

    .feature-card h3 {
        font-size: 1.3rem;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .feature-card p {
        color: var(--text-light);
        line-height: 1.6;
    }

    .team-section {
        background: var(--bg-light);
        padding: 3rem;
        border-radius: 15px;
        margin: 3rem 0;
    }

    .team-section h2 {
        font-size: 2rem;
        text-align: center;
        color: var(--text-dark);
        margin-bottom: 3rem;
    }

    .team-section h2 span {
        color: var(--primary-color);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
    }

    .stat-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
        text-align: center;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 1.1rem;
        color: var(--text-light);
    }

    .mission-vision {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin: 3rem 0;
    }

    .mission-card, .vision-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 15px;
        box-shadow: var(--shadow);
    }

    .mission-card h3, .vision-card h3 {
        font-size: 1.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .mission-card p, .vision-card p {
        color: var(--text-light);
        line-height: 1.8;
    }

    @media (max-width: 768px) {
        .mission-vision {
            grid-template-columns: 1fr;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .about-content {
            padding: 2rem;
        }
    }
</style>

<div class="page-header">
    <div class="container">
        <h1>🌿 About Fresh Mart</h1>
        <p>Your trusted partner for fresh, organic produce</p>
    </div>
</div>

<div class="about-section">
    <div class="container">
        <!-- About Content -->
        <div class="about-content">
            <h2>Welcome to <span>Fresh Mart</span></h2>
            <p>
                Fresh Mart is your one-stop destination for fresh, organic fruits and vegetables. We are committed to bringing 
                farm-fresh produce directly to your doorstep, ensuring quality, freshness, and affordability.
            </p>
            <p>
                Founded in 2020, Fresh Mart has grown from a small local vendor to a trusted name in the fresh produce industry. 
                We work directly with local farmers to source the best quality fruits and vegetables, supporting local agriculture 
                while providing our customers with the freshest products available.
            </p>
            <p>
                Our mission is simple: to make healthy, organic eating accessible to everyone. We believe that everyone deserves 
                access to fresh, nutritious food, and we're dedicated to making that a reality through our convenient online 
                platform and reliable delivery service.
            </p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">5000+</div>
                <div class="stat-label">Happy Customers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">100+</div>
                <div class="stat-label">Fresh Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">50+</div>
                <div class="stat-label">Local Farmers</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Online Support</div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="mission-vision">
            <div class="mission-card">
                <h3><i class="fas fa-bullseye"></i> Our Mission</h3>
                <p>
                    To provide fresh, organic, and affordable fruits and vegetables to every household, promoting healthy 
                    living and supporting local farmers. We strive to create a sustainable food ecosystem that benefits 
                    both consumers and producers.
                </p>
            </div>
            <div class="vision-card">
                <h3><i class="fas fa-eye"></i> Our Vision</h3>
                <p>
                    To become the leading online marketplace for fresh produce in Pakistan, known for quality, reliability, 
                    and customer satisfaction. We envision a future where healthy eating is convenient, affordable, and 
                    accessible to all.
                </p>
            </div>
        </div>

        <!-- Features -->
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>100% Organic</h3>
                <p>All our products are certified organic and free from harmful pesticides and chemicals.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Fast Delivery</h3>
                <p>Same-day delivery available in selected areas. Fresh produce delivered right to your door.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Quality Assured</h3>
                <p>Every product goes through strict quality checks before reaching you. 100% satisfaction guaranteed.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h3>Supporting Local</h3>
                <p>We work directly with local farmers, supporting the community and ensuring fair prices.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Best Prices</h3>
                <p>Competitive pricing with regular discounts and offers. Quality produce at affordable rates.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our customer support team is always ready to help you with any queries or concerns.</p>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="team-section">
            <h2>Why Choose <span>Fresh Mart?</span></h2>
            <div class="about-content" style="margin: 0;">
                <p>
                    <strong>🌱 Farm to Table:</strong> We eliminate middlemen and bring produce directly from farms to your table, 
                    ensuring maximum freshness and fair prices for farmers.
                </p>
                <p>
                    <strong>🔍 Quality Control:</strong> Every product is carefully inspected and selected to meet our high 
                    quality standards before it reaches you.
                </p>
                <p>
                    <strong>💚 Eco-Friendly:</strong> We use minimal packaging and promote sustainable farming practices to 
                    protect our environment.
                </p>
                <p>
                    <strong>📱 Easy Ordering:</strong> Our user-friendly website makes it easy to browse, select, and order 
                    your favorite fruits and vegetables from the comfort of your home.
                </p>
                <p>
                    <strong>🚚 Reliable Delivery:</strong> We ensure timely delivery with proper handling to maintain the 
                    freshness and quality of your produce.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
