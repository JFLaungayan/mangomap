@extends('layouts.app')

@section('title', 'User Management')
@section('content')

<div class="users-page container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-muted mb-0">Manage system users and their accounts.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-success px-4">
            <span class="user-create-icon material-icons align-middle">
                person_add
            </span>
            Create User
        </a>
    </div>

{{-- Search & Filters --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
<div class="row g-3">

<div class="col-md-4">
    <label class="form-label small fw-semibold">
        Search
    </label>

    <div class="position-relative">

        <input
            type="text"
            id="user-search"
            class="form-control"
            placeholder="Search username or email..."
        >

        <div
            id="search-loading"
            class="position-absolute top-50 end-0 translate-middle-y me-3 d-none"
        >
            <span class="spinner-border spinner-border-sm text-success"></span>
        </div>

    </div>
</div>

    {{-- Role --}}
    <div class="col-md-2">
        <label class="form-label small fw-semibold">
            Role
        </label>

        <select id="user-role" class="form-select">
            <option value="">All</option>
            <option value="Admin">Admin</option>
            <option value="Staff">Staff</option>
        </select>
    </div>

    {{-- Status --}}
    <div class="col-md-2">
        <label class="form-label small fw-semibold">
            Status
        </label>

        <select id="user-status" class="form-select">
            <option value="">All</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    {{-- Clear --}}
    <div class="col-md-2 d-flex align-items-end ms-md-auto">
        <button
            type="button"
            id="user-clear-button"
            class="btn btn-secondary w-100"
        >
            Clear
        </button>
    </div>

</div>

    </div>
</div>

    {{-- User List Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        {{-- Card Header --}}
        <div class="card-body border-bottom">

<div class="d-flex justify-content-between align-items-center">

    <h5 class="fw-bold mb-0">
        User List
    </h5>

    <x-table-pagination
        :paginator="$users"
        ajax
    />

</div>

        </div>


        {{-- Table --}}
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center text-nowrap">Actions</th>  
                    </tr>

                </thead>


                <tbody id="user-table-body" data-url="{{ route('users.index') }}">

                    @include('users.partials.user-rows')

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection