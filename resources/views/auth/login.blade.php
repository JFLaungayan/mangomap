@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<main class="card">

    <section class="form-panel">

        <div class="auth-header">

            <div class="logo">
                <img
                    src="{{ asset('images/favicon.ico') }}"
                    alt="MangoMap Logo"
                >

                <span>MangoMap</span>
            </div>

            <div class="content">
                <h1>Welcome</h1>

                <p class="subtitle">
                    Sign in to access MangoMap.
                </p>
            </div>

        </div>


        <div class="content">

            <div class="alert-container">

            @if(session('error'))

        <div class="login-alert">

            <span>
                {{ session('error') }}
            </span>

            <button
                type="button"
                class="login-alert-close"
                onclick="this.parentElement.remove()"
                aria-label="Close"
            >
                <span class="material-icons">
                    close
                </span>
            </button>

        </div>

    @endif

    @if(request()->boolean('inactive'))
        <div class="login-alert">
            Your account was deactivated. Please contact an administrator.
        </div>
    @endif

</div>


            <form action="{{ route('login') }}" method="POST">

                @csrf


                {{-- Email --}}

                <div class="input-group">

                    <span class="material-icons input-icon">
                        account_circle
                    </span>

                    <input
                        type="email"
                        name="email"
                        placeholder="Example@clsu2.edu.ph"
                        value="{{ old('email') }}"
                        class="{{ $errors->has('email') ? 'input-error' : '' }}"
                        required
                        autofocus
                    >

                    @error('email')
                        <div class="input-error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Password --}}

                <div class="input-group password-group">

                    <span class="material-icons input-icon">
                        lock
                    </span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        class="{{ $errors->has('password') ? 'input-error' : '' }} password-input"
                        required
                    >

                    <button
                    type="button"
                    class="toggle-password password-toggle"
                    aria-label="Show password"
                >
                    <span class="material-icons password-icon">
                        visibility_off
                    </span>
                </button>

                    @error('password')
                        <div class="input-error-text">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Remember Me --}}

                <div class="remember-me-group">

                    <label class="remember-me-label">

                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            value="1"
                        >

                        <span>Remember Me</span>

                    </label>

                </div>


                {{-- Login Button --}}

                <button
                    class="submit-btn"
                    type="submit"
                >
                    Login
                </button>

            </form>

        </div>

    </section>


    <aside class="image-panel">

        <img
            src="{{ asset('images/login-bg.png') }}"
            alt="Login Background"
        >

    </aside>

</main>

@endsection
