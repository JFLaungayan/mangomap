@extends('layouts.app')

@section('title', $user->username . ' | Profile')

@section('content')

<div class="mm-page">

    {{-- Page Header --}}
    <div class="mm-page-header">
        <h1 class="mm-page-title">Profile</h1>
        <p class="mm-page-subtitle">
            Manage your account details, security, and appearance preferences.
        </p>
    </div>

    {{-- Profile Hero Card --}}
    <div class="mm-card mb-4">
        <div class="mm-card-body d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="mm-avatar">
                    {{ strtoupper(substr($user->username, 0, 1)) }}
                </div>

                <div>
                    <h2 class="h4 fw-bold mb-1" style="color: var(--mm-text);">
                        {{ $user->username }}
                    </h2>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="mm-badge mm-badge-primary">
                            <span class="material-icons" style="font-size: 14px; width: 14px; min-width: 14px;">verified_user</span>
                            {{ $user->role }}
                        </span>
                        <span class="mm-badge mm-badge-neutral">
                            {{ $user->status }}
                        </span>
                        <span class="small" style="color: var(--mm-text-muted);">
                            {{ $user->email }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Grid --}}
    <div class="row g-4">

        {{-- Account Information --}}
        <div class="col-lg-7">
            <div class="mm-card h-100">
                <div class="mm-card-body">
                    <div class="mm-card-header">
                        <div class="mm-icon-badge">
                            <span class="material-icons">person</span>
                        </div>
                        <div>
                            <h3 class="mm-card-title">Account Information</h3>
                            <p class="mm-card-subtitle">Update your personal account details.</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="username" class="mm-label">Username</label>
                                <input
                                    id="username"
                                    type="text"
                                    name="username"
                                    class="form-control mm-input @error('username') is-invalid @enderror"
                                    value="{{ old('username', $user->username) }}"
                                >
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="mm-label">Email</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    class="form-control mm-input @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                >
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="role" class="mm-label">Role</label>
                                <input
                                    id="role"
                                    type="text"
                                    class="form-control mm-input"
                                    value="{{ $user->role }}"
                                    disabled
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="mm-label">Status</label>
                                <input
                                    id="status"
                                    type="text"
                                    class="form-control mm-input"
                                    value="{{ $user->status }}"
                                    disabled
                                >
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="mm-btn-primary">
                                <span class="material-icons">save</span>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Security & Appearance --}}
        <div class="col-lg-5 d-flex flex-column gap-4">

            {{-- Security --}}
            <div class="mm-card">
                <div class="mm-card-body">
                    <div class="mm-card-header">
                        <div class="mm-icon-badge">
                            <span class="material-icons">shield</span>
                        </div>
                        <div>
                            <h3 class="mm-card-title">Security</h3>
                            <p class="mm-card-subtitle">Manage your account security.</p>
                        </div>
                    </div>

                    <div class="mm-setting-row">
                        <div>
                            <div class="mm-setting-title">Password</div>
                            <div class="mm-setting-desc">Change your account password.</div>
                        </div>

                        <a href="{{ route('password.change') }}" class="mm-btn-outline flex-shrink-0">
                            <span class="material-icons">lock</span>
                            Change
                        </a>
                    </div>
                </div>
            </div>

            {{-- Appearance --}}
            <div class="mm-card">
                <div class="mm-card-body">
                    <div class="mm-card-header">
                        <div class="mm-icon-badge">
                            <span class="material-icons">palette</span>
                        </div>
                        <div>
                            <h3 class="mm-card-title">Appearance</h3>
                            <p class="mm-card-subtitle">Customize how MangoMap looks.</p>
                        </div>
                    </div>

                    <div class="mm-setting-row">
                        <div>
                            <div class="mm-setting-title">Dark Mode</div>
                            <div class="mm-setting-desc">Use a darker color scheme throughout MangoMap.</div>
                        </div>

                        <div class="form-check form-switch mm-switch m-0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                id="darkModeToggle"
                                aria-label="Toggle Dark Mode"
                            >
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
