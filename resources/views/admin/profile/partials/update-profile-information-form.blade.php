<form method="POST" action="{{ route('admin.profile.update') }}">
    @csrf
    @method('PATCH')

    <div class="row">
        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="name" class="font-weight-semibold">Full Name</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-user text-muted"></i>
                        </span>
                    </div>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Enter your full name"
                        required>
                </div>
                @error('name')
                <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="email" class="font-weight-semibold">Email Address</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                    </div>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter your email address"
                        required>
                </div>
                @error('email')
                <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>

    <div class="border-top pt-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <p class="text-muted mb-3 mb-md-0 small">
            Keep your profile details accurate for better account management.
        </p>

        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save mr-1"></i>
            Save Changes
        </button>
    </div>

    @if (session('status') === 'profile-updated')
    <div class="alert alert-success mt-3 mb-0">
        <i class="fas fa-check-circle mr-1"></i>
        Profile updated successfully.
    </div>
    @endif
</form>