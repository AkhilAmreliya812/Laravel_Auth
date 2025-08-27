@extends('layout.comman')
@section('title', isset($user) ? 'Update Profile' : 'Register')
@section('main')

    <div class="bg-light d-flex align-items-center justify-content-center min-vh-100">
        <div class="card shadow-sm p-4" style="max-width: 700px; width: 100%; margin-top:50px;">
            <h2 class="card-title text-center mb-4">{{ isset($user) ? 'Update Profile' : 'Register' }}</h2>
            <form method="POST" action="{{ isset($user) ? route('updateUser', $user->id) : route('registerUser') }}"
                enctype="multipart/form-data">
                @csrf
                @if (isset($user))
                    @method('PUT')
                @endif
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                            id="name" value="{{ old('name', isset($user) ? $user->name : '') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            id="email" value="{{ old('email', isset($user) ? $user->email : '') }}"
                            {{ isset($user) ? 'readonly' : '' }}>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone"
                            id="phone" value="{{ old('phone', isset($user) ? $user->phone : '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="dob" class="form-label">Birth Date</label>
                        <input type="date" class="form-control @error('dob') is-invalid @enderror" name="dob"
                            id="dob" value="{{ old('dob', isset($user) ? $user->dob : '') }}">
                        @error('dob')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label for="password" class="form-label">Password
                            {{ isset($user) ? '(Leave blank to keep current)' : '' }}</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password"
                            id="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                            name="password_confirmation" id="password_confirmation">
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label">Gender</label>
                        <div class="d-flex flex-wrap">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio"
                                    name="gender" id="gender_male" value="male"
                                    {{ old('gender', isset($user) ? $user->gender : '') == 'male' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio"
                                    name="gender" id="gender_female" value="female"
                                    {{ old('gender', isset($user) ? $user->gender : '') == 'female' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_female">Female</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input @error('gender') is-invalid @enderror" type="radio"
                                    name="gender" id="gender_other" value="other"
                                    {{ old('gender', isset($user) ? $user->gender : '') == 'other' ? 'checked' : '' }}>
                                <label class="form-check-label" for="gender_other">Other</label>
                            </div>
                        </div>
                        @error('gender')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="country" class="form-label">Country</label>
                        <input type="text" class="form-control @error('country') is-invalid @enderror" name="country"
                            id="country" value="{{ old('country', isset($user) ? $user->country : '') }}">
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
                <div class="row">

                    <div class="mb-3 col-md-6">
                        <label for="state" class="form-label">State</label>
                        <input type="text" class="form-control @error('state') is-invalid @enderror" name="state"
                            id="state" value="{{ old('state', isset($user) ? $user->state : '') }}">
                        @error('state')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control @error('city') is-invalid @enderror" name="city"
                            id="city" value="{{ old('city', isset($user) ? $user->city : '') }}">
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100"
                    id="submitBtn">{{ isset($user) ? 'Update Profile' : 'Register' }}</button>
                <div class="text-center mt-2">
                    <a class="text-primary text-decoration-none"
                        href="{{ route('/') }}">{{ isset($user) ? 'Back to Profile' : 'Already have an account? Login' }}</a>
                </div>
            </form>
        </div>
    </div>

@endsection
