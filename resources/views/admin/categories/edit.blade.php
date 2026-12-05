@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')

<div class="container-fluid py-4 category-create-page">

    {{-- HEADER --}}
    <div class="category-create-header d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="category-create-title mb-1">
                <i class="bi bi-pencil-square"></i>
                Edit Category
            </h3>

            <p class="category-create-muted mb-0">
                Update your existing category information.
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
           class="category-create-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Categories
        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert category-create-error-alert">
            <strong>Please check the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="category-create-card">

        <div class="category-create-card-header">
            <h5 class="category-create-card-title mb-0">
                <i class="bi bi-folder2-open"></i>
                Category Information
            </h5>

            <p class="category-create-card-subtitle mb-0">
                Update the category details below.
            </p>
        </div>

        <div class="category-create-card-body">

            <form
                action="{{ route('admin.categories.update', $category->id) }}"
                method="POST"
                enctype="multipart/form-data"
                id="editCategoryForm"
            >

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- CATEGORY NAME --}}
                    <div class="col-md-6 category-form-group">

                        <label for="name" class="category-create-label">
                            Category Name <span class="category-required">*</span>
                        </label>

                        <div class="category-input-group">
                            <span class="category-input-icon">
                                <i class="bi bi-tag"></i>
                            </span>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $category->name) }}"
                                class="category-create-input @error('name') category-create-invalid @enderror"
                                placeholder="Enter category name"
                                maxlength="255"
                                required
                            >
                        </div>

                        @error('name')
                            <div class="category-create-field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-6 category-form-group">

                        <label for="description" class="category-create-label">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="1"
                            class="category-create-textarea @error('description') category-create-invalid @enderror"
                            placeholder="Enter category description"
                        >{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <div class="category-create-field-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- CATEGORY IMAGE --}}
                    <div class="col-md-6 category-form-group">

                        <label for="image" class="category-create-label">
                            Category Image
                        </label>

                        {{-- CURRENT IMAGE --}}
                        <div class="edit-category-image-preview mb-3">

                            @if($category->image)
                                <img
                                    id="categoryImagePreview"
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="Current Category Image"
                                >

                                <div id="categoryImagePlaceholder"
                                     class="category-image-placeholder d-none">
                                    <i class="bi bi-image"></i>
                                    <span>No image selected</span>
                                </div>
                            @else
                                <img
                                    id="categoryImagePreview"
                                    src=""
                                    alt="Category Image Preview"
                                    class="d-none"
                                >

                                <div id="categoryImagePlaceholder"
                                     class="category-image-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span>No image uploaded</span>
                                </div>
                            @endif

                        </div>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="category-create-file @error('image') category-create-invalid @enderror"
                        >

                        @error('image')
                            <div class="category-create-field-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="category-create-hint">
                            <i class="bi bi-info-circle"></i>
                            JPG, JPEG, PNG or WEBP. Maximum size: 2MB.
                        </div>

                        <div class="category-create-hint">
                            <i class="bi bi-lightbulb"></i>
                            Leave this field empty to keep the current image.
                        </div>

                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 category-form-group">

                        <label for="status" class="category-create-label">
                            Status <span class="category-required">*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="category-create-select @error('status') category-create-invalid @enderror"
                            required
                        >
                            <option
                                value="active"
                                {{ old('status', $category->status) == 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="deactive"
                                {{ old('status', $category->status) == 'deactive' ? 'selected' : '' }}
                            >
                                Deactive
                            </option>
                        </select>

                        @error('status')
                            <div class="category-create-field-error">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="category-create-hint">
                            <span class="category-status-dot"></span>
                            Active means visible in the store.
                        </div>

                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="category-create-footer">

                    <a
                        href="{{ route('admin.categories.index') }}"
                        class="category-create-cancel-btn"
                    >
                        <i class="bi bi-x-lg"></i>
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="category-create-submit-btn"
                        id="editCategorySubmit"
                    >
                        <i class="bi bi-save"></i>
                        Update Category
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

{{-- CSS --}}
@push('styles')

<style>

/* PAGE */
.category-create-page {
    color: var(--text-main);
    animation: categoryCreateFade .4s ease both;
}

@keyframes categoryCreateFade {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* HEADER */
.category-create-header {
    gap: 20px;
}

.category-create-title {
    color: var(--text-main);
    font-size: 22px;
    font-weight: 700;
}

.category-create-title i {
    color: var(--primary);
    margin-right: 6px;
}

.category-create-muted {
    color: var(--text-muted);
    font-size: 13px;
}

/* BACK BUTTON */
.category-create-back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 16px;
    min-height: 40px;
    border-radius: 9px;
    background: #64748b;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all .25s ease;
}

.category-create-back-btn:hover {
    background: #475569;
    color: #fff;
    transform: translateY(-2px);
}

/* ERRORS */
.category-create-error-alert {
    margin-bottom: 20px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 13px;
}

/* CARD */
.category-create-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
    transition: box-shadow .3s ease;
}

.category-create-card:hover {
    box-shadow: 0 8px 25px rgba(15, 23, 42, .07);
}

.category-create-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border-color);
}

.category-create-card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-main);
    font-size: 16px;
    font-weight: 700;
}

.category-create-card-title i {
    color: var(--primary);
}

.category-create-card-subtitle {
    margin-top: 3px;
    color: var(--text-muted);
    font-size: 12px;
}

.category-create-card-body {
    padding: 24px;
}

/* FORM */
.category-form-group {
    margin-bottom: 20px;
}

.category-create-label {
    display: block;
    margin-bottom: 8px;
    color: var(--text-main);
    font-size: 13px;
    font-weight: 600;
}

.category-required {
    color: #dc2626;
}

/* INPUT GROUP */
.category-input-group {
    display: flex;
    align-items: stretch;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    overflow: hidden;
    background: var(--bg-card);
    transition: border-color .25s ease, box-shadow .25s ease;
}

.category-input-group:focus-within {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-soft);
}

.category-input-icon {
    width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-soft);
    color: var(--primary);
    font-size: 14px;
    flex-shrink: 0;
}

/* INPUTS */
.category-create-input,
.category-create-textarea,
.category-create-file,
.category-create-select {
    width: 100%;
    min-height: 44px;
    padding: 8px 14px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: var(--bg-card);
    color: var(--text-main);
    font-size: 13px;
    outline: none;
    transition: all .25s ease;
}

.category-input-group .category-create-input {
    border: 0;
    border-radius: 0;
    background: transparent;
}

.category-create-input::placeholder,
.category-create-textarea::placeholder {
    color: var(--text-muted);
}

.category-create-textarea {
    resize: vertical;
    min-height: 44px;
}

.category-create-file {
    cursor: pointer;
}

.category-create-input:focus,
.category-create-textarea:focus,
.category-create-file:focus,
.category-create-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-soft);
}

.category-input-group .category-create-input:focus {
    box-shadow: none;
}

.category-create-select {
    cursor: pointer;
}

.category-create-select option {
    background: var(--bg-card);
    color: var(--text-main);
}

/* IMAGE PREVIEW */
.edit-category-image-preview {
    width: 100%;
    min-height: 180px;
    padding: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border: 2px dashed var(--border-color);
    border-radius: 12px;
    overflow: hidden;
}

.edit-category-image-preview img {
    display: block;
    max-width: 100%;
    max-height: 220px;
    object-fit: contain;
    border-radius: 8px;
}

.category-image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: var(--text-muted);
    font-size: 13px;
}

.category-image-placeholder i {
    font-size: 42px;
}

/* INVALID */
.category-create-invalid {
    border-color: #dc2626 !important;
}

.category-input-group:has(.category-create-invalid) {
    border-color: #dc2626 !important;
}

.category-create-field-error {
    margin-top: 6px;
    color: #dc2626;
    font-size: 12px;
}

/* HINT */
.category-create-hint {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    margin-top: 8px;
    padding: 8px 12px;
    background: #f8fafc;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-muted);
    font-size: 12px;
    line-height: 1.6;
}

.category-status-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    margin-top: 4px;
    border-radius: 50%;
    background: #22c55e;
    flex-shrink: 0;
}

/* FOOTER */
.category-create-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 8px;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
}

/* BUTTONS */
.category-create-submit-btn,
.category-create-cancel-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 20px;
    border: 0;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .25s ease;
}

.category-create-submit-btn {
    background: var(--primary);
    color: #fff;
}

.category-create-submit-btn:hover:not(:disabled) {
    background: #4338ca;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(79, 70, 229, .25);
}

.category-create-submit-btn:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.category-create-cancel-btn {
    background: #64748b;
    color: #fff;
}

.category-create-cancel-btn:hover {
    background: #475569;
    color: #fff;
    transform: translateY(-2px);
}

/* DARK MODE */
[data-theme="dark"] .category-create-card {
    background: #1e293b;
    border-color: #334155;
}

[data-theme="dark"] .category-create-card-header {
    border-color: #334155;
}

[data-theme="dark"] .category-input-group {
    background: #0f172a;
    border-color: #334155;
}

[data-theme="dark"] .category-input-icon {
    background: rgba(99, 102, 241, .15);
    color: #a5b4fc;
}

[data-theme="dark"] .category-create-input,
[data-theme="dark"] .category-create-textarea,
[data-theme="dark"] .category-create-file,
[data-theme="dark"] .category-create-select {
    background: #0f172a;
    color: #f1f5f9;
    border-color: #334155;
}

[data-theme="dark"] .category-input-group .category-create-input {
    background: transparent;
}

[data-theme="dark"] .category-create-select option {
    background: #0f172a;
    color: #f1f5f9;
}

[data-theme="dark"] .category-create-hint {
    background: #0f172a;
    border-color: #334155;
    color: #94a3b8;
}

[data-theme="dark"] .category-create-error-alert {
    background: rgba(239, 68, 68, .12);
    border-color: rgba(239, 68, 68, .3);
    color: #fca5a5;
}

[data-theme="dark"] .category-create-field-error {
    color: #fca5a5;
}

[data-theme="dark"] .edit-category-image-preview {
    background: #0f172a;
    border-color: #334155;
}

[data-theme="dark"] .category-image-placeholder {
    color: #94a3b8;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .category-create-header {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 15px;
    }

    .category-create-title {
        font-size: 20px;
    }

    .category-create-back-btn {
        width: 100%;
    }

    .category-create-card-body {
        padding: 18px;
    }

    .category-create-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .category-create-submit-btn,
    .category-create-cancel-btn {
        width: 100%;
    }
}

/* REDUCE MOTION */
@media (prefers-reduced-motion: reduce) {
    .category-create-page {
        animation: none;
    }

    .category-create-card,
    .category-create-back-btn,
    .category-create-submit-btn,
    .category-create-cancel-btn,
    .category-input-group {
        transition: none;
    }
}

</style>

@endpush

{{-- IMAGE PREVIEW + SUBMIT LOADING --}}
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('editCategoryForm');
    const submitBtn = document.getElementById('editCategorySubmit');

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('categoryImagePreview');
    const imagePlaceholder = document.getElementById('categoryImagePlaceholder');

    // Preview selected image
    if (imageInput && imagePreview) {

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Please select a JPG, JPEG, PNG, or WEBP image.');
                this.value = '';
                return;
            }

            const maxSize = 2 * 1024 * 1024;

            if (file.size > maxSize) {
                alert('Image size must not exceed 2 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('d-none');

                if (imagePlaceholder) {
                    imagePlaceholder.classList.add('d-none');
                }
            };

            reader.readAsDataURL(file);

        });

    }

    // Submit loading
    if (form && submitBtn) {

        form.addEventListener('submit', function () {

            submitBtn.disabled = true;

            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm"></span> Updating...';

        });

    }

});
</script>

@endpush