@extends('admin.master')

@section('content')
    <h1>Edit Variant for {{ $product->name }}</h1>

    <form action="{{ route('admin.products.variants.update', [$product, $variant]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <div class="row g-3">  
                        <div class="col-md-6">
                            <label for="hex_code" class="form-label">Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color p-1" id="hex_code"
                                    name="hex_code" value="{{ $variant->hex_code ?? '#ffffff' }}" title="Choose color">
                                <span class="input-group-text hex-display">{{ $variant->hex_code ?? '#ffffff' }}</span>
                                <x-error-component name="hex_code"></x-error-component>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="size" class="form-label">Size</label>
                    <input type="text" class="form-control" id="size" name="size" 
                           value="{{ $variant->size }}" >
                           <x-error-component name="size"></x-error-component>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" 
                           value="{{ $variant->stock }}" min="0" >
                    <x-error-component name="stock"></x-error-component>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="sku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="sku" name="sku" 
                           value="{{ $variant->sku }}"    >
                    <x-error-component name="sku"></x-error-component>
                        </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Update Variant</button>
        <a href="{{ route('admin.products.variants.index', $variant->product) }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
@push('styles')
 
    <style>
        .form-control-color {
            height: 45px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            cursor: pointer;
        }
        .hex-display {
            min-width: 80px;
            font-family: monospace;
            font-weight: bold;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            padding: 0.5rem 1.5rem;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            padding: 0.5rem 1.5rem;
            margin-left: 10px;
        }
        .mb-3 {
            margin-bottom: 1.5rem !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Update hex code display when color changes
        document.getElementById('hex_code').addEventListener('input', function() {
            document.querySelector('.hex-display').textContent = this.value;
        });

        // Auto-generate SKU if not provided
        document.getElementById('size').addEventListener('change', function() {
            const skuField = document.getElementById('sku');
            if (!skuField.value) {
                const productName = "{{ $variant->product->name }}".substring(0, 3).toUpperCase();
                const size = this.value.toUpperCase();
                const color = document.getElementById('hex_code').value.substring(1, 4).toUpperCase();
                skuField.value = `${productName}-${size}-${color}`;
            }
        });
        
        // Validate sale price
        document.getElementById('sale_price').addEventListener('change', function() {
            const price = parseFloat(document.getElementById('price').value);
            const salePrice = parseFloat(this.value);
            
            if (salePrice > price) {
                alert('Sale price cannot be higher than regular price');
                this.value = '';
            }
        });
    </script>
@endpush