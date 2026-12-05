
@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<div class="container-fluid py-4 brand-edit-page">

    {{-- HEADER --}}
    <div class="brand-edit-header">
        <div>
            <div class="brand-edit-heading">
                <span class="brand-edit-heading-icon">
                    <i class="bi bi-pencil-square"></i>
                </span>
                <h3 class="brand-edit-title">Edit Brand</h3>
            </div>
            <p class="brand-edit-muted">
                Update your brand information and logo.
            </p>
        </div>

        <a href="{{ route('admin.brands.index') }}" class="brand-back-btn">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Brands</span>
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="brand-error-alert">
            <div class="brand-error-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <strong>Please check the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div id="brand-success-alert" class="brand-success-alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="brand-alert-close"
                    onclick="this.parentElement.remove()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    {{-- EDIT FORM CARD --}}
    <div class="brand-edit-card">

        <div class="brand-edit-card-header">
            <div>
                <h5 class="brand-card-title">
                    <i class="bi bi-bookmark-check"></i>
                    Brand Information
                </h5>
                <p class="brand-card-subtitle">
                    Make changes to the fields below.
                </p>
            </div>

            <span class="brand-record-badge">
                ID: {{ str_pad($brand->id, 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        <form
            action="{{ route('admin.brands.update', $brand->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="brand-edit-card-body">
                <div class="row g-4">

                    {{-- BRAND NAME --}}
                    <div class="col-12 col-lg-6">
                        <label for="name" class="brand-form-label">
                            Brand Name <span class="required">*</span>
                        </label>

                        <div class="brand-input-wrapper">
                            <i class="bi bi-tag brand-input-icon"></i>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $brand->name) }}"
                                class="brand-form-control has-icon @error('name') is-invalid @enderror"
                                placeholder="Enter brand name"
                                required
                            >
                        </div>

                        @error('name')
                            <small class="brand-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- COUNTRY --}}
                    <div class="col-12 col-lg-6">
                        <label for="country" class="brand-form-label">
                            Country
                        </label>

                        <div class="brand-input-wrapper">
                            <i class="bi bi-globe2 brand-input-icon"></i>
                            <input
                                type="text"
                                id="country"
                                name="country"
                                value="{{ old('country', $brand->country) }}"
                                class="brand-form-control has-icon @error('country') is-invalid @enderror"
                                placeholder="Enter brand country"
                            >
                        </div>

                        @error('country')
                            <small class="brand-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- CURRENT LOGO --}}
                    <div class="col-12 col-lg-6">
                        <label class="brand-form-label">Current Logo</label>

                        <div class="brand-logo-preview">
                            @if($brand->logo)
                                <img
                                    src="{{ asset('storage/' . $brand->logo) }}"
                                    alt="{{ $brand->name }}"
                                    class="brand-current-logo"
                                >
                                <div class="brand-logo-info">
                                    <strong>{{ $brand->name }}</strong>
                                    <span>Current brand logo</span>
                                </div>
                            @else
                                <div class="brand-logo-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                                <div class="brand-logo-info">
                                    <strong>No logo uploaded</strong>
                                    <span>Upload an image below</span>
                                </div>
                            @endif
                        </div>

                        <label for="logo" class="brand-form-label brand-upload-label">
                            Upload New Logo
                        </label>

                        <input
                            type="file"
                            id="logo"
                            name="logo"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="brand-file-input @error('logo') is-invalid @enderror"
                        >

                        @error('logo')
                            <small class="brand-field-error">{{ $message }}</small>
                        @enderror

                        <small class="brand-form-hint">
                            <i class="bi bi-info-circle"></i>
                            JPG, JPEG, PNG or WEBP. Leave empty to keep the current logo.
                        </small>

                        {{-- NEW LOGO PREVIEW --}}
                        <div id="new-logo-preview" class="brand-new-logo-preview" hidden>
                            <img id="new-logo-image" src="" alt="New logo preview">
                            <div>
                                <strong>New logo preview</strong>
                                <button type="button" id="remove-new-logo"
                                        class="brand-remove-file">
                                    <i class="bi bi-trash"></i>
                                    Remove selection
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-12 col-lg-6">
                        <label for="status" class="brand-form-label">
                            Brand Status
                        </label>

                        <div class="brand-input-wrapper">
                            <i class="bi bi-toggle-on brand-input-icon"></i>
                            <select
                                id="status"
                                name="status"
                                class="brand-form-control has-icon @error('status') is-invalid @enderror"
                            >
                                <option value="active"
                                    {{ old('status', $brand->status) === 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="deactive"
                                    {{ old('status', $brand->status) === 'deactive' ? 'selected' : '' }}>
                                    Deactive
                                </option>
                            </select>
                        </div>

                        @error('status')
                            <small class="brand-field-error">{{ $message }}</small>
                        @enderror

                        <div class="brand-status-hint">
                            <i class="bi bi-info-circle"></i>
                            Choose whether this brand is active or deactive.
                        </div>
                    </div>

                </div>
            </div>

            {{-- FORM FOOTER --}}
            <div class="brand-edit-footer">
                <a href="{{ route('admin.brands.index') }}" class="brand-cancel-btn">
                    <i class="bi bi-x-lg"></i>
                    Cancel
                </a>

                <button type="submit" class="brand-submit-btn">
                    <i class="bi bi-check-circle"></i>
                    Update Brand
                </button>
            </div>
        </form>
    </div>

    <p class="brand-bottom-note">
        <i class="bi bi-shield-check"></i>
        Your changes will be saved when you click Update Brand.
    </p>
</div>
@endsection

@push('styles')
<style>
/* =========================
   PAGE
========================= */
.brand-edit-page {
    width: 100%;
    max-width: none;
    color: var(--text-main, #1e293b);
    animation: brandPageEnter .35s ease both;
}

@keyframes brandPageEnter {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.brand-edit-page *,
.brand-edit-page *::before,
.brand-edit-page *::after {
    box-sizing: border-box;
}

/* =========================
   HEADER
========================= */
.brand-edit-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 26px;
}

.brand-edit-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-edit-heading-icon {
    width: 46px;
    height: 46px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 13px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #4f46e5);
    font-size: 21px;
}

.brand-edit-title {
    margin: 0;
    color: var(--text-main, #1e293b);
    font-size: 24px;
    font-weight: 750;
    letter-spacing: -.5px;
}

.brand-edit-muted {
    margin: 8px 0 0;
    color: var(--text-muted, #64748b);
    font-size: 13px;
}

.brand-back-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 10px 16px;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 10px;
    background: var(--bg-card, #fff);
    color: var(--text-main, #334155);
    font-size: 13px;
    font-weight: 650;
    text-decoration: none;
    transition: .2s ease;
}

.brand-back-btn:hover {
    border-color: var(--primary, #4f46e5);
    color: var(--primary, #4f46e5);
    transform: translateY(-2px);
}

/* =========================
   ALERTS
========================= */
.brand-error-alert,
.brand-success-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    font-size: 13px;
}

.brand-error-alert {
    color: #991b1b;
    background: #fef2f2;
    border: 1px solid #fecaca;
}

.brand-error-icon {
    font-size: 19px;
}

.brand-error-alert ul {
    padding-left: 20px;
}

.brand-success-alert {
    align-items: center;
    color: #047857;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
}

.brand-alert-close {
    margin-left: auto;
    padding: 4px;
    border: 0;
    background: transparent;
    color: inherit;
    cursor: pointer;
}

/* =========================
   MAIN CARD
========================= */
.brand-edit-card {
    width: 100%;
    overflow: hidden;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 16px;
    background: var(--bg-card, #fff);
    box-shadow: 0 5px 22px rgba(15, 23, 42, .045);
}

.brand-edit-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 26px;
    border-bottom: 1px solid var(--border-color, #e2e8f0);
}

.brand-card-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    color: var(--text-main, #1e293b);
    font-size: 17px;
    font-weight: 750;
}

.brand-card-title i {
    color: var(--primary, #4f46e5);
}

.brand-card-subtitle {
    margin: 7px 0 0;
    color: var(--text-muted, #64748b);
    font-size: 12px;
}

.brand-record-badge {
    padding: 7px 11px;
    flex-shrink: 0;
    border-radius: 8px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #4f46e5);
    font-size: 12px;
    font-weight: 750;
}

.brand-edit-card-body {
    padding: 28px;
}

/* =========================
   FORM
========================= */
.brand-form-label {
    display: block;
    margin-bottom: 9px;
    color: var(--text-main, #334155);
    font-size: 13px;
    font-weight: 700;
}

.required {
    color: #dc2626;
}

.brand-input-wrapper {
    position: relative;
}

.brand-input-icon {
    position: absolute;
    z-index: 2;
    top: 50%;
    left: 14px;
    color: #94a3b8;
    font-size: 15px;
    pointer-events: none;
    transform: translateY(-50%);
}

.brand-form-control {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 46px;
    padding: 11px 14px;
    border: 1px solid var(--border-color, #dbe3ef);
    border-radius: 10px;
    outline: none;
    background: var(--bg-card, #fff);
    color: var(--text-main, #1e293b);
    font: inherit;
    font-size: 13px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.brand-form-control.has-icon {
    padding-left: 41px;
}

.brand-form-control:focus {
    border-color: var(--primary, #6366f1);
    box-shadow: 0 0 0 4px rgba(99, 102, 241, .11);
}

.brand-form-control.is-invalid,
.brand-file-input.is-invalid {
    border-color: #ef4444;
}

.brand-field-error {
    display: block;
    margin-top: 7px;
    color: #dc2626;
    font-size: 12px;
}

/* =========================
   LOGO PREVIEW
========================= */
.brand-logo-preview {
    display: flex;
    align-items: center;
    gap: 15px;
    min-height: 105px;
    padding: 15px;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 12px;
    background: var(--bg-card, #fff);
}

.brand-current-logo,
.brand-logo-placeholder {
    width: 76px;
    height: 76px;
    flex-shrink: 0;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 11px;
    object-fit: contain;
    background: #fff;
}

.brand-logo-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    background: #f8fafc;
    font-size: 25px;
}

.brand-logo-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.brand-logo-info strong {
    color: var(--text-main, #1e293b);
    font-size: 13px;
    overflow-wrap: anywhere;
}

.brand-logo-info span {
    color: var(--text-muted, #64748b);
    font-size: 12px;
}

.brand-upload-label {
    margin-top: 22px;
}

.brand-file-input {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 8px;
    border: 1px dashed var(--border-color, #cbd5e1);
    border-radius: 10px;
    background: var(--bg-card, #fff);
    color: var(--text-main, #334155);
    font-size: 12px;
}

.brand-file-input::file-selector-button {
    margin-right: 12px;
    padding: 8px 12px;
    border: 0;
    border-radius: 7px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #4f46e5);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.brand-form-hint,
.brand-status-hint {
    display: block;
    margin-top: 9px;
    color: var(--text-muted, #64748b);
    font-size: 11px;
    line-height: 1.7;
}

.brand-form-hint i,
.brand-status-hint i {
    margin-right: 4px;
}

.brand-status-hint {
    margin-top: 12px;
}

.brand-new-logo-preview {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 14px;
    padding: 12px;
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    background: #eef2ff;
}

.brand-new-logo-preview[hidden] {
    display: none !important;
}

.brand-new-logo-preview img {
    width: 55px;
    height: 55px;
    flex-shrink: 0;
    border-radius: 8px;
    border: 1px solid #c7d2fe;
    object-fit: contain;
    background: #fff;
}

.brand-new-logo-preview strong {
    display: block;
    margin-bottom: 6px;
    color: #3730a3;
    font-size: 12px;
}

.brand-remove-file {
    padding: 0;
    border: 0;
    background: transparent;
    color: #dc2626;
    font-size: 11px;
    cursor: pointer;
}

/* =========================
   FOOTER BUTTONS
========================= */
.brand-edit-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px 28px;
    border-top: 1px solid var(--border-color, #e2e8f0);
    background: var(--bg-card, #fff);
}

.brand-cancel-btn,
.brand-submit-btn {
    min-height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.brand-cancel-btn {
    border: 1px solid var(--border-color, #cbd5e1);
    background: var(--bg-card, #fff);
    color: var(--text-main, #475569);
}

.brand-cancel-btn:hover {
    border-color: #94a3b8;
    background: #f8fafc;
    color: #334155;
}

.brand-submit-btn {
    border: 1px solid var(--primary, #4f46e5);
    background: var(--primary, #4f46e5);
    color: #fff;
    box-shadow: 0 4px 12px rgba(79, 70, 229, .18);
}

.brand-submit-btn:hover {
    border-color: #4338ca;
    background: #4338ca;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(79, 70, 229, .25);
}

.brand-bottom-note {
    margin: 16px 2px 0;
    color: var(--text-muted, #64748b);
    font-size: 12px;
}

.brand-bottom-note i {
    margin-right: 5px;
    color: #059669;
}

/* =========================
   DARK MODE
========================= */
[data-theme="dark"] .brand-edit-card,
[data-theme="dark"] .brand-back-btn,
[data-theme="dark"] .brand-form-control,
[data-theme="dark"] .brand-logo-preview,
[data-theme="dark"] .brand-file-input,
[data-theme="dark"] .brand-edit-footer,
[data-theme="dark"] .brand-cancel-btn {
    background: #1e293b;
    border-color: #334155;
    color: #e2e8f0;
}

[data-theme="dark"] .brand-edit-card-header,
[data-theme="dark"] .brand-edit-footer {
    border-color: #334155;
}

[data-theme="dark"] .brand-edit-title,
[data-theme="dark"] .brand-card-title,
[data-theme="dark"] .brand-form-label,
[data-theme="dark"] .brand-logo-info strong {
    color: #f1f5f9;
}

[data-theme="dark"] .brand-logo-placeholder {
    background: #0f172a;
    border-color: #334155;
}

[data-theme="dark"] .brand-file-input::file-selector-button {
    background: #312e81;
    color: #c7d2fe;
}

[data-theme="dark"] .brand-new-logo-preview {
    border-color: #4338ca;
    background: rgba(79, 70, 229, .15);
}

[data-theme="dark"] .brand-new-logo-preview strong {
    color: #c7d2fe;
}

[data-theme="dark"] .brand-cancel-btn:hover {
    background: #334155;
    color: #fff;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 768px) {
    .brand-edit-page {
        padding-left: 12px;
        padding-right: 12px;
    }

    .brand-edit-header {
        align-items: stretch;
        flex-direction: column;
    }

    .brand-back-btn {
        width: 100%;
    }

    .brand-edit-title {
        font-size: 21px;
    }

    .brand-edit-card-header {
        padding: 18px;
    }

    .brand-edit-card-body {
        padding: 20px 16px;
    }

    .brand-edit-footer {
        padding: 16px;
    }

    .brand-cancel-btn,
    .brand-submit-btn {
        flex: 1;
    }
}

@media (max-width: 420px) {
    .brand-record-badge {
        display: none;
    }

    .brand-edit-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .brand-cancel-btn,
    .brand-submit-btn {
        width: 100%;
        flex: auto;
    }
}

@media (prefers-reduced-motion: reduce) {
    .brand-edit-page {
        animation: none;
    }

    .brand-back-btn,
    .brand-form-control,
    .brand-cancel-btn,
    .brand-submit-btn {
        transition: none;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide success message
    const successAlert = document.getElementById('brand-success-alert');

    if (successAlert) {
        setTimeout(function () {
            successAlert.style.transition = 'opacity .3s ease';
            successAlert.style.opacity = '0';

            setTimeout(function () {
                successAlert.remove();
            }, 300);
        }, 3000);
    }

    // Preview selected logo
    const logoInput = document.getElementById('logo');
    const previewWrapper = document.getElementById('new-logo-preview');
    const previewImage = document.getElementById('new-logo-image');
    const removeButton = document.getElementById('remove-new-logo');

    if (!logoInput || !previewWrapper || !previewImage || !removeButton) {
        return;
    }

    let previewUrl = null;

    logoInput.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            previewImage.src = '';
            previewWrapper.hidden = true;
            return;
        }

        if (!file.type.startsWith('image/')) {
            this.value = '';
            previewImage.src = '';
            previewWrapper.hidden = true;
            alert('Please select an image file.');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        previewImage.src = previewUrl;
        previewWrapper.hidden = false;
    });

    removeButton.addEventListener('click', function () {
        logoInput.value = '';
        previewImage.src = '';
        previewWrapper.hidden = true;

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    });
});
</script>
@endpush
