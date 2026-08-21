<x-app-layout>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card border-dark shadow-sm">
                    <div class="card-header bg-white border-dark text-center">
                        <h4 class="mb-0 fw-bold">Confirm Product</h4>
                    </div>

                    <div class="card-body text-center p-4">

                        <h2 class="fw-bold mb-4">
                            {{ $product->name }}
                        </h2>

                        <div class="border-top border-bottom py-3 mb-4">
                            <div class="row">
                                <div class="col-6 border-end">
                                    <small class="text-muted d-block">
                                        Quantity
                                    </small>
                                    <strong class="fs-5">1</strong>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted d-block">
                                        Available Stock
                                    </small>
                                    <strong class="fs-5">
                                        {{ $product->stock }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        @if($product->stock > 0)
                            <form
                                method="POST"
                                action="{{ route('product.token.confirm', $productToken->token) }}"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-dark btn-lg w-100"
                                >
                                    Confirm
                                </button>
                            </form>
                        @else
                            <button
                                type="button"
                                class="btn btn-outline-dark btn-lg w-100"
                                disabled
                            >
                                Out of Stock
                            </button>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
