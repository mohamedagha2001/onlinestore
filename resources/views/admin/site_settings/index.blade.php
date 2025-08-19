@extends('admin.master')
@section('title', 'Site Settings')

@section('content')
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mt-4">Site Settings</h1>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="maintenanceMode" name="maintenance_mode" 
                    value="1" {{ $settings->maintenance_mode ?? 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="maintenanceMode">Maintenance Mode</label>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-info-circle me-2"></i>
                    Basic Information
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Shop Name </label>
                                <input type="text" class="form-control" id="name" name="name"  
                                    value="{{ old('name', $settings->name ?? '') }}">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email  </label>
                                <input type="email" class="form-control" id="email" name="email"  
                                    value="{{ old('email', $settings->email ?? '') }}">
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone"
                                    value="{{ old('phone', $settings->phone ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address"
                                    value="{{ old('address', $settings->address ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="open_hours" class="form-label">Opening Hours</label>
                                <input type="text" class="form-control" id="open_hours" name="open_hours"
                                    value="{{ old('open_hours', $settings->open_hours ?? '') }}"
                                    placeholder="e.g. Mon-Fri: 9am-6pm, Sat: 10am-4pm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="currency" class="form-label">Currency Symbol</label>
                                <input type="text" class="form-control" id="currency" name="currency"
                                    value="{{ old('currency', $settings->currency ?? '$') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-3">
                                <label for="currency_code" class="form-label">Currency Code</label>
                                <input type="text" class="form-control" id="currency_code" name="currency_code"
                                    value="{{ old('currency_code', $settings->currency_code ?? 'USD') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="about_us" class="form-label">About Us</label>
                        <textarea class="form-control" id="about_us" name="about_us" rows="3">{{ old('about_us', $settings->about_us ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Branding Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-image me-2"></i>
                    Branding
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="logo" class="form-label">Logo</label>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                @if(isset($settings->logo) && $settings->logo)
                                    <div class="mt-2">
                                        <img src="{{ asset(str_replace('public/', 'storage/', $settings->logo)) }}" width="150" class="img-thumbnail">
                                    </div>
                                @endif
                                @error('logo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="favicon" class="form-label">Favicon</label>
                                <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                                @error('favicon')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @if(isset($settings->favicon) && $settings->favicon)
                                    <div class="mt-2">
                                        <img src="{{ asset(str_replace('public/', 'storage/', $settings->favicon)) }}" width="32" class="img-thumbnail">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" id="remove_favicon" name="remove_favicon" value="1">
                                         </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-share-alt me-2"></i>
                    Social Media Links
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="facebook" class="form-label">Facebook URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fab fa-facebook-f fa-2x" style="color: #3b5998;"></i></span>
                                    <input type="url" class="form-control" id="facebook" name="facebook"
                                        value="{{ old('facebook', $settings->facebook ?? '') }}"
                                        placeholder="https://facebook.com/yourpage">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="instagram" class="form-label">Instagram URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                                    <input type="url" class="form-control" id="instagram" name="instagram"
                                        value="{{ old('instagram', $settings->instagram ?? '') }}"
                                        placeholder="https://instagram.com/yourpage">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="whatsapp" class="form-label">WhatsApp Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                        value="{{ old('whatsapp', $settings->whatsapp ?? '') }}"
                                        placeholder="e.g. 15551234567">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="x" class="form-label">X (Twitter) URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-twitter"></i></span>
                                    <input type="url" class="form-control" id="x" name="x"
                                        value="{{ old('x', $settings->x ?? '') }}"
                                        placeholder="https://twitter.com/yourpage">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="pinterest" class="form-label">Pinterest URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-pinterest-p"></i></span>
                                    <input type="url" class="form-control" id="pinterest" name="pinterest"
                                        value="{{ old('pinterest', $settings->pinterest ?? '') }}"
                                        placeholder="https://pinterest.com/yourpage">
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="tiktok" class="form-label">TikTok URL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tiktok"></i></span>
                                    <input type="url" class="form-control" id="tiktok" name="tiktok"
                                        value="{{ old('tiktok', $settings->tiktok ?? '') }}"
                                        placeholder="https://tiktok.com/@yourpage">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Policies Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-file-contract me-2"></i>
                    Policies & Content
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="shipping_policy" class="form-label">Shipping Policy</label>
                        <textarea class="form-control" id="shipping_policy" name="shipping_policy"
                            rows="5">{{ old('shipping_policy', $settings->shipping_policy ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="return_policy" class="form-label">Return Policy</label>
                        <textarea class="form-control" id="return_policy" name="return_policy"
                            rows="5">{{ old('return_policy', $settings->return_policy ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="privacy_policy" class="form-label">Privacy Policy</label>
                        <textarea class="form-control" id="privacy_policy" name="privacy_policy"
                            rows="5">{{ old('privacy_policy', $settings->privacy_policy ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="terms_conditions" class="form-label">Terms & Conditions</label>
                        <textarea class="form-control" id="terms_conditions" name="terms_conditions"
                            rows="5">{{ old('terms_conditions', $settings->terms_conditions ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SEO Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-search me-2"></i>
                    SEO Settings
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="meta_title" class="form-label">Meta Title</label>
                        <input type="text" class="form-control" id="meta_title" name="meta_title"
                            value="{{ old('meta_title', $settings->meta_title ?? '') }}"
                            placeholder="Default page title for SEO">
                    </div>
                    <div class="form-group mb-3">
                        <label for="meta_description" class="form-label">Meta Description</label>
                        <textarea class="form-control" id="meta_description" name="meta_description"
                            rows="3">{{ old('meta_description', $settings->meta_description ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="meta_keywords" class="form-label">Meta Keywords (comma separated)</label>
                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords"
                            value="{{ old('meta_keywords', $settings->meta_keywords ?? '') }}"
                            placeholder="keyword1, keyword2, keyword3">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-4">
                <button type="reset" class="btn btn-secondary">Reset Changes</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Initialize text editors if needed
        // Example using CKEditor (you'll need to include the library)
        // ClassicEditor.create(document.querySelector('#about_us'));
        // ClassicEditor.create(document.querySelector('#shipping_policy'));
        // etc.
    </script>
@endpush