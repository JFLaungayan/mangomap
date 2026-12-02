@extends('layouts.app')
@section('title', 'User Management | Create')
@section('content')

<div class="users-page container py-4">

<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">

        <div class="card shadow-sm border-0">

            <div class="card-body p-4">

                {{-- Validation errors --}}
                @if ($errors->any())
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: 'Unable to create user',
                                text: @json($errors->first()),
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true
                            });
                        });
                    </script>
                @endif

                <form action="{{ route('users.store') }}" method="POST" id="createUserForm">
                    @csrf

                    {{-- Username --}}
                    <div class="mb-3">
                        <label for="username" class="form-label">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username') }}"
                            required
                            autocomplete="username"
                        >

                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password --}}
<div class="mb-3">

    <label for="createPassword" class="form-label">
        Password
    </label>

    <div class="input-group">

        <input
            type="password"
            name="password"
            id="createPassword"
            class="form-control password-input"
            required
        >

        <button
            type="button"
            class="btn btn-outline-secondary password-toggle"
            aria-label="Show password"
        >
            <span class="material-icons password-icon">
                visibility_off
            </span>
        </button>

    </div>

    @error('password')
        <div class="text-danger small mt-1">
            {{ $message }}
        </div>
    @enderror

    <div class="form-text">
        Password must be at least 8 characters.
    </div>

</div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label for="role" class="form-label">
                            Role
                        </label>

                        <select
                            name="role"
                            id="role"
                            class="form-select @error('role') is-invalid @enderror"
                            required
                        >
                         <option
                              value="Staff"
                              {{ old('role') == 'Staff' ? 'selected' : '' }}
                         >
                                Staff
                         </option>
                         <option
                              value="Admin"
                              {{ old('role') == 'Admin' ? 'selected' : '' }}
                         >
                              Admin
                         </option>

                            
                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >

                            <option
                                value="Active"
                                {{ old('status') == 'Active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="Inactive"
                                {{ old('status') == 'Inactive' ? 'selected' : '' }}
                            >
                                Inactive
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="{{ route('users.index') }}"
                            class="btn btn-sm btn-secondary text-white"
                            id="cancelButton"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn btn-sm btn-success text-white"
                            id="createButton"
                        >
                            <span id="createButtonText">
                                Create User
                            </span>

                            <span
                                id="createSpinner"
                                class="spinner-border spinner-border-sm d-none"
                                role="status"
                                aria-hidden="true"
                            ></span>
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

</div>

@push('scripts')
    @vite('resources/js/users/forms.js')
@endpush

@endsection
