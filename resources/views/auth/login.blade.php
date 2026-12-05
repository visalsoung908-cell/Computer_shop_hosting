
@extends('layouts.app')

@section('content')

<div class="min-vh-100 d-flex align-items-center py-5 bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-12 col-sm-10 col-md-8 col-lg-5">

                {{-- Login Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                    {{-- Header --}}
                    <div class="card-header bg-primary text-white text-center py-4 border-0">

                        <div class="mb-2">
                            <i class="bi bi-box-arrow-in-right fs-1"></i>
                        </div>

                        <h3 class="fw-bold mb-1">
                            Welcome Back
                        </h3>

                        <p class="mb-0 opacity-75">
                            Login to your Computer Shop account
                        </p>

                    </div>


                    {{-- Body --}}
                    <div class="card-body p-4 p-md-5">

                        <form method="POST" action="{{ route('login') }}">

                            @csrf


                            {{-- Email --}}
                            <div class="mb-4">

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
                                    autofocus
                                >

                                @error('email')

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
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >

                                @error('password')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Remember + Forgot --}}
                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="remember"
                                        id="remember"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >

                                    <label
                                        class="form-check-label"
                                        for="remember"
                                    >
                                        Remember Me
                                    </label>

                                </div>


                                @if (Route::has('password.request'))

                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-decoration-none"
                                    >
                                        Forgot Password?
                                    </a>

                                @endif

                            </div>


                            {{-- Login Button --}}
                            <div class="d-grid">

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg rounded-3 fw-semibold"
                                >

                                    <i class="bi bi-box-arrow-in-right me-2"></i>

                                    Login

                                </button>

                            </div>

                        </form>

                    </div>


                    {{-- Footer --}}
                    <div class="card-footer bg-white text-center py-3 border-0">

                        <span class="text-muted">
                            Don't have an account?
                        </span>

                        <a
                            href="{{ route('register') }}"
                            class="text-decoration-none fw-semibold"
                        >
                            Create Account
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
