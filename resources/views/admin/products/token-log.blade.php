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
                        <h1 class="page-title mb-0">Logs</h1>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-dark ms-2">
                        Back 
                        </a>
                        </form>

                    </div>


                    <!-- Products Table -->
                    <div class="card">

                        <div class="table-responsive">

                            <table class="table align-middle">

                                <thead>
                                    <tr>
                                        <th>Token</th>
                                        <th>Status</th>
                                        <th>Used At</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($productTokens as $product)
                                        <tr>
                                            <td>
                                                <div class="product-name">
                                                    {{ $product->token }}
                                                </div>
                                            </td>

                                            <td>
                                                {{ $product->used ? 'Used' : 'Unused' }}
                                            </td>

                                            <td>
                                                {{ $product->updated_at ? $product->updated_at->format('Y-m-d H:i:s') : 'N/A' }}
                                            </td>


                                            <td>
                                                <a href="{{ route('product.token', $product->token) }}" target="_blank" class="btn btn-outline-primary btn-sm">View Token</a>
                                                <button
                                                    type="button"
                                                    class="btn btn-dark mt-3"
                                                    onclick="copyUrl('{{ route('product.token', $product->token) }}')">
                                                    Copy URL
                                                </button>

                                                <script>
                                                    function copyUrl(url) {
                                                        navigator.clipboard.writeText(url).then(() => {
                                                            alert('URL copied successfully!');
                                                        });
                                                    }
                                                </script>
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
