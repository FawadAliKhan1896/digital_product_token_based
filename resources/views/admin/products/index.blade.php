<x-app-layout>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f6f6f7;
            color: #202223;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 16px 30px;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: #000;
        }

        .products-container {
            max-width: 1100px;
            margin: 40px auto;
        }

        .page-title {
            font-size: 26px;
            font-weight: 600;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
            overflow: hidden;
        }

        .btn-black {
            background: #000;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 9px 18px;
            font-weight: 600;
        }

        .btn-black:hover {
            background: #333;
            color: #fff;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background: #fafafa;
            color: #555;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .table td {
            padding: 16px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-name {
            font-weight: 600;
            color: #202223;
        }

        .stock {
            color: #555;
        }

        .price {
            font-weight: 500;
        }

        .btn-edit {
            background: #fff;
            color: #000;
            border: 1px solid #aaa;
            border-radius: 6px;
            padding: 6px 14px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit:hover {
            background: #f1f1f1;
            color: #000;
        }

        .btn-delete {
            background: #fff;
            color: #d00;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 6px 14px;
            font-size: 14px;
        }

        .btn-delete:hover {
            background: #fff1f1;
        }

        @media (max-width: 768px) {
            .products-container {
                margin: 25px 15px;
            }

            .table-responsive {
                border-radius: 10px;
            }

            .table {
                min-width: 700px;
            }
        }
    </style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="container products-container">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="page-title mb-0">Products</h1>

                        <form class="d-flex" role="search" action="{{ route('admin.products.index') }}" method="GET">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search" value="{{ request('search') }}">
                        <button class="btn btn-dark" type="submit">Search</button>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-dark ms-2">
                        Add 
                        </a>
                        </form>

                    </div>


                    <!-- Products Table -->
                    <div class="card">

                        <div class="table-responsive">

                            <table class="table align-middle">

                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($products as $product)
                                        <tr>
                                            <td>
                                                <div class="product-name">
                                                    {{ $product->name }}
                                                </div>
                                            </td>

                                            <td>
                                                {{ $product->description }}
                                            </td>

                                            <td>
                                                {{ $product->category->name }}
                                            </td>

                                            <td class="price">
                                                ${{ number_format($product->price, 2) }}
                                        </td>

                                        <td class="stock">
                                            {{ $product->stock }}
                                        </td>

                                        <td>
                                            {{ ucwords(str_replace('_', ' ', $product->status)) }}
                                        </td>
                                            

                                        <td class="text-end">
                                            <a href="{{ route('products.create.token', $product->id) }}" class="btn btn-dark ms-2">
                                            Token 
                                            </a>
                                            <a href="{{ route('products.token.log', $product->id) }}" class="btn btn-dark">
                                            Log 
                                            </a>
                                            <br>
                                            <a
                                                href="{{ route('admin.products.edit', $product->id) }}"
                                                class="btn-edit me-1"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn-delete"
                                                    onclick="return confirm('Are you sure you want to delete this product?')"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
        </div>
    </div>
</x-app-layout>
