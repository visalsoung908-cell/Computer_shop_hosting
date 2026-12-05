
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')

<style>
    .edit-profile-page {
        background: #f8fafc;
        min-height: calc(100vh - 80px);
        padding: 50px 0;
    }

    .edit-profile-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .edit-profile-title {
        margin-bottom: 30px;
    }

    .edit-profile-title h3 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .edit-profile-title p {
        color: #64748b;
        margin-bottom: 0;
    }

    /* =========================
       IMAGE
    ========================== */

    .image-section {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-image-preview {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        border: 4px solid #e2e8f0;
        overflow: hidden;
        margin: 0 auto 15px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f1f5f9;
    }

    .profile-image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-image-preview i {
        font-size: 55px;
        color: #94a3b8;
    }

    .image-input {
        max-width: 400px;
        margin: auto;
    }

    /* =========================
       FORM
    ========================== */

    .form-label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #dbe2ea;
    }

    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
    }

    .input-group-text {
        border-radius: 12px 0 0 12px;
        background: #f8fafc;
        border-color: #dbe2ea;
    }

    .input-group .form-control {
        border-radius: 0 12px 12px 0;
    }

    .password-section {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e2e8f0;
    }

    .password-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .form-text {
        color: #64748b;
    }

    /* =========================
       BUTTONS
    ========================== */

    .action-buttons {
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-custom {
        border-radius: 12px;
        padding: 11px 25px;
        font-weight: 600;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 768px) {

        .edit-profile-page {
            padding: 30px 15px;
        }

        .edit-profile-card {
            padding: 25px 20px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }
</style>


<div class="edit-profile-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="edit-profile-card">

                    {{-- =========================
                        TITLE
                    ========================== --}}

                    <div class="edit-profile-title">

                        <h3>

                            <i class="fa-solid fa-user-pen text-primary me-2"></i>

                            Edit Profile

                        </h3>

                        <p>
                            Update your personal information
                        </p>

                    </div>


                    {{-- =========================
                        VALIDATION ERRORS
                    ========================== --}}

                    @if($errors->any())

                        <div class="alert alert-danger">

                            <div class="fw-bold mb-2">

                                <i class="fa-solid fa-triangle-exclamation me-2"></i>

                                Please fix the following errors:

                            </div>

                            <ul class="mb-0">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    {{-- =========================
                        FORM
                    ========================== --}}

                    <form
                        action="{{ route('website.profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        @method('PUT')


                        {{-- =========================
                            PROFILE IMAGE
                        ========================== --}}

                        <div class="image-section">

                            <div class="profile-image-preview">

                                @if($user->image)

                                    <img
                                        src="{{ asset('storage/' . $user->image) }}"
                                        alt="{{ $user->name }}"
                                        id="profilePreview"
                                    >

                                @else

                                    <i
                                        class="fa-solid fa-user"
                                        id="profileIcon"
                                    ></i>

                                    <img
                                        src=""
                                        alt="Profile Preview"
                                        id="profilePreview"
                                        style="display:none;"
                                    >

                                @endif

                            </div>


                            <div class="image-input">

                                <label
                                    for="image"
                                    class="form-label"
                                >
                                    Profile Image
                                </label>

                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <div class="form-text">

                                    JPG, JPEG, PNG or WEBP.
                                    Maximum 2MB.

                                </div>

                                @error('image')

                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =========================
                            BASIC INFORMATION
                        ========================== --}}

                        <div class="row g-3">

                            {{-- Name --}}

                            <div class="col-md-6">

                                <label
                                    for="name"
                                    class="form-label"
                                >
                                    Full Name
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="fa-solid fa-user"></i>

                                    </span>

                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name', $user->name) }}"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Enter your name"
                                    >

                                </div>

                                @error('name')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Email --}}

                            <div class="col-md-6">

                                <label
                                    for="email"
                                    class="form-label"
                                >
                                    Email
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="fa-solid fa-envelope"></i>

                                    </span>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email', $user->email) }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter your email"
                                    >

                                </div>

                                @error('email')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Phone --}}

                            <div class="col-md-6">

                                <label
                                    for="phone"
                                    class="form-label"
                                >
                                    Phone
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="fa-solid fa-phone"></i>

                                    </span>

                                    <input
                                        type="text"
                                        name="phone"
                                        id="phone"
                                        value="{{ old('phone', $user->phone) }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="Enter your phone"
                                    >

                                </div>

                                @error('phone')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Address --}}

                            <div class="col-md-6">

                                <label
                                    for="address"
                                    class="form-label"
                                >
                                    Address
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </span>

                                    <input
                                        type="text"
                                        name="address"
                                        id="address"
                                        value="{{ old('address', $user->address) }}"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Enter your address"
                                    >

                                </div>

                                @error('address')

                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =========================
                            PASSWORD
                        ========================== --}}

                        <div class="password-section">

                            <h5 class="password-title">

                                <i class="fa-solid fa-lock text-primary me-2"></i>

                                Change Password

                            </h5>

                            <p class="form-text mb-4">

                                Leave password fields empty if you do not want
                                to change your password.

                            </p>


                            <div class="row g-3">

                                {{-- Password --}}

                                <div class="col-md-6">

                                    <label
                                        for="password"
                                        class="form-label"
                                    >
                                        New Password
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            <i class="fa-solid fa-lock"></i>

                                        </span>

                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Enter new password"
                                        >

                                    </div>

                                    @error('password')

                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>


                                {{-- Confirm Password --}}

                                <div class="col-md-6">

                                    <label
                                        for="password_confirmation"
                                        class="form-label"
                                    >
                                        Confirm Password
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-text">

                                            <i class="fa-solid fa-lock"></i>

                                        </span>

                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            id="password_confirmation"
                                            class="form-control"
                                            placeholder="Confirm new password"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =========================
                            BUTTONS
                        ========================== --}}

                        <div class="action-buttons d-flex justify-content-between gap-2">

                            <a
                                href="{{ route('website.profile.index') }}"
                                class="btn btn-outline-secondary btn-custom"
                            >

                                <i class="fa-solid fa-arrow-left me-1"></i>

                                Cancel

                            </a>


                            <button
                                type="submit"
                                class="btn btn-primary btn-custom"
                            >

                                <i class="fa-solid fa-floppy-disk me-1"></i>

                                Save Changes

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =========================
    IMAGE PREVIEW
========================== --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const imageInput = document.getElementById('image');
        const preview = document.getElementById('profilePreview');
        const icon = document.getElementById('profileIcon');

        if (!imageInput) {
            return;
        }

        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                if (preview) {

                    preview.src = e.target.result;
                    preview.style.display = 'block';

                }

                if (icon) {

                    icon.style.display = 'none';

                }

            };

            reader.readAsDataURL(file);

        });

    });

</script>

@endsection
```
