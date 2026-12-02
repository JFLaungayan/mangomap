@extends('layouts.app')
@section('title', 'User Management | Edit')
@section('content')

<div class="users-page container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit User</h2>
        <p class="text-muted mb-0">
            Update the user's account information.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('users.update', $user) }}" method="POST">

                @csrf
                @method('PUT')
                <input type="hidden" name="updated_at" value="{{ $user->updated_at->toISOString() }}">

                @error('conflict')
                    <div class="alert alert-warning" role="alert">{{ $message }}</div>
                @enderror

                {{-- Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        value="{{ old('username', $user->username) }}"
                    >

                    @error('username')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                    >

                    @error('email')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label for="role" class="form-label fw-semibold">
                        Role
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select"
                    >
                        <option
                            value="Admin"
                            {{ old('role', $user->role) === 'Admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                        <option
                            value="Staff"
                            {{ old('role', $user->role) === 'Staff' ? 'selected' : '' }}
                        >
                            Staff
                        </option>
                    </select>

                    @error('role')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="form-select"
                    >
                        <option
                            value="Active"
                            {{ old('status', $user->status) === 'Active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="Inactive"
                            {{ old('status', $user->status) === 'Inactive' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <a
                        href="{{ route('users.index') }}"
                        class="btn btn-sm btn-secondary text-white"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-sm btn-success text-white"
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
