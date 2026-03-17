<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <div class="form-group mb-4">
        <label for="update_password_current_password" class="font-weight-semibold">Current Password</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-light">
                    <i class="fas fa-lock text-muted"></i>
                </span>
            </div>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                placeholder="Enter current password"
                required>
        </div>
        @error('current_password', 'updatePassword')
        <small class="text-danger d-block mt-2">{{ $message }}</small>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="update_password_password" class="font-weight-semibold">New Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-key text-muted"></i>
                        </span>
                    </div>
                    <input
                        id="update_password_password"
                        name="password"
                        type="password"
                        class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                        placeholder="Enter new password"
                        required>
                </div>
                @error('password', 'updatePassword')
                <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="update_password_password_confirmation" class="font-weight-semibold">Confirm New Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-check-circle text-muted"></i>
                        </span>
                    </div>
                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="form-control"
                        placeholder="Confirm new password"
                        required>
                </div>
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <p class="text-muted mb-3 mb-md-0 small">
            Use at least 8 characters and choose a strong password.
        </p>

        <button type="submit" class="btn btn-warning px-4">
            <i class="fas fa-sync-alt mr-1"></i>
            Update Password
        </button>
    </div>

    @if (session('status') === 'password-updated')
    <div class="alert alert-success mt-3 mb-0">
        <i class="fas fa-check-circle mr-1"></i>
        Password updated successfully.
    </div>
    @endif
</form>