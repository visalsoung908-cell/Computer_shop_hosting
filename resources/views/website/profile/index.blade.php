
@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<style>
    .profile-page {
        background: #f8fafc;
        min-height: calc(100vh - 80px);
        padding: 50px 0;
    }

    .profile-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    /* =========================
       PROFILE HEADER
    ========================= */

    .profile-header {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        padding: 35px;
        color: #ffffff;
    }

    .profile-header h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .profile-header p {
        margin-bottom: 0;
        opacity: 0.9;
    }

    /* =========================
       PROFILE IMAGE
    ========================= */

    .profile-avatar-wrapper {
        display: flex;
        justify-content: center;
        margin-top: -55px;
        position: relative;
        z-index: 2;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #ffffff;
        border: 5px solid #ffffff;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-avatar i {
        font-size: 55px;
        color: #94a3b8;
    }

    /* =========================
       PROFILE BODY
    ========================= */

    .profile-body {
        padding: 30px 35px 40px;
    }

    .profile-name {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-name h4 {
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .profile-name span {
        color: #64748b;
        font-size: 14px;
    }

    /* =========================
       INFO ITEM
    ========================= */

    .profile-info {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        height: 100%;
        background: #ffffff;
        transition: 0.2s ease;
    }

    .profile-info:hover {
        border-color: #0d6efd;
        box-shadow: 0 5px 18px rgba(13, 110, 253, 0.08);
    }

    .profile-info-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        background: #eff6ff;
        color: #0d6efd;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }

    .profile-info-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .profile-info-value {
        color: #1e293b;
        font-weight: 600;
        word-break: break-word;
    }

    /* =========================
       BUTTON
    ========================= */

    .edit-profile-btn {
        border-radius: 12px;
        padding: 11px 24px;
        font-weight: 600;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 768px) {

        .profile-page {
            padding: 30px 15px;
        }

        .profile-header {
            padding: 25px 20px 70px;
        }

        .profile-body {
            padding: 25px 20px 30px;
        }

        .profile-avatar {
            width: 105px;
            height: 105px;
        }

        .profile-avatar i {
            font-size: 45px;
        }
    }
</style>


<div class="profile-page">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 col-xl-7">

                <div class="profile-card">

                    {{-- =========================
                        HEADER
                    ========================== --}}

                    <div class="profile-header">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h3>
                                    <i class="fa-solid fa-user me-2"></i>
                                    My Profile
                                </h3>

                                <p>
                                    Manage your personal information
                                </p>
                            </div>

                            <a
                                href="{{ route('website.profile.edit') }}"
                                class="btn btn-light edit-profile-btn"
                            >
                                <i class="fa-solid fa-pen me-1"></i>
                                Edit Profile
                            </a>

                        </div>

                    </div>


                    {{-- =========================
                        PROFILE IMAGE
                    ========================== --}}

                    <div class="profile-avatar-wrapper">

                        <div class="profile-avatar">

                            @if($user->image)

                                <img
                                    src="{{ asset('storage/' . $user->image) }}"
                                    alt="{{ $user->name }}"
                                >

                            @else

                                <i class="fa-solid fa-user"></i>

                            @endif

                        </div>

                    </div>


                    {{-- =========================
                        BODY
                    ========================== --}}

                    <div class="profile-body">

                        <div class="profile-name">

                            <h4>
                                {{ $user->name }}
                            </h4>

                            <span>
                                {{ $user->email }}
                            </span>

                        </div>


                        <div class="row g-3">

                            {{-- Name --}}

                            <div class="col-md-6">

                                <div class="profile-info">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="profile-info-icon">

                                            <i class="fa-solid fa-user"></i>

                                        </div>

                                        <div>

                                            <div class="profile-info-label">
                                                Full Name
                                            </div>

                                            <div class="profile-info-value">
                                                {{ $user->name }}
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Email --}}

                            <div class="col-md-6">

                                <div class="profile-info">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="profile-info-icon">

                                            <i class="fa-solid fa-envelope"></i>

                                        </div>

                                        <div>

                                            <div class="profile-info-label">
                                                Email
                                            </div>

                                            <div class="profile-info-value">
                                                {{ $user->email }}
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Phone --}}

                            <div class="col-md-6">

                                <div class="profile-info">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="profile-info-icon">

                                            <i class="fa-solid fa-phone"></i>

                                        </div>

                                        <div>

                                            <div class="profile-info-label">
                                                Phone
                                            </div>

                                            <div class="profile-info-value">

                                                {{ $user->phone ?: 'Not provided' }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Role --}}

                            <div class="col-md-6">

                                <div class="profile-info">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="profile-info-icon">

                                            <i class="fa-solid fa-shield-halved"></i>

                                        </div>

                                        <div>

                                            <div class="profile-info-label">
                                                Account Role
                                            </div>

                                            <div class="profile-info-value">

                                                {{ ucfirst($user->role) }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Address --}}

                            <div class="col-12">

                                <div class="profile-info">

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="profile-info-icon">

                                            <i class="fa-solid fa-location-dot"></i>

                                        </div>

                                        <div>

                                            <div class="profile-info-label">
                                                Address
                                            </div>

                                            <div class="profile-info-value">

                                                {{ $user->address ?: 'Not provided' }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =========================
                            SUCCESS MESSAGE
                        ========================== --}}

                        @if(session('success'))

                            <div class="alert alert-success mt-4 mb-0">

                                <i class="fa-solid fa-circle-check me-2"></i>

                                {{ session('success') }}

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

