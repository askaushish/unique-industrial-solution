<form method="POST"
    action="{{ route('admin.profile.destroy') }}"
    onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
    @csrf
    @method('DELETE')

    <p class="text-muted mb-3">
        Once your account is deleted, all related data may be permanently removed.
        Please enter your password to confirm.
    </p>

    <div class="form-group mb-4">
        <label for="delete_user_password" class="font-weight-semibold">Confirm Password</label>
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-danger text-white">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
            </div>
            <input
                id="delete_user_password"
                name="password"
                type="password"
                class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                placeholder="Enter your password"
                required>
        </div>
        @error('password', 'userDeletion')
        <small class="text-danger d-block mt-2">{{ $message }}</small>
        @enderror
    </div>

    <div class="border-top pt-3 text-right">
        <button type="submit" class="btn btn-danger px-4">
            <i class="fas fa-trash-alt mr-1"></i>
            Delete Account
        </button>
    </div>
</form>