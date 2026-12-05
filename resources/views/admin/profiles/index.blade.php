
@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')

<div class="container-fluid py-4">

    {{-- =========================================================
        SUCCESS MESSAGE
    ========================================================== --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm"
             role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>
    @endif


    {{-- =========================================================
        VALIDATION ERRORS
    ========================================================== --}}

    @if($errors->any())
        <div class="alert alert-danger shadow-sm">

            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Please fix the following errors:
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>
    @endif


    {{-- =========================================================
        PAGE HEADER
    ========================================================== --}}

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-circle me-2"></i>
                My Profile
            </h3>

            <p class="text-muted mb-0">
                Manage your account information and profile photo.
            </p>

        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Dashboard

        </a>

    </div>


    {{-- =========================================================
        PROFILE CARD
    ========================================================== --}}

    <div class="row g-4">

        {{-- =====================================================
            LEFT SIDE - PROFILE PHOTO
        ====================================================== --}}

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm profile-card">

                <div class="card-body text-center p-4">

                    <h5 class="fw-bold mb-4">
                        Profile Photo
                    </h5>


                    {{-- PROFILE IMAGE --}}

                    <div class="profile-image-wrapper mb-3">

                        @if($user->image)

                            <img
                                id="profilePreview"
                                src="{{ asset('storage/' . $user->image) }}"
                                alt="{{ $user->name }}"
                                class="profile-image"
                                onerror="showDefaultAvatar()"
                            >

                            <div id="defaultAvatar"
                                 class="default-avatar"
                                 style="display: none;">

                                <i class="bi bi-person-fill"></i>

                            </div>

                        @else

                            <img
                                id="profilePreview"
                                src=""
                                alt="Profile"
                                class="profile-image"
                                style="display: none;"
                            >

                            <div id="defaultAvatar"
                                 class="default-avatar">

                                <i class="bi bi-person-fill"></i>

                            </div>

                        @endif

                    </div>


                    {{-- NAME --}}

                    <h5 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h5>

                    {{-- ROLE --}}

                    <span class="badge bg-primary mb-3">
                        {{ ucfirst($user->role ?? 'Admin') }}
                    </span>


                    {{-- CHANGE PHOTO BUTTON --}}

                    <div>

                        <label for="image"
                               class="btn btn-primary">

                            <i class="bi bi-camera-fill me-1"></i>
                            Change Photo

                        </label>

                    </div>

                    <small class="text-muted d-block mt-2">

                        JPG, JPEG, PNG or WEBP

                        <br>

                        Maximum size: 2MB

                    </small>

                </div>

            </div>

        </div>


        {{-- =====================================================
            RIGHT SIDE - PROFILE INFORMATION
        ====================================================== --}}

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center mb-4">

                        <div class="profile-icon me-3">

                            <i class="bi bi-person-fill"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                Personal Information
                            </h5>

                            <p class="text-muted mb-0">
                                Update your account information.
                            </p>

                        </div>

                    </div>


                    {{-- =================================================
                        UPDATE FORM
                    ================================================== --}}

                    <form
                        action="{{ route('admin.profiles.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="profileForm"
                    >

                        @csrf

                        @method('PUT')


                        {{-- =================================================
                            HIDDEN IMAGE INPUT
                        ================================================== --}}

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept=".jpg,.jpeg,.png,.webp,image/*"
                            class="d-none"
                        >


                        {{-- =================================================
                            NAME
                        ================================================== --}}

                        <div class="mb-3">

                            <label for="name"
                                   class="form-label fw-semibold">

                                Full Name

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-person"></i>

                                </span>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}"
                                    placeholder="Enter your name"
                                    required
                                >

                                @error('name')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =================================================
                            EMAIL
                        ================================================== --}}

                        <div class="mb-3">

                            <label for="email"
                                   class="form-label fw-semibold">

                                Email Address

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope"></i>

                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Enter your email"
                                    required
                                >

                                @error('email')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =================================================
                            PHONE
                        ================================================== --}}

                        <div class="mb-3">

                            <label for="phone"
                                   class="form-label fw-semibold">

                                Phone Number

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-telephone"></i>

                                </span>

                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $user->phone) }}"
                                    placeholder="Enter your phone number"
                                    required
                                >

                                @error('phone')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =================================================
                            ADDRESS
                        ================================================== --}}

                        <div class="mb-3">

                            <label for="address"
                                   class="form-label fw-semibold">

                                Address

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-geo-alt"></i>

                                </span>

                                <textarea
                                    name="address"
                                    id="address"
                                    rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter your address"
                                >{{ old('address', $user->address) }}</textarea>

                                @error('address')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>


                        {{-- =================================================
                            SELECTED IMAGE NAME
                        ================================================== --}}

                        <div id="selectedImageBox"
                             class="alert alert-info d-none">

                            <i class="bi bi-image me-2"></i>

                            <strong>New photo selected:</strong>

                            <span id="selectedImageName"></span>

                        </div>


                        {{-- =================================================
                            BUTTONS
                        ================================================== --}}

                        <div class="d-flex flex-wrap gap-2 mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary px-4"
                            >

                                <i class="bi bi-check-circle me-1"></i>

                                Update Profile

                            </button>


                            <a
                                href="{{ route('admin.profiles.index') }}"
                                class="btn btn-outline-secondary px-4"
                            >

                                <i class="bi bi-x-circle me-1"></i>

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
    CSS
============================================================= --}}

<style>

.profile-card {
    border-radius: 18px;
}

.profile-image-wrapper {
    width: 150px;
    height: 150px;
    margin: 0 auto;
    position: relative;
}

.profile-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #f1f3f5;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.default-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(
        135deg,
        #6366f1,
        #8b5cf6
    );
    color: white;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 5px solid #f1f3f5;

    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.default-avatar i {
    font-size: 70px;
}

.profile-icon {
    width: 45px;
    height: 45px;
    border-radius: 12px;

    background: rgba(99, 102, 241, 0.1);

    color: #6366f1;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 22px;
}

.form-control,
.input-group-text {
    min-height: 45px;
}

textarea.form-control {
    min-height: 100px;
}

.card {
    border-radius: 18px;
}

</style>


{{-- =============================================================
    JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('image');

    const preview = document.getElementById('profilePreview');

    const defaultAvatar = document.getElementById('defaultAvatar');

    const selectedImageBox =
        document.getElementById('selectedImageBox');

    const selectedImageName =
        document.getElementById('selectedImageName');


    /*
    |--------------------------------------------------------------------------
    | Select New Image
    |--------------------------------------------------------------------------
    */

    imageInput.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) {
            return;
        }


        /*
        | Show file name
        */

        selectedImageName.textContent = file.name;

        selectedImageBox.classList.remove('d-none');


        /*
        | Preview image
        */

        const reader = new FileReader();

        reader.onload = function (e) {

            preview.src = e.target.result;

            preview.style.display = 'block';

            defaultAvatar.style.display = 'none';

        };

        reader.readAsDataURL(file);

    });

});


/*
|--------------------------------------------------------------------------
| Image Error
|--------------------------------------------------------------------------
*/

function showDefaultAvatar()
{
    const preview =
        document.getElementById('profilePreview');

    const defaultAvatar =
        document.getElementById('defaultAvatar');


    preview.style.display = 'none';

    defaultAvatar.style.display = 'flex';
}

</script>

@endsection

