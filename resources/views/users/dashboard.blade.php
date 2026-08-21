<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | DigitalStore</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f8f8f8;
            color: #111;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
        }

        .sidebar {
            background: #fff;
            min-height: calc(100vh - 73px);
            border-right: 1px solid #e5e5e5;
        }

        .sidebar-link {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #111;
            color: #fff;
        }

        .main-content {
            padding: 40px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
        }

        .card {
            border: 1px solid #e3e3e3;
            border-radius: 8px;
            box-shadow: none;
        }

        .stat-card {
            background: #fff;
            padding: 25px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: 700;
        }

        .stat-label {
            color: #777;
            font-size: 14px;
        }

        .token {
            font-family: monospace;
            background: #f5f5f5;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 13px;
            word-break: break-all;
        }

        .request-box {
            background: #111;
            color: #fff;
            border-radius: 10px;
            padding: 30px;
        }

        .request-box p {
            color: #bbb;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 6px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #e5e5e5;
            }

            .main-content {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container-fluid px-4">

        <a class="navbar-brand fw-bold fs-4" href="#">
            DigitalStore
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-secondary">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-dark btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </div>
</nav>


<div class="container-fluid">

    <div class="row">

        <!-- Main Content -->
        <div class="col-lg-12 col-md-10">

        @if(session('success'))
            <div class="alert alert-success mt-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mt-4">
                {{ session('error') }}
            </div>
        @endif

            <main class="main-content">

                <!-- Header -->
                <div class="mb-4">

                    <h1 class="page-title">
                        Dashboard
                    </h1>

                    <p class="text-secondary">
                        Manage your purchased products and tokens.
                    </p>

                </div>


                <!-- Stats -->
                <div class="row g-3 mb-5">

                    <div class="col-md-4">

                        <div class="card stat-card">

                            <div class="stat-number">
                                {{ $totalProducts }}
                            </div>

                            <div class="stat-label">
                                Purchased Products
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card stat-card">

                            <div class="stat-number">
                                {{ $usedTokens }}
                            </div>

                            <div class="stat-label">
                                Used Tokens
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="card stat-card">

                            <div class="stat-number">
                                {{ $totalRequest }}
                            </div>

                            <div class="stat-label">
                                Token Requests
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Purchased Tokens -->
                <div class="mb-5">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h4 class="fw-bold mb-1">
                                Purchased Tokens
                            </h4>

                            <p class="text-secondary mb-0">
                                Tokens associated with your purchases.
                            </p>
                        </div>

                    </div>


                    <div class="card">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th class="px-4 py-3">
                                            Product
                                        </th>

                                        <th>
                                            Token
                                        </th>

                                        <th>
                                            Purchased
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Action
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                @foreach($purchased as $item)

                                    <tr>

                                        <td class="px-4">

                                            <strong>
                                                {{ $item->product->name }}
                                            </strong>

                                            <div class="small text-secondary">
                                                Digital Product
                                            </div>

                                        </td>

                                        <td>
                                            <div class="token">
                                                {{ $item->token->token }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $item->created_at->format('Y:m:i') }}
                                        </td>

                                        <td>
                                            <span class="badge text-bg-success">
                                                {{ $item->token->used == 0 ? 'Active' : 'Used' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($item->token->used == 0)
                                                <button
                                                    type="button"
                                                    class="btn btn-dark mt-3"
                                                    onclick="copyUrl('{{ route('product.token', $item->token->token) }}')">
                                                    Copy URL
                                                </button>

                                                <script>
                                                    function copyUrl(url) {
                                                        navigator.clipboard.writeText(url).then(() => {
                                                            alert('URL copied successfully!');
                                                        });
                                                    }
                                                </script>
                                            @else
                                            <button class="btn btn-sm btn-dark">
                                                Already Used
                                            </button>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <!-- Token Request -->
                <div class="request-box">

                    <div class="row align-items-center">

                        <div class="col-lg-5">

                            <h3 class="fw-bold">
                                Need another token?
                            </h3>

                            <p class="mb-lg-0">
                                Submit a request if you need a new token
                                for one of your purchased products.
                            </p>

                        </div>


                        <div class="col-lg-7">

                            <form method="POST" action="{{ route('user.request.token') }}">
                                @csrf

                                <div class="row g-2">

                                    <div class="col-md-7">

                                        <select class="form-select" name="product_id" required>

                                            <option selected>
                                                Select Product
                                            </option>

                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">
                                                    {{ $product->name }} - ${{ $product->price }}
                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="col-md-5">

                                        <button
                                            type="submit"
                                            class="btn btn-light w-100 py-2"
                                        >
                                            Request Token
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>


                <!-- Recent Requests -->
                <div class="mt-5">

                    <h4 class="fw-bold mb-3">
                        Recent Token Requests
                    </h4>

                    <div class="card">

                        <div class="table-responsive">

                            <table class="table align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th class="px-4 py-3">
                                            Product
                                        </th>

                                        <th>
                                            Product Price
                                        </th>

                                        <th>
                                            Requested
                                        </th>

                                        <th>
                                            Status
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                @foreach($requests as $request)

                                    <tr>

                                        <td class="px-4">
                                            {{ $request->product->name }}
                                        </td>

                                        <td>
                                            ${{ number_format($request->product->price, 0) }}
                                        </td>

                                        <td>
                                            {{ $request->created_at->format('Y:m:i') }}
                                        </td>


                                        <td>
                                            @if($request->status == 1)
                                            <span class="badge text-bg-success">
                                                Approved
                                            </span>
                                            @else
                                            <span class="badge text-bg-warning">
                                                Pending
                                            </span>
                                            @endif
                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>