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

        .categories-container {
            max-width: 1000px;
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

        .category-name {
            font-weight: 600;
        }

        .description {
            color: #6d7175;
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
            .categories-container {
                margin: 25px 15px;
            }

            .table-responsive {
                border-radius: 10px;
            }

            .table {
                min-width: 650px;
            }
        }
    </style>


<div class="container categories-container">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title mb-0">Requests</h1>
    </div>


    <!-- Categories Table -->
    <div class="card">

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Request Generate On</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @foreach ($requests as $request)

                    <tr>
                        <td>
                            <div class="category-name">
                                {{ $request->user->name }}
                            </div>
                        </td>

                        <td class="description">
                            {{ $request->product->name }}
                        </td>

                        <td class="price">
                            ${{ number_format($request->product->price, 0) }}
                        </td>

                        <td class="generate_on">
                            {{ $request->created_at->format('i-m-Y') }}
                        </td>

                        <td class="status">
                            pending
                        </td>

                        
                        <td class="text-end">
                            @if($request->assigned == 0)
                            <form action="{{ route('admin.requests.approve', $request->id) }}" method="post">
                                @csrf
                                <button class="btn-edit me-1" type="submit">
                                    Approved
                                </button>
                            </form>

                            <form
                                action="{{ route('admin.categories.destroy', $request->id) }}"
                                method="POST"
                                class="d-inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this category?')"
                                >
                                    Reject
                                </button>
                            </form>
                            @else
                            <form action="{{ route('admin.requests.assigned', $request->id) }}" method="post">
                                @csrf
                                <select class="form-control" name="token_id" required>
                                    <option selected default>Select Product Token</option>
                                    @foreach($productToken as $token)
                                    <option value="{{ $token->id }}">{{ $token->product->name }}</option>
                                    @endforeach
                                </select>

                                <input type="hidden" name="user_id" value="{{ $request->user_id }}">
                                <input type="hidden" name="product_id" value="{{ $request->product_id }}">

                                <button class="btn-edit me-1" type="submit">
                                    Assign
                                </button>
                            </form>

                            @endif
                        </td>

                    </tr>
                
                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>