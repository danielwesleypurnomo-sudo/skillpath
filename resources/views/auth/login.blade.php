<x-guest-layout>
    {{-- V3.0.0 M0.5 — login dengan kelas Bootstrap SkillPath --}}
    <x-auth-session-status class="mb-3" :status="session('status')" />

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label class="form-check-label small" for="remember_me">{{ __('Remember me') }}</label>
        </div>

        <div class="d-flex align-items-center justify-content-between">
            @if (Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
            @endif
            <button type="submit" class="btn sp-btn-primary px-4">{{ __('Masuk') }}</button>
        </div>

        <hr class="my-4">
        <p class="small text-muted text-center mb-0">
            Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none">Daftar di sini</a>
        </p>
    </form>
</x-guest-layout>
