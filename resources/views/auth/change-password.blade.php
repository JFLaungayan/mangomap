@extends('layouts.app')

@section('title', 'Change Password - MangoMap')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-center">

        <div style="width: 100%; max-width: 650px;">

            {{-- Card --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    {{-- Security Header --}}
                    <div class="d-flex align-items-center mb-4">

                        <div
                            class="d-flex align-items-center justify-content-center rounded-circle bg-success-subtle me-3"
                            style="width: 42px; height: 42px;"
                        >
                            <span
                                class="material-icons text-success"
                                style="font-size: 22px;"
                            >
                                lock
                            </span>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Password Security
                            </div>

                            <div class="text-muted small">
                                Enter your current password and choose a new one.
                            </div>

                        </div>

                    </div>


                    <form
                        action="{{ route('password.update') }}"
                        method="POST"
                    >

                        @csrf


                        {{-- Current Password --}}
                        <div class="mb-3">

                            <label
                                for="current_password"
                                class="form-label fw-semibold"
                            >
                                Current Password
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="current_password"
                                    id="current_password"
                                    class="form-control password-input @error('current_password') is-invalid @enderror"
                                    placeholder="Enter your current password"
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

                            @error('current_password')

                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- New Password --}}
                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label fw-semibold"
                            >
                                New Password
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control password-input @error('password') is-invalid @enderror"
                                    placeholder="Enter your new password"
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

                        </div>


                        {{-- Confirm Password --}}
                        <div class="mb-3">

                            <label
                                for="password_confirmation"
                                class="form-label fw-semibold"
                            >
                                Confirm New Password
                            </label>

                            <div class="input-group">

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control password-input"
                                    placeholder="Re-enter your new password"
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

                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="{{ route('profile') }}"
                                class="btn btn-outline-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                Change Password
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection