@extends('admin.master')

@section('title', 'Add Variant - ' . $product->name)
@section('content')
    <h1>Add Variant for {{ $product->name }}</h1>

    <form action="{{ route('admin.products.variants.store', $product) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Color Information</label>
                    <div class="row g-3">  

                        <div class="col-md-6">
                            <label for="hex_code" class="form-label">Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color p-1" id="hex_code"
                                    name="hex_code" value="#ffffff" title="Choose color" >
                                <span class="input-group-text hex-display">#ffffff</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="size" class="form-label">Size</label>
                    <input type="text" class="form-control" id="size" name="size" >
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock"  min="0">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="sku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="sku" name="sku" >
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save Variant</button>
        <a href="{{ route('admin.products.variants.index', $product) }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection

@section('scripts')
    <script>
        document.getElementById('hex_code').addEventListener('input', function() {
            document.querySelector('.hex-display').textContent = this.value;
        });
    </script>
@endsection