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
        <h1 class="page-title mb-0">Categories</h1>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-black">
            Add category
        </a>
    </div>


    <!-- Categories Table -->
    <div class="card">

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Description</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @foreach ($categories as $category)

                    <tr>
                        <td>
                            <div class="category-name">
                                {{ $category->name }}
                            </div>
                        </td>

                        <td class="description">
                            {{ $category->description }}
                        </td>

                        <td class="text-end">
                            <a
                                href="{{ route('admin.categories.edit', $category->id) }}"
                                class="btn-edit me-1"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.categories.destroy', $category->id) }}"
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

</x-app-layout>