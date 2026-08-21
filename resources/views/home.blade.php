<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Digital Products | Sell Digital Products Online</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111;
            background: #fff;
        }

        .navbar {
            border-bottom: 1px solid #e5e5e5;
        }

        .hero {
            padding: 110px 0 100px;
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 700;
            letter-spacing: -2px;
            line-height: 1.05;
        }

        .hero p {
            color: #666;
            font-size: 19px;
            line-height: 1.7;
        }

        .btn-dark {
            padding: 13px 28px;
            border-radius: 6px;
        }

        .btn-outline-dark {
            padding: 13px 28px;
            border-radius: 6px;
        }

        .section {
            padding: 90px 0;
        }

        .section-title {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .section-subtitle {
            color: #666;
            max-width: 600px;
        }

        .feature-card {
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 35px;
            height: 100%;
            background: #fff;
        }

        .feature-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .product-card {
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .product-image {
            height: 230px;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #777;
        }

        .product-content {
            padding: 25px;
        }

        .price {
            font-size: 22px;
            font-weight: 700;
        }

        .stats {
            border-top: 1px solid #e5e5e5;
            border-bottom: 1px solid #e5e5e5;
            padding: 45px 0;
        }

        .stat-number {
            font-size: 38px;
            font-weight: 700;
        }

        .stat-label {
            color: #777;
        }

        .cta {
            background: #111;
            color: #fff;
            border-radius: 12px;
            padding: 70px 40px;
        }

        .cta p {
            color: #bbb;
        }

        footer {
            border-top: 1px solid #e5e5e5;
            padding: 35px 0;
            color: #777;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 70px 0;
            }

            .hero h1 {
                font-size: 45px;
            }

            .section-title {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white">
    <div class="container py-3">

        <a class="navbar-brand fw-bold fs-4" href="#">
            DigitalStore
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3" href="#products">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link px-3" href="#about">About</a>
                </li>
            </ul>
            
            @if(Auth::check())
                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-dark">
                    Dashboard
                </a>
            @else 
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">
                        Login
                    </a>

                <a href="{{ route('register') }}" class="btn btn-dark">
                    Get Started
                </a>
            </div>  
            @endif 

        </div>
    </div>
</nav>


<!-- Hero -->
<section class="hero">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-12">

                <span class="text-uppercase small fw-semibold text-secondary d-block text-center">
                    Digital Products Marketplace
                </span>

                <h1 class="mt-3 text-center">
                    Sell digital products.
                    <br>
                    Keep it simple.
                </h1>

                <p class="mt-4 mb-4 col-lg-10 mx-auto text-center">
                    A simple and professional platform for selling
                    ebooks, templates, courses, software, designs and
                    other digital products online.
                </p>

                <div class="d-flex gap-3 flex-wrap justify-content-center">

                    <a href="#" class="btn btn-dark">
                        Start Selling
                    </a>

                    <a href="#products" class="btn btn-outline-dark">
                        Explore Products
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- Stats -->
<section class="stats">
    <div class="container">

        <div class="row text-center">

            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-number">{{ $totalUsers }}+</div>
                <div class="stat-label">Total Users</div>
            </div>

            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-number">{{ $soldProducts }}+</div>
                <div class="stat-label">Products Sold</div>
            </div>

            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-number">{{ $totalProdcucts }}+</div>
                <div class="stat-label">Total Products</div>
            </div>

            <div class="col-md-3">
                <div class="stat-number">{{ $totalCategories }}+</div>
                <div class="stat-label">Total Categories</div>
            </div>

        </div>

    </div>
</section>


<!-- Features -->
<section class="section" id="features">

    <div class="container">

        <div class="text-center mb-5">

            <span class="text-uppercase small fw-semibold text-secondary">
                Why DigitalStore
            </span>

            <h2 class="section-title mt-2">
                Everything you need to sell online
            </h2>

            <p class="section-subtitle mx-auto mt-3">
                Focus on creating great products while we take care
                of the selling experience.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <h4>Easy Product Selling</h4>

                    <p>
                        Upload your digital products and start selling
                        them online with a simple and clean workflow.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <h4>Instant Delivery</h4>

                    <p>
                        Customers can access their purchased digital
                        products immediately after completing payment.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <h4>Simple Management</h4>

                    <p>
                        Manage products, orders, customers and sales
                        from one straightforward platform.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Products -->
<section class="section bg-light" id="products">

    <div class="container">

        <div class="d-flex justify-content-between align-items-end mb-5">

            <div>

                <span class="text-uppercase small fw-semibold text-secondary">
                    Marketplace
                </span>

                <h2 class="section-title mt-2">
                    Popular products
                </h2>

            </div>

            <a href="#" class="btn btn-outline-dark d-none d-md-block">
                View All
            </a>

        </div>

        <div class="row g-4">

        @foreach ($products as $product)

            <!-- Products -->
            <div class="col-md-4">

                <div class="product-card">

                    <!-- <div class="product-image">
                        Product Preview
                    </div> -->

                    <div class="product-content">

                        <small class="text-secondary">
                            {{ $product->category->name }}
                        </small>

                        <h5 class="fw-bold mt-2">
                            {{ $product->name }}
                        </h5>

                        <div class="d-flex justify-content-between align-items-center">

                            <span class="price">
                                ${{ $product->price }}
                            </span>

                            <button class="btn btn-dark btn-sm">
                               Get Token
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

        </div>

    </div>

</section>


<!-- About -->
<section class="section" id="about">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="text-uppercase small fw-semibold text-secondary">
                    Built for creators
                </span>

                <h2 class="section-title mt-2">
                    Your product deserves a better place to sell.
                </h2>

            </div>

            <div class="col-lg-6 mt-4 mt-lg-0">

                <p class="text-secondary fs-5">
                    DigitalStore gives independent creators and
                    businesses a simple way to turn their knowledge,
                    skills and creativity into digital products.
                </p>

                <p class="text-secondary">
                    No complicated setup. No unnecessary features.
                    Just a professional storefront that helps you
                    sell your digital products.
                </p>

                <a href="#" class="btn btn-dark mt-2">
                    Start Selling
                </a>

            </div>

        </div>

    </div>

</section>


<!-- CTA -->
<section class="section">

    <div class="container">

        <div class="cta text-center">

            <h2 class="display-5 fw-bold">
                Ready to sell your digital product?
            </h2>

            <p class="mt-3 mb-4">
                Create your store and start selling today.
            </p>

            <a href="#" class="btn btn-light px-4 py-3">
                Create Your Store
            </a>

        </div>

    </div>

</section>


<!-- Footer -->
<footer>

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <strong class="text-dark">
                    DigitalStore
                </strong>

                <span class="ms-2">
                    © 2026 All rights reserved.
                </span>

            </div>

            <div class="col-md-6 text-md-end mt-3 mt-md-0">

                <a href="#" class="text-secondary text-decoration-none me-3">
                    Privacy
                </a>

                <a href="#" class="text-secondary text-decoration-none me-3">
                    Terms
                </a>

                <a href="#" class="text-secondary text-decoration-none">
                    Contact
                </a>

            </div>

        </div>

    </div>

</footer>


<!-- Bootstrap JS -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>