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

        .product-card {
            max-width: 650px;
            margin: 50px auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 30px;
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        label {
            font-weight: 500;
            margin-bottom: 7px;
        }

        .form-control {
            border: 1px solid #aaa;
            border-radius: 7px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #000;
            box-shadow: 0 0 0 2px rgba(0, 0, 0, .1);
        }

        .btn-save {
            background: #000;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 10px 22px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #333;
            color: #fff;
        }

        .btn-cancel {
            border: 1px solid #aaa;
            background: #fff;
            border-radius: 7px;
            padding: 10px 22px;
        }
    </style>


<div class="container">

    <div class="product-card">

        <h2>Add product</h2>

        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    Product name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Enter product name"
                    required
                >
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Enter product description"
                ></textarea>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label for="category_id" class="form-label">
                    Category
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    class="form-control"
                    required
                >
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label for="price" class="form-label">
                    Price
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    placeholder="0.00"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <!-- Stock -->
            <div class="mb-4">
                <label for="stock" class="form-label">
                    Stock
                </label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    class="form-control"
                    placeholder="0"
                    min="0"
                    required
                >
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2">
                <button type="reset" class="btn-cancel">
                    Cancel
                </button>

                <button type="submit" class="btn-save">
                    Save product
                </button>
            </div>

        </form>

    </div>

</div>

</x-app-layout>