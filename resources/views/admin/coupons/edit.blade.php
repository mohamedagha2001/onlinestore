@extends('admin.master')
@section('title', 'Coupon Edit ')

@section('style')
    <style>
        /* Coupon badges */
.badge-coupon {
    font-size: 0.9rem;
    letter-spacing: 1px;
    padding: 0.35rem 0.65rem;
}

/* Date inputs */
.form-control[type="date"] {
    padding: 0.5rem;
}

/* Form check */
.form-check-input {
    margin-top: 0.2rem;
}
    </style>
@endsection


@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ isset($coupon) ? 'Edit' : 'Create' }} Coupon</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ isset($coupon) ? route('admin.coupons.update', $coupon->id) : route('admin.coupons.store') }}">
                    @csrf
                    @if(isset($coupon)) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="code" class="form-label">Coupon Code</label>
                        <input type="text" class="form-control" id="code" name="code" 
                               value="{{ old('code', $coupon->code ?? '') }}" required>
                        @error('code')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Discount Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="percentage" {{ (old('type', $coupon->type ?? '') == 'percentage' ? 'selected' : '') }}>Percentage</option>
                            <option value="fixed" {{ (old('type', $coupon->type ?? '') == 'fixed' ? 'selected' : '') }}>Fixed Amount</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="value" class="form-label">Discount Value</label>
                        <input type="number" step="0.01" class="form-control" id="value" name="value" 
                               value="{{ old('value', $coupon->value ?? '') }}" required>
                        @error('value')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="valid_from" class="form-label">Valid From</label>
                            <input type="date" class="form-control" id="valid_from" name="valid_from" 
                                   value="{{ old('valid_from', isset($coupon) ? $coupon->valid_from  : '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="valid_to" class="form-label">Valid To</label>
                            <input type="date" class="form-control" id="valid_to" name="valid_to" 
                                   value="{{ old('valid_to', isset($coupon) ? $coupon->valid_to  : '') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="usage_limit" class="form-label">Usage Limit (Leave empty for unlimited)</label>
                        <input type="number" class="form-control" id="usage_limit" name="usage_limit" 
                               value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                               {{ old('is_active', isset($coupon) ? $coupon->is_active : true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($coupon) ? 'Update' : 'Create' }} Coupon
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>@endsection