<x-guest-layout>
    {{-- V3.0.0 M0.5 — registrasi dengan kelas Bootstrap SkillPath --}}
    @if ($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Nama') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="university" class="form-label">{{ __('Institusi / Universitas') }}</label>
            <input id="university" type="text" name="university" value="{{ old('university', 'Universitas Multimedia Nusantara') }}"
                   class="form-control @error('university') is-invalid @enderror" maxlength="150" autocomplete="organization">
            @error('university') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
            <div class="form-text">Minimal 8 karakter.</div>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label">{{ __('Ulangi Password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn sp-btn-primary w-100 py-2">{{ __('Daftar') }}</button>

        <hr class="my-4">
        <p class="small text-muted text-center mb-0">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
