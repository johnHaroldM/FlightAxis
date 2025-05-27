<section class="mb-5">
    <div class="mb-4">
        <h2 class="h5 fw-medium text-dark">
            {{ __('Profile Information') }}
        </h2>
        <p class="text-muted small">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </div>

    <!-- Success/Status Messages -->
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            {{ __('Profile updated successfully!') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('status') === 'profile-updated-verified')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            {{ __('Profile updated and email verified successfully!') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('status') === 'email-verified')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            {{ __('Email verified successfully!') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('status') === 'verification-otp-sent')
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-envelope-check"></i>
            {{ __('Verification code sent to your email address.') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Profile Update Form -->
    <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">
                {{ __('Email') }}
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && $user->hasVerifiedEmail())
                    <span class="badge bg-success ms-1">
                        <i class="bi bi-check-circle"></i> Verified
                    </span>
                @elseif ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                    <span class="badge bg-warning text-dark ms-1">
                        <i class="bi bi-exclamation-triangle"></i> Unverified
                    </span>
                @endif
            </label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
            
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="form-text text-warning">
                    <i class="bi bi-info-circle"></i>
                    Your current email address is unverified. 
                    <form method="POST" action="{{ route('profile.send-verification-otp') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm p-0 align-baseline text-decoration-underline">
                            Send verification code
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center justify-content-between">
            <button type="submit" class="btn btn-primary" id="saveBtn">
                <i class="bi bi-save"></i>
                {{ __('Save Changes') }}
            </button>

            <div class="text-end">
                @if (session('status') === 'profile-updated' || session('status') === 'profile-updated-verified')
                    <span class="text-success small">
                        <i class="bi bi-check-circle"></i>
                        {{ __('Saved.') }}
                    </span>
                @endif
            </div>
        </div>
    </form>

    <!-- Email Change Notice -->
    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail)
        <div class="mt-4">
            <div class="card border-info">
                <div class="card-body">
                    <h6 class="card-title text-info">
                        <i class="bi bi-info-circle"></i>
                        Email Verification Notice
                    </h6>
                    <p class="card-text small text-muted mb-0">
                        When you change your email address, you'll need to verify it with a code sent to your new email before the changes take effect.
                    </p>
                </div>
            </div>
        </div>
    @endif
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.getElementById('profileForm');
    const saveBtn = document.getElementById('saveBtn');
    const emailInput = document.getElementById('email');
    const originalEmail = '{{ $user->email }}';

    // Handle form submission
    profileForm.addEventListener('submit', function(e) {
        const newEmail = emailInput.value;
        
        // If email is changing, show loading state
        if (newEmail !== originalEmail) {
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending verification code...';
            saveBtn.disabled = true;
        } else {
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
            saveBtn.disabled = true;
        }
    });

    // Email field change indicator
    emailInput.addEventListener('input', function() {
        const newEmail = this.value;
        const saveButton = document.getElementById('saveBtn');
        
        if (newEmail !== originalEmail && newEmail.trim() !== '') {
            saveButton.innerHTML = '<i class="bi bi-envelope-check me-1"></i>Save & Verify Email';
            saveButton.classList.remove('btn-primary');
            saveButton.classList.add('btn-warning');
        } else {
            saveButton.innerHTML = '<i class="bi bi-save"></i> Save Changes';
            saveButton.classList.remove('btn-warning');
            saveButton.classList.add('btn-primary');
        }
    });
});
</script>