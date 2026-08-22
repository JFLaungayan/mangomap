@extends('layouts.app')

@section('title', $user->username . ' | Profile')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Profile</h2>
        <p class="text-muted mb-0">
            Manage your account and application settings.
        </p>
    </div>


    {{-- Profile Header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center">

            <div class="rounded-circle bg-success text-white
                        d-flex align-items-center justify-content-center
                        me-3"
                 style="width: 70px; height: 70px; font-size: 28px;">

                {{ strtoupper(substr($user->username, 0, 1)) }}

            </div>

            <div>
                <h4 class="fw-bold mb-1">
                    {{ $user->username }}
                </h4>

                <p class="text-muted mb-0">
                    {{ $user->role }} · {{ $user->email }}
                </p>
            </div>

        </div>
    </div>


    {{-- Account Information --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-1">
            Account Information
        </h5>

        <p class="text-muted mb-4">
            Update your personal account information.
        </p>

        <form action="{{ route('profile.update') }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="{{ old('username', $user->username) }}"
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}"
                    >

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Role
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $user->role }}"
                        disabled
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">
                        Status
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $user->status }}"
                        disabled
                    >

                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Save Changes
            </button>

        </form>

    </div>

</div>


    {{-- Security --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-1">
                Security
            </h5>

            <p class="text-muted mb-4">
                Manage your account security.
            </p>

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="fw-semibold">
                        Password
                    </div>

                    <div class="text-muted small">
                        Change your account password.
                    </div>
                </div>

                <a
                    href="{{ route('password.change') }}"
                    class="btn btn-outline-success"
                >
                    <span class="material-icons align-middle" style="font-size: 16px;">
                        lock
                    </span>
                    Change Password
                </a>

            </div>

        </div>

    </div>


    {{-- Appearance --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-1">
                Appearance
            </h5>

            <p class="text-muted mb-4">
                Customize how MangoMap looks.
            </p>

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="fw-semibold">
                        Dark Mode
                    </div>

                    <div class="text-muted small">
                        Use a darker color scheme throughout MangoMap.
                    </div>
                </div>

                <div class="form-check form-switch">

                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="darkModeToggle">

                </div>

            </div>

        </div>

    </div>

</div>

@endsection