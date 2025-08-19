@extends('seller.master')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Seller Profile Information</div>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if($user->image)
                            <img src="{{ asset('storage/public/profile_images/seller/'.$user->id.'/'. $user->image) }}" alt="Profile Image"
                                class="rounded-circle" width="150" height="150">
                        @else
                            <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center"
                                style="width: 150px; height: 150px;">
                                <span class="text-white display-4">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Name</h5>
                            <p>{{ $user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Email</h5>
                            <p>{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Phone</h5>
                            <p>{{ $user->phone ?? 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Country</h5>
                            <p>{{ $user->country ?? 'Not provided' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Address</h5>
                            <p>{{ $user->address ?? 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Age</h5>
                            <p>{{ $user->age ?? 'Not provided' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Gender</h5>
                            <p>{{ $user->gender ? ucfirst($user->gender) : 'Not provided' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Role</h5>
                            <p>{{ $user->role }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Status</h5>
                            <p>{{ ucfirst($user->status) }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Member Since</h5>
                            <p>{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('seller.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection