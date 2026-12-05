
@extends('layouts.app')

@section('content')

<div class="min-vh-100 d-flex align-items-center py-5 bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-12 col-sm-10 col-md-8 col-lg-6">

                {{-- Register Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    {{-- Header --}}
                    <div class="card-header bg-primary text-white text-center py-4 border-0">

                        <div class="mb-2">
                            <i class="bi bi-person-plus-fill fs-1"></i>
                        </div>

                        <h3 class="fw-bold mb-1">
                            Create Account
                        </h3>

                        <p class="mb-0 opacity-75">
                            Register your Computer Shop account
                        </p>

                    </div>


                    {{-- Body --}}
                    <div class="card-body p-4 p-md-5">

                        <form method="POST"
                              action="{{ route('register') }}"
                              enctype="multipart/form-data">

                            @csrf


                            {{-- Name --}}
                            <div class="mb-3">

                                <label for="name" class="form-label fw-semibold">
                                    <i class="bi bi-person me-1"></i>
                                    Name
                                </label>

                                <input
                                    id="name"
                                    type="text"
                                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter your name"
                                    required
                                    autocomplete="name"
                                    autofocus
                                >

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Email --}}
                            <div class="mb-3">

                                <label for="email" class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1"></i>
                                    Email Address
                                </label>

                                <input
                                    id="email"
                                    type="email"
                                    class="form-control form-control-lg @error('email') is-invalid @enderror"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="example@gmail.com"
                                    required
                                    autocomplete="email"
                                >

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Phone --}}
                            <div class="mb-3">

                                <label for="phone" class="form-label fw-semibold">
                                    <i class="bi bi-telephone me-1"></i>
                                    Phone
                                </label>

                                <input
                                    id="phone"
                                    type="text"
                                    class="form-control form-control-lg @error('phone') is-invalid @enderror"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="012 345 678"
                                    required
                                >

                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Address --}}
                            <div class="mb-3">

                                <label for="address" class="form-label fw-semibold">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    Address
                                </label>

                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter your address"
                                    required
                                >{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Image --}}
                            <div class="mb-3">

                                <label for="image" class="form-label fw-semibold">
                                    <i class="bi bi-image me-1"></i>
                                    Profile Image
                                </label>

                                <input
                                    id="image"
                                    type="file"
                                    class="form-control @error('image') is-invalid @enderror"
                                    name="image"
                                    accept="image/*"
                                >

                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Password --}}
                            <div class="mb-3">

                                <label for="password" class="form-label fw-semibold">
                                    <i class="bi bi-lock me-1"></i>
                                    Password
                                </label>

                                <input
                                    id="password"
                                    type="password"
                                    class="form-control form-control-lg @error('password') is-invalid @enderror"
                                    name="password"
                                    placeholder="Enter password"
                                    required
                                    autocomplete="new-password"
                                >

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Confirm Password --}}
                            <div class="mb-4">

                                <label for="password-confirm"
                                       class="form-label fw-semibold">

                                    <i class="bi bi-shield-lock me-1"></i>
                                    Confirm Password

                                </label>

                                <input
                                    id="password-confirm"
                                    type="password"
                                    class="form-control form-control-lg"
                                    name="password_confirmation"
                                    placeholder="Confirm password"
                                    required
                                    autocomplete="new-password"
                                >

                            </div>


                            {{-- Register Button --}}
                            <div class="d-grid">

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg rounded-3 fw-semibold"
                                >

                                    <i class="bi bi-person-plus-fill me-2"></i>

                                    Create Account

                                </button>

                            </div>

                        </form>

                    </div>


                    {{-- Footer --}}
                    <div class="card-footer bg-white text-center py-3 border-0">

                        <span class="text-muted">
                            Already have an account?
                        </span>

                        <a
                            href="{{ route('login') }}"
                            class="text-decoration-none fw-semibold"
                        >
                            Login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
