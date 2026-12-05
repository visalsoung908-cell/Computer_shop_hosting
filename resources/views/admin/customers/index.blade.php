@extends('layouts.admin')

@section('title', 'Customers')

@section('content')

    <div class="container-fluid py-4 customer-page">

        {{-- ================================
         PAGE HEADER
    ================================= --}}

        <div class="customer-header d-flex justify-content-between align-items-center mb-4">

            <div>

                <h3 class="customer-title mb-1">

                    <i class="bi bi-people-fill"></i>
                    Customers

                </h3>

                <p class="customer-muted mb-0">

                    Manage all system users and administrators

                </p>

            </div>


            <a href="{{ route('admin.customers.create') }}" class="customer-add-btn">

                <i class="bi bi-person-plus-fill"></i>
                Add Customer

            </a>

        </div>


        {{-- ================================
         SUCCESS MESSAGE
    ================================= --}}

        @if (session('success'))
            <div class="alert customer-alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle-fill"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- ================================
         ERROR MESSAGE
    ================================= --}}

        @if (session('error'))
            <div class="alert customer-alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-triangle-fill"></i>

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>
        @endif


        {{-- ================================
         VALIDATION ERRORS
    ================================= --}}

        @if ($errors->any())

            <div class="alert customer-alert-danger">

                <strong>
                    Please fix the following errors:
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- ================================
         TOTAL USERS STAT
    ================================= --}}

        <div class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="customer-stat-card">

                    <div class="customer-stat-body">

                        <div class="customer-stat-icon customer-icon-primary">

                            <i class="bi bi-people-fill"></i>

                        </div>


                        <div>

                            <div class="customer-stat-label">

                                Total Users

                            </div>

                            <h3 class="customer-stat-number">

                                {{ $customers->total() }}

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ================================
         CUSTOMER TABLE
    ================================= --}}

        <div class="customer-table-card">


            {{-- TABLE HEADER --}}

            <div class="customer-table-header">

                <div class="d-flex justify-content-between align-items-center">

                    <h5 class="customer-table-title mb-0">

                        <i class="bi bi-list-ul"></i>
                        All Customers

                    </h5>


                    <span class="customer-table-count">

                        {{ $customers->total() }} Users

                    </span>

                </div>

            </div>


            {{-- TABLE BODY --}}

            <div class="customer-table-body">

                <div class="table-responsive">

                    <table class="customer-table">


                        {{-- TABLE HEAD --}}

                        <thead>

                            <tr>
                                <th class="px-3">
                                    #
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    Address
                                </th>

                                <th>
                                    Role
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Created At
                                </th>

                                <th class="text-center">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        {{-- TABLE BODY --}}

                        <tbody>

                            @forelse($customers as $customer)
                                <tr>


                                    {{-- ID --}}

                                    <td class="px-3">

                                        <span class="customer-id">

                                            {{ $customer->id }}

                                        </span>

                                    </td>


                                    {{-- CUSTOMER --}}

                                    <td>

                                        <div class="customer-info">

                                            @if ($customer->image)
                                                <img src="{{ asset('storage/' . $customer->image) }}"
                                                    alt="{{ $customer->name }}" class="customer-image">
                                            @else
                                                <div class="customer-image-empty">

                                                    <i class="bi bi-person-fill"></i>

                                                </div>
                                            @endif


                                            <div>

                                                <div class="customer-name">

                                                    {{ $customer->name }}

                                                </div>

                                                <small class="customer-id">

                                                    ID: #{{ $customer->id }}

                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- EMAIL --}}

                                    <td>

                                        <span class="customer-email">

                                            {{ $customer->email }}

                                        </span>

                                    </td>


                                    {{-- PHONE --}}

                                    <td>

                                        @if ($customer->phone)
                                            <span class="customer-text">

                                                {{ $customer->phone }}

                                            </span>
                                        @else
                                            <span class="customer-muted-text">
                                                N/A
                                            </span>
                                        @endif

                                    </td>


                                    {{-- ADDRESS --}}

                                    <td>

                                        @if ($customer->address)
                                            <span class="customer-text">

                                                {{ $customer->address }}

                                            </span>
                                        @else
                                            <span class="customer-muted-text">
                                                N/A
                                            </span>
                                        @endif

                                    </td>


                                    {{-- ROLE --}}

                                    <td>

                                        @if ($customer->role === 'admin')
                                            <span class="customer-badge customer-role-admin">

                                                <i class="bi bi-shield-lock-fill"></i>
                                                Admin

                                            </span>
                                        @elseif($customer->role === 'user')
                                            <span class="customer-badge customer-role-user">

                                                <i class="bi bi-person-fill"></i>
                                                User

                                            </span>
                                        @else
                                            <span class="customer-badge customer-role-other">

                                                {{ ucfirst($customer->role) }}

                                            </span>
                                        @endif

                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        @if ($customer->status === 'active')
                                            <span class="customer-badge customer-status-active">

                                                <i class="bi bi-check-circle-fill"></i>
                                                Active

                                            </span>
                                        @elseif($customer->status === 'deactivated')
                                            <span class="customer-badge customer-status-deactive">

                                                <i class="bi bi-x-circle-fill"></i>
                                                Deactivated

                                            </span>
                                        @else
                                            <span class="customer-badge customer-role-other">

                                                {{ ucfirst($customer->status) }}

                                            </span>
                                        @endif

                                    </td>


                                    {{-- CREATED AT --}}

                                    <td>

                                        <small class="customer-muted-text">

                                            {{ $customer->created_at ? $customer->created_at->format('d M Y') : 'N/A' }}

                                        </small>

                                    </td>


                                    {{-- ACTION --}}

                                    <td class="text-center">
                                        <div class="customer-actions">

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                                class="customer-action-btn customer-action-edit" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- DELETE --}}
                                            <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="customer-action-btn customer-action-delete"
                                                    title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty


                                {{-- EMPTY --}}

                                <tr>

                                    <td colspan="9" class="text-center">

                                        <div class="customer-empty">

                                            <div class="customer-empty-icon">

                                                <i class="bi bi-people"></i>

                                            </div>

                                            <h5 class="customer-empty-title">

                                                No Customers Found

                                            </h5>

                                            <p class="customer-empty-text">

                                                There are no users or administrators yet.

                                            </p>


                                            <a href="{{ route('admin.customers.create') }}" class="customer-empty-btn">

                                                <i class="bi bi-person-plus-fill"></i>
                                                Add Customer

                                            </a>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- ================================
             PAGINATION
        ================================= --}}

            @if ($customers->hasPages())
                <div class="customer-table-footer">

                    <div class="customer-pagination-info">

                        Showing

                        <strong>{{ $customers->firstItem() }}</strong>

                        to

                        <strong>{{ $customers->lastItem() }}</strong>

                        of

                        <strong>{{ $customers->total() }}</strong>

                        users

                    </div>


                    <div class="customer-pagination">

                        {{ $customers->links() }}

                    </div>

                </div>
            @endif


        </div>

    </div>

@endsection
[10/14/2026 2:55 PM] Soung Visal: {{-- =========================================================
    CSS
========================================================= --}}

@push('styles')
    <style>
        /* =========================================================
       PAGE
    ========================================================= */

        .customer-page {

            color: var(--text-main);

            animation: customerPageFade .4s ease both;

        }


        @keyframes customerPageFade {

            from {

                opacity: 0;

                transform: translateY(8px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }


        /* =========================================================
       HEADER
    ========================================================= */

        .customer-header {

            gap: 20px;

        }


        .customer-title {

            color: var(--text-main);

            font-size: 22px;

            font-weight: 700;

            letter-spacing: -.2px;

        }


        .customer-title i {

            color: var(--primary);

            margin-right: 6px;

            transition: transform .25s ease;

        }


        .customer-title:hover i {

            transform: scale(1.1) rotate(-5deg);

        }


        .customer-muted {

            color: var(--text-muted);

            font-size: 13px;

        }


        /* =========================================================
       ADD BUTTON
    ========================================================= */

        .customer-add-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            padding: 9px 16px;

            min-height: 40px;

            border-radius: 9px;

            background: var(--primary);

            color: #fff;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;

            box-shadow: 0 4px 12px rgba(79, 70, 229, .2);

            transition:
                background-color .25s ease,
                transform .25s ease,
                box-shadow .25s ease;

        }


        .customer-add-btn:hover {

            background: #4338ca;

            color: #fff;

            transform: translateY(-2px);

            box-shadow: 0 8px 18px rgba(79, 70, 229, .3);

        }


        .customer-add-btn:active {

            transform: translateY(0) scale(.97);

        }


        /* =========================================================
       ALERTS
    ========================================================= */

        .customer-alert-success,
        .customer-alert-danger {

            display: flex;

            align-items: center;

            gap: 9px;

            border-radius: 10px;

            font-size: 13px;

            animation: customerAlert .35s ease both;

        }


        .customer-alert-success {

            background: #ecfdf5;

            color: #065f46;

            border: 1px solid #a7f3d0;

        }


        .customer-alert-danger {

            background: #fef2f2;

            color: #991b1b;

            border: 1px solid #fecaca;

        }


        @keyframes customerAlert {

            from {

                opacity: 0;

                transform: translateY(-7px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }


        /* =========================================================
       STAT CARD
    ========================================================= */

        .customer-stat-card {

            background: var(--bg-card);

            border: 1px solid var(--border-color);

            border-radius: 14px;

            overflow: hidden;

            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

            transition:
                background-color .3s ease,
                border-color .3s ease,
                box-shadow .3s ease,
                transform .25s ease;

        }


        .customer-stat-card:hover {

            transform: translateY(-3px);

            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);

        }


        .customer-stat-body {

            display: flex;

            align-items: center;

            gap: 15px;

            padding: 20px 22px;

        }


        .customer-stat-icon {

            width: 54px;

            height: 54px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            font-size: 22px;

            flex-shrink: 0;

            transition: transform .3s ease;

        }


        .customer-stat-card:hover .customer-stat-icon {

            transform: scale(1.08) rotate(3deg);

        }


        .customer-icon-primary {

            background: rgba(79, 70, 229, .12);

            color: #4f46e5;

        }


        .customer-stat-label {

            color: var(--text-muted);

            font-size: 13px;

            font-weight: 500;

            margin-bottom: 3px;

        }


        .customer-stat-number {

            color: var(--text-main);

            font-size: 26px;
            [10/14/2026 2: 55 PM] Soung Visal: font-weight: 700;

            margin: 0;

        }


        /* =========================================================
       TABLE CARD
    ========================================================= */

        .customer-table-card {

            background: var(--bg-card);

            border: 1px solid var(--border-color);

            border-radius: 14px;

            overflow: hidden;

            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

            transition:
                background-color .3s ease,
                border-color .3s ease,
                box-shadow .3s ease;

        }


        .customer-table-card:hover {

            box-shadow: 0 8px 25px rgba(15, 23, 42, .07);

        }


        .customer-table-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 16px 22px;

            border-bottom: 1px solid var(--border-color);

            background: var(--bg-card);

        }


        .customer-table-title {

            display: flex;

            align-items: center;

            gap: 8px;

            color: var(--text-main);

            font-size: 16px;

            font-weight: 700;

        }


        .customer-table-title i {

            color: var(--primary);

        }


        .customer-table-count {

            display: inline-flex;

            align-items: center;

            padding: 4px 10px;

            border-radius: 6px;

            background: var(--primary-soft);

            color: var(--primary);

            font-size: 12px;

            font-weight: 700;

        }


        .customer-table-body {

            padding: 0;

        }


        /* =========================================================
       TABLE
    ========================================================= */

        .customer-table {

            width: 100%;

            border-collapse: separate;

            border-spacing: 0;

            color: var(--text-main);

        }


        .customer-table thead {

            background: #f8fafc;

        }


        .customer-table thead th {

            padding: 12px;

            color: #64748b;

            font-size: 11px;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: .4px;

            white-space: nowrap;

            border-bottom: 1px solid var(--border-color);

        }


        .customer-table tbody td {

            padding: 12px;

            border-bottom: 1px solid var(--border-color);

            vertical-align: middle;

            font-size: 13px;

            background: var(--bg-card);

            transition: background-color .2s ease;

        }


        .customer-table tbody tr:hover td {

            background: var(--primary-soft);

        }


        .customer-table tbody tr:last-child td {

            border-bottom: 0;

        }


        /* =========================================================
       CUSTOMER INFO
    ========================================================= */

        .customer-info {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .customer-image {

            width: 42px;

            height: 42px;

            border-radius: 50%;

            object-fit: cover;

            border: 2px solid var(--border-color);

            flex-shrink: 0;

        }


        .customer-image-empty {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: var(--primary-soft);

            color: var(--primary);

            font-size: 16px;

            flex-shrink: 0;

        }


        .customer-name {

            color: var(--text-main);

            font-weight: 600;

            font-size: 13px;

        }


        .customer-email {

            color: var(--text-main);

            font-size: 13px;

        }


        .customer-id {

            color: var(--text-muted);

            font-size: 11px;

        }


        .customer-text {

            color: var(--text-main);

            font-size: 12px;

        }


        .customer-muted-text {

            color: var(--text-muted);

            font-size: 12px;

        }


        /* =========================================================
       BADGES
    ========================================================= */

        .customer-badge {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 4px 10px;

            border-radius: 6px;

            font-size: 11px;

            font-weight: 700;

            white-space: nowrap;

        }


        .customer-role-admin {

            background: #1e293b;

            color: #fff;

        }


        .customer-role-user {

            background: var(--primary-soft);

            color: var(--primary);

        }


        .customer-role-other {

            background: #e2e8f0;

            color: #475569;

        }


        .customer-status-active {

            background: #d1fae5;

            color: #047857;

        }


        .customer-status-deactive {

            background: #fee2e2;

            color: #b91c1c;

        }

        
        /* =========================================================
       ACTIONS
    ========================================================= */

        .customer-actions {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 5px;

        }


        .customer-actions form {

            margin: 0;

            padding: 0;

        }


        .customer-action-btn {

            width: 30px;

            height: 30px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 7px;

            background: transparent;

            text-decoration: none;

            border: 1px solid;

            font-size: 12px;

            cursor: pointer;

            transition:
                background-color .2s ease,
                color .2s ease,
                border-color .2s ease,
                transform .2s ease,
                box-shadow .2s ease;

        }


        .customer-action-btn:hover {

            transform: translateY(-2px);

        }


        .customer-action-btn:active {

            transform: translateY(0) scale(.94);

        }


        .customer-action-view {

            color: #0891b2;

            border-color: #a5f3fc;

        }


        .customer-action-view:hover {

            background: #cffafe;

            color: #0e7490;

            box-shadow: 0 4px 8px rgba(6, 182, 212, .15);

        }


        .customer-action-edit {

            color: #4f46e5;

            border-color: #c7d2fe;

        }


        .customer-action-edit:hover {

            background: #e0e7ff;

            color: #4338ca;

            box-shadow: 0 4px 8px rgba(79, 70, 229, .15);

        }


        .customer-action-delete {

            color: #dc2626;

            border-color: #fecaca;

        }


        .customer-action-delete:hover {

            background: #fee2e2;

            color: #b91c1c;

            box-shadow: 0 4px 8px rgba(220, 38, 38, .15);

        }


        /* =========================================================
       EMPTY STATE
    ========================================================= */

        .customer-empty {

            padding: 50px 20px;

            text-align: center;

        }


        .customer-empty-icon {

            width: 64px;

            height: 64px;

            margin: 0 auto 14px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #f1f5f9;

            color: #94a3b8;

            font-size: 26px;

            animation: customerEmptyFloat 2.5s ease-in-out infinite;

        }


        @keyframes customerEmptyFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }

        }


        .customer-empty-title {

            color: var(--text-main);

            font-size: 15px;

            font-weight: 600;

            margin: 0 0 6px;

        }


        .customer-empty-text {

            color: var(--text-muted);

            font-size: 13px;

            margin: 0 0 16px;

        }


        .customer-empty-btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 7px;

            padding: 9px 16px;

            border-radius: 9px;

            background: var(--primary);

            color: #fff;

            text-decoration: none;

            font-size: 13px;

            font-weight: 600;

            transition: all .25s ease;

        }


        .customer-empty-btn:hover {

            background: #4338ca;

            color: #fff;

            transform: translateY(-2px);

            box-shadow: 0 6px 15px rgba(79, 70, 229, .25);

        }


        /* =========================================================
       PAGINATION
    ========================================================= */

        .customer-table-footer {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;

            flex-wrap: wrap;

            padding: 16px 22px;

            border-top: 1px solid var(--border-color);

            background: var(--bg-card);

        }


        .customer-pagination-info {

            color: var(--text-muted);

            font-size: 12px;

        }


        .customer-pagination-info strong {

            color: var(--text-main);

        }


        .customer-pagination {

            display: flex;

            align-items: center;

        }


        /* =========================================================
       DARK MODE
    ========================================================= */

        [data-theme="dark"] .customer-stat-card {

            background: #1e293b;

            border-color: #334155;

        }


        [data-theme="dark"] .customer-table-card {

            background: #1e293b;

            border-color: #334155;

            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);

        }


        [data-theme="dark"] .customer-table-header {

            background: #1e293b;

            border-color: #334155;

        }

        [10/14/2026 2:55 PM] Soung Visal: [data-theme="dark"] .customer-table-footer {

            background: #1e293b;

            border-color: #334155;

        }


        [data-theme="dark"] .customer-table thead {

            background: #0b1120;

        }


        [data-theme="dark"] .customer-table thead th {

            color: #94a3b8;

            border-color: #334155;

        }


        [data-theme="dark"] .customer-table tbody td {

            background: #1e293b;

            color: #f1f5f9;

            border-color: #334155;

        }


        [data-theme="dark"] .customer-table tbody tr:hover td {

            background: rgba(99, 102, 241, .12);

        }


        [data-theme="dark"] .customer-name,
        [data-theme="dark"] .customer-email,
        [data-theme="dark"] .customer-text {

            color: #f1f5f9;

        }


        [data-theme="dark"] .customer-image {

            border-color: #334155;

        }


        [data-theme="dark"] .customer-image-empty {

            background: rgba(99, 102, 241, .15);

            color: #a5b4fc;

        }


        [data-theme="dark"] .customer-role-admin {

            background: #475569;

        }


        [data-theme="dark"] .customer-role-user {

            background: rgba(99, 102, 241, .15);

            color: #a5b4fc;

        }


        [data-theme="dark"] .customer-role-other {

            background: #334155;

            color: #cbd5e1;

        }


        [data-theme="dark"] .customer-status-active {

            background: rgba(16, 185, 129, .15);

            color: #6ee7b7;

        }


        [data-theme="dark"] .customer-status-deactive {

            background: rgba(239, 68, 68, .15);

            color: #fca5a5;

        }


        [data-theme="dark"] .customer-action-view {

            color: #67e8f9;

            border-color: #164e63;

        }


        [data-theme="dark"] .customer-action-view:hover {

            background: rgba(6, 182, 212, .15);

            color: #a5f3fc;

        }


        [data-theme="dark"] .customer-action-edit {

            color: #a5b4fc;

            border-color: #3730a3;

        }


        [data-theme="dark"] .customer-action-edit:hover {

            background: rgba(99, 102, 241, .15);

            color: #c7d2fe;

        }


        [data-theme="dark"] .customer-action-delete {

            color: #fca5a5;

            border-color: #7f1d1d;

        }


        [data-theme="dark"] .customer-action-delete:hover {

            background: rgba(239, 68, 68, .15);

            color: #fecaca;

        }


        [data-theme="dark"] .customer-empty-icon {

            background: #0f172a;

            color: #64748b;

        }


        [data-theme="dark"] .customer-alert-success {

            background: rgba(16, 185, 129, .12);

            color: #6ee7b7;

            border-color: rgba(16, 185, 129, .3);

        }


        [data-theme="dark"] .customer-alert-danger {

            background: rgba(239, 68, 68, .12);

            color: #fca5a5;

            border-color: rgba(239, 68, 68, .3);

        }


        [data-theme="dark"] .pagination .page-link {

            background: #0f172a;

            border-color: #334155;

            color: #f1f5f9;

        }


        [data-theme="dark"] .pagination .page-link:hover {

            background: #1e293b;

            color: #fff;

        }


        [data-theme="dark"] .pagination .page-item.active .page-link {

            background: var(--primary);

            border-color: var(--primary);

            color: #fff;

        }


        [data-theme="dark"] .pagination .page-item.disabled .page-link {

            background: #0b1120;

            border-color: #334155;

            color: #64748b;

        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 992px) {

            .customer-table {

                min-width: 1100px;

            }

        }


        @media (max-width: 768px) {

            .customer-header {

                align-items: flex-start !important;

                flex-direction: column;

                gap: 15px;

            }


            .customer-title {

                font-size: 20px;

            }


            .customer-add-btn {

                width: 100%;

            }


            .customer-stat-body {

                padding: 16px 18px;

            }


            .customer-stat-number {

                font-size: 22px;

            }


            .customer-table-footer {

                flex-direction: column;

                align-items: flex-start;

                padding: 14px 18px;

            }

        }


        /* =========================================================
       REDUCE MOTION
    ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            .customer-page,
            .customer-alert-success,
            .customer-alert-danger,
            .customer-empty-icon {

                animation: none;

            }

           .customer-stat-card,
            .customer-stat-icon,
            .customer-table-card,
            .customer-table tbody td,
            .customer-action-btn,
            .customer-add-btn,
            .customer-empty-btn {

                transition: none;

            }

        }
    </style>
@endpush
