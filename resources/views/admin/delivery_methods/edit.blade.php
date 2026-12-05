@extends('layouts.admin')

@section('title', 'Edit Delivery Method')

@section('content')
<div class="container-fluid py-4 dm-edit-page">

    {{-- PAGE HEADER --}}
    <div class="dm-edit-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="dm-edit-title mb-1">
                <i class="bi bi-pencil-square"></i>
                Edit Delivery Method
            </h3>
            <p class="dm-edit-muted mb-0">Update the details and availability of this delivery method.</p>
        </div>

        <a href="{{ route('admin.delivery-methods.index') }}" class="dm-edit-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Delivery Methods
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert dm-edit-error-alert" role="alert">
            <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- EDIT FORM CARD --}}
    <div class="dm-edit-card">
        <div class="dm-edit-card-header">
            <h5 class="dm-edit-card-title mb-0">
                <i class="bi bi-box-seam"></i>
                Delivery Method Information
            </h5>
            <span class="dm-edit-card-subtitle">Fields marked <span class="dm-required">*</span> are required</span>
        </div>

        <div class="dm-edit-card-body">
            <form action="{{ route('admin.delivery-methods.update', $deliveryMethod->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- NAME --}}
                    <div class="col-md-12 dm-form-group">
                        <label for="name" class="dm-edit-label">
                            Method Name <span class="dm-required">*</span>
                        </label>
                        <div class="dm-input-group">
                            <span class="dm-input-icon"><i class="bi bi-truck-front"></i></span>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                maxlength="100"
                                class="dm-edit-input @error('name') dm-edit-invalid @enderror"
                                value="{{ old('name', $deliveryMethod->name) }}"
                                placeholder="e.g. Standard Delivery, Express Delivery, Store Pickup"
                                required
                                autofocus
                            >
                        </div>
                        @error('name')
                            <div class="dm-edit-field-error">{{ $message }}</div>
                        @enderror
                        <small class="dm-edit-hint">Enter a clear, unique name for this delivery option.</small>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="col-md-12 dm-form-group">
                        <label for="description" class="dm-edit-label">Description</label>
                        <div class="dm-textarea-wrap">
                            <span class="dm-textarea-icon"><i class="bi bi-card-text"></i></span>
                            <textarea
                                name="description"
                                id="description"
                                rows="5"
                                class="dm-edit-textarea @error('description') dm-edit-invalid @enderror"
                                placeholder="Describe how this delivery method works (optional)."
                            >{{ old('description', $deliveryMethod->description) }}</textarea>
                        </div>
                        @error('description')
                            <div class="dm-edit-field-error">{{ $message }}</div>
                        @enderror
                        <small class="dm-edit-hint">For example: Delivery within 2–3 business days, or collect the order at the store.</small>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6 dm-form-group">
                        <label for="status" class="dm-edit-label">
                            Status <span class="dm-required">*</span>
                        </label>
                        <div class="dm-input-group">
                            <span class="dm-input-icon"><i class="bi bi-toggle-on"></i></span>
                            <select
                                name="status"
                                id="status"
                                class="dm-edit-select @error('status') dm-edit-invalid @enderror"
                                required
                            >
                                <option value="active" {{ old('status', $deliveryMethod->status) === 'active' ? 'selected' : '' }}>Active — Available to use</option>
                                <option value="inactive" {{ old('status', $deliveryMethod->status) === 'inactive' ? 'selected' : '' }}>Inactive — Not available</option>
                            </select>
                        </div>
                        @error('status')
                            <div class="dm-edit-field-error">{{ $message }}</div>
                        @enderror
                        <small class="dm-edit-hint">Inactive methods should not be offered for new orders.</small>
                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="dm-edit-footer">
                    <a href="{{ route('admin.delivery-methods.index') }}" class="dm-edit-cancel-btn">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>
                    <button type="submit" class="dm-edit-submit-btn">
                        <i class="bi bi-check-circle-fill"></i>
                        Update Delivery Method
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDITING NOTE --}}
    <div class="dm-edit-tips mt-4">
        <div class="dm-edit-tips-icon"><i class="bi bi-info-circle"></i></div>
        <div>
            <h6 class="dm-edit-tips-title">Keep delivery information accurate</h6>
            <p class="dm-edit-tips-text mb-0">
                Changing the method name or description updates this delivery option. Set the status to
                <strong>Inactive</strong> when it should no longer be offered for new orders.
            </p>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* =========================================================
   DELIVERY METHOD EDIT PAGE
========================================================= */
.dm-edit-page {
    color: var(--text-main, #1e293b);
    animation: dmEditFade .35s ease both;
}

@keyframes dmEditFade {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}

.dm-edit-header { gap: 20px; }
.dm-edit-title {
    color: var(--text-main, #1e293b);
    font-size: 22px;
    font-weight: 750;
    letter-spacing: -.25px;
}
.dm-edit-title > i { color: var(--primary, #6366f1); margin-right: 7px; }
.dm-edit-muted { color: var(--text-muted, #64748b); font-size: 13px; }

/* Header/back button */
.dm-edit-back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 9px 15px;
    border-radius: 9px;
    background: #64748b;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 650;
    white-space: nowrap;
    transition: all .22s ease;
}
.dm-edit-back-btn:hover {
    background: #475569;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(100, 116, 139, .2);
}

/* Validation */
.dm-edit-error-alert {
    margin-bottom: 20px;
    border: 1px solid #fecaca;
    border-radius: 11px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 13px;
    animation: dmEditFade .25s ease both;
}
.dm-edit-error-alert ul { padding-left: 22px; }

/* Main card */
.dm-edit-card {
    overflow: hidden;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 14px;
    background: var(--bg-card, #fff);
    box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
    transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease;
}
.dm-edit-card:hover { box-shadow: 0 8px 24px rgba(15, 23, 42, .065); }
.dm-edit-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 17px 22px;
    background: var(--bg-card, #fff);
    border-bottom: 1px solid var(--border-color, #e2e8f0);
}
.dm-edit-card-title {
    display: flex;
    align-items: center;
    gap: 9px;
    color: var(--text-main, #1e293b);
    font-size: 16px;
    font-weight: 750;
}
.dm-edit-card-title i { color: var(--primary, #6366f1); }
.dm-edit-card-subtitle { color: var(--text-muted, #64748b); font-size: 12px; }
.dm-required { color: #dc2626; }
.dm-edit-card-body { padding: 25px; }

/* Form fields */
.dm-form-group { margin-bottom: 22px; }
.dm-edit-label {
    display: block;
    margin-bottom: 8px;
    color: var(--text-main, #1e293b);
    font-size: 13px;
    font-weight: 650;
}
.dm-input-group {
    display: flex;
    align-items: stretch;
    overflow: hidden;
    border: 1px solid var(--border-color, #cbd5e1);
    border-radius: 10px;
    background: var(--bg-card, #fff);
    transition: border-color .2s ease, box-shadow .2s ease, background-color .25s ease;
}
.dm-input-group:focus-within,
.dm-textarea-wrap:focus-within {
    border-color: var(--primary, #6366f1);
    box-shadow: 0 0 0 3px var(--primary-soft, rgba(99, 102, 241, .13));
}
.dm-input-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 45px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #6366f1);
    font-size: 15px;
}
.dm-edit-input,
.dm-edit-select {
    width: 100%;
    min-width: 0;
    min-height: 45px;
    padding: 10px 13px;
    border: 0;
    border-radius: 0;
    outline: 0;
    background: transparent;
    color: var(--text-main, #1e293b);
    font-size: 13px;
}
.dm-edit-input::placeholder,
.dm-edit-textarea::placeholder { color: var(--text-muted, #94a3b8); opacity: 1; }
.dm-edit-select { cursor: pointer; }
.dm-edit-select option { background: var(--bg-card, #fff); color: var(--text-main, #1e293b); }
.dm-edit-textarea {
    display: block;
    width: 100%;
    min-height: 130px;
    padding: 13px 14px;
    border: 0;
    outline: 0;
    resize: vertical;
    background: transparent;
    color: var(--text-main, #1e293b);
    font-size: 13px;
    line-height: 1.65;
}
.dm-textarea-wrap {
    display: flex;
    align-items: stretch;
    overflow: hidden;
    border: 1px solid var(--border-color, #cbd5e1);
    border-radius: 10px;
    background: var(--bg-card, #fff);
    transition: border-color .2s ease, box-shadow .2s ease, background-color .25s ease;
}
.dm-textarea-icon {
    display: flex;
    justify-content: center;
    padding-top: 15px;
    flex: 0 0 45px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #6366f1);
    font-size: 15px;
}
.dm-edit-invalid { border-color: #dc2626 !important; }
.dm-input-group:has(.dm-edit-invalid),
.dm-textarea-wrap:has(.dm-edit-invalid) { border-color: #dc2626 !important; }
.dm-edit-field-error { margin-top: 6px; color: #dc2626; font-size: 12px; }
.dm-edit-hint { display: block; margin-top: 7px; color: var(--text-muted, #64748b); font-size: 12px; line-height: 1.5; }

/* Footer actions */
.dm-edit-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 4px;
    padding-top: 21px;
    border-top: 1px solid var(--border-color, #e2e8f0);
}
.dm-edit-submit-btn,
.dm-edit-cancel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 43px;
    padding: 10px 19px;
    border: 0;
    border-radius: 9px;
    color: #fff;
    font-size: 13px;
    font-weight: 650;
    text-decoration: none;
    cursor: pointer;
    transition: all .22s ease;
}
.dm-edit-submit-btn { background: var(--primary, #6366f1); }
.dm-edit-submit-btn:hover {
    background: #4f46e5;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(79, 70, 229, .23);
}
.dm-edit-cancel-btn { background: #64748b; }
.dm-edit-cancel-btn:hover { background: #475569; color: #fff; transform: translateY(-2px); }

/* Helper tip */
.dm-edit-tips {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 17px 19px;
    border: 1px solid var(--border-color, #e2e8f0);
    border-radius: 12px;
    background: var(--bg-card, #fff);
}
.dm-edit-tips-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 36px;
    height: 36px;
    border-radius: 10px;
    background: var(--primary-soft, #eef2ff);
    color: var(--primary, #6366f1);
    font-size: 16px;
}
.dm-edit-tips-title { margin: 1px 0 5px; color: var(--text-main, #1e293b); font-size: 13px; font-weight: 750; }
.dm-edit-tips-text { color: var(--text-muted, #64748b); font-size: 12px; line-height: 1.7; }
.dm-edit-tips-text strong { color: var(--text-main, #1e293b); }

/* Dark mode: follows the admin layout's data-theme setting */
[data-theme="dark"] .dm-edit-card,
[data-theme="dark"] .dm-edit-card-header,
[data-theme="dark"] .dm-edit-tips { background: #1e293b; border-color: #334155; }
[data-theme="dark"] .dm-input-group,
[data-theme="dark"] .dm-textarea-wrap { background: #0f172a; border-color: #334155; }
[data-theme="dark"] .dm-input-icon,
[data-theme="dark"] .dm-textarea-icon { background: rgba(99, 102, 241, .16); color: #a5b4fc; }
[data-theme="dark"] .dm-edit-input,
[data-theme="dark"] .dm-edit-select,
[data-theme="dark"] .dm-edit-textarea { color: #f1f5f9; }
[data-theme="dark"] .dm-edit-select option { background: #0f172a; color: #f1f5f9; }
[data-theme="dark"] .dm-edit-error-alert { background: rgba(239, 68, 68, .12); border-color: rgba(239, 68, 68, .3); color: #fca5a5; }
[data-theme="dark"] .dm-edit-field-error { color: #fca5a5; }
[data-theme="dark"] .dm-edit-footer { border-color: #334155; }
[data-theme="dark"] .dm-edit-tips { box-shadow: none; }

/* Responsive */
@media (max-width: 768px) {
    .dm-edit-header { align-items: stretch !important; flex-direction: column; gap: 14px; }
    .dm-edit-title { font-size: 20px; }
    .dm-edit-back-btn { width: 100%; }
    .dm-edit-card-header { align-items: flex-start; flex-direction: column; padding: 16px 18px; }
    .dm-edit-card-body { padding: 18px; }
    .dm-edit-footer { align-items: stretch; flex-direction: column-reverse; }
    .dm-edit-submit-btn, .dm-edit-cancel-btn { width: 100%; }
}
@media (prefers-reduced-motion: reduce) {
    .dm-edit-page, .dm-edit-error-alert { animation: none; }
    .dm-edit-card, .dm-edit-back-btn, .dm-edit-submit-btn, .dm-edit-cancel-btn, .dm-input-group, .dm-textarea-wrap { transition: none; }
}
</style>
@endpush
