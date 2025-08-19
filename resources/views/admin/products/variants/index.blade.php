@extends('admin.master')

@section('title', 'Product Variants - ' . $product->name)
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Variants for {{ $product->name }}</h1>
        <div>
            <a href="{{ route('admin.products.variants.create', $product) }}" class="btn btn-primary">Add Variant</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
        </div>
    </div>
  @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Color</th>
                <th>Size</th>
                <th>Stock</th>
                <th>SKU</th>
                <th>Price Adjustment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($variants as $variant)
                <tr>
                    <td ><input type="color" disabled class="form-control form-control-color p-1" id="hex_code" value="{{$variant->hex_code }}">
                    </td>
                    <td>{{ $variant->size }}</td>
                    <td>{{ $variant->stock }}</td>
                    <td>{{ $variant->sku }}</td>
                    <td>
                        <a href="{{ route('admin.products.variants.edit', [$product, $variant]) }}"
                            class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection



@section('scripts')
    <script>
        document.getElementById('hex_code').addEventListener('input', function () {
            document.querySelector('.hex-display').textContent = this.value;
        });
    </script>
@endsection