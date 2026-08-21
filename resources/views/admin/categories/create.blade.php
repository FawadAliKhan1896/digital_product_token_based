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

        .category-card {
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
            text-decoration: none;
            color: #222;
        }

        .btn-cancel:hover {
            background: #f1f1f1;
            color: #000;
        }
    </style>


<div class="container">

    <div class="category-card">

        <h2>Create category</h2>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <!-- Category Name -->
            <div class="mb-3">
                <label for="name" class="form-label">
                    Category name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Enter category name"
                    required
                >
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="form-label">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    class="form-control"
                    rows="4"
                    placeholder="Enter category description"
                ></textarea>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" class="btn-save">
                    Save category
                </button>

            </div>

        </form>

    </div>

</div>

</x-app-layout>