<x-guest-layout>
    @if (session('status'))
        <div class="alert alert-success rounded-3 shadow-sm p-3 mb-4">
            {{ session('status') }}
        </div>
    @endif
    
    <div class="text-center">
        <img src="{{ asset('img/FlightAxis11.png') }}" alt="Logo" class="mb-3" style="height: 175px; width: auto;">
    </div>
    
    <h4 class="mb-4 text-center">{{ __('') }}</h4>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="login" class="form-label">{{ __('Email or Username') }}</label>
            <input type="text" class="form-control rounded-pill px-4 py-2" id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username">
            @error('login')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input type="password" class="form-control rounded-pill px-4 py-2" id="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label" for="remember_me">{{ __('Remember me') }}</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none text-muted">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button type="submit" class="btn btn-primary rounded-pill px-4">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>