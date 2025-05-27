@extends('layouts.app')

@section('content')
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <div class="col-md-8 mt-4">
                <div class="card shadow">
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="col-md-8 mt-4">
                <div class="card shadow">
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- OTP Verification Modal -->
<div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="otpModalLabel">
                    <i class="bi bi-shield-check text-primary"></i>
                    Email Verification Required
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('profile.verify-email-otp') }}" id="otpForm">
                @csrf
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-envelope-check text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>

                    @if (session('pending_email_change'))
                        <div class="alert alert-info">
                            <strong>Email Change Verification</strong><br>
                            We've sent a verification code to: <strong>{{ session('pending_email_change') }}</strong>
                        </div>
                    @endif

                    @if (session('status') === 'otp-sent')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i>
                            Verification code sent successfully!
                        </div>
                    @endif

                    <p class="text-muted text-center mb-4">
                        Please enter the 6-digit verification code sent to your email address to confirm the changes.
                    </p>

                    <div class="mb-3">
                        <label for="otp" class="form-label">Verification Code</label>
                        <input type="text" 
                               class="form-control form-control-lg text-center @error('otp') is-invalid @enderror" 
                               id="otp" 
                               name="otp" 
                               placeholder="000000"
                               maxlength="6"
                               pattern="[0-9]{6}"
                               autocomplete="off"
                               style="letter-spacing: 0.5rem; font-family: 'Courier New', monospace;">
                        @error('otp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i>
                            Code expires in 10 minutes
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="verifyBtn">
                        <i class="bi bi-check-lg"></i>
                        Verify & Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Resend OTP Modal -->
<div class="modal fade" id="resendOtpModal" tabindex="-1" aria-labelledby="resendOtpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resendOtpModalLabel">Resend Verification Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Didn't receive the verification code?</p>
                <p class="text-muted small">Check your spam folder or click below to resend.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form method="POST" action="{{ route('profile.send-verification-otp') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise"></i>
                        Resend Code
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show OTP modal if there's a session flag
    @if(session('otp-modal'))
        var otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
        otpModal.show();
    @endif

    // Show OTP modal if there are OTP validation errors
    @if($errors->has('otp'))
        var otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
        otpModal.show();
    @endif

    // OTP input formatting
    const otpInput = document.getElementById('otp');
    const verifyBtn = document.getElementById('verifyBtn');

    if (otpInput) {
        // Auto-format OTP input
        otpInput.addEventListener('input', function(e) {
            // Remove any non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Limit to 6 digits
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }

            // Enable/disable verify button
            if (verifyBtn) {
                if (this.value.length === 6) {
                    verifyBtn.disabled = false;
                    verifyBtn.classList.remove('btn-secondary');
                    verifyBtn.classList.add('btn-primary');
                } else {
                    verifyBtn.disabled = true;
                    verifyBtn.classList.remove('btn-primary');
                    verifyBtn.classList.add('btn-secondary');
                }
            }
        });

        // Auto-focus on modal show
        document.getElementById('otpModal').addEventListener('shown.bs.modal', function() {
            otpInput.focus();
        });

        // Handle paste events
        otpInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const numericPaste = paste.replace(/[^0-9]/g, '').substring(0, 6);
            this.value = numericPaste;
            this.dispatchEvent(new Event('input'));
        });
    }

    // Add resend link to OTP modal footer
    const otpModalFooter = document.querySelector('#otpModal .modal-footer');
    if (otpModalFooter) {
        const resendLink = document.createElement('button');
        resendLink.type = 'button';
        resendLink.className = 'btn btn-link btn-sm';
        resendLink.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Didn\'t receive code?';
        resendLink.onclick = function() {
            var resendModal = new bootstrap.Modal(document.getElementById('resendOtpModal'));
            bootstrap.Modal.getInstance(document.getElementById('otpModal')).hide();
            resendModal.show();
        };
        otpModalFooter.insertBefore(resendLink, otpModalFooter.firstChild);
    }

    // Handle form submission with loading state
    document.getElementById('otpForm').addEventListener('submit', function() {
        const submitBtn = document.getElementById('verifyBtn');
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
        submitBtn.disabled = true;
    });
});
</script>
@endpush

@push('styles')
<style>
.modal-dialog-centered {
    min-height: calc(100vh - 3.5rem);
}

#otp:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    border-color: #86b7fe;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.modal-content {
    animation: pulse 0.3s ease-in-out;
}
</style>
@endpush
@endsection