<div class="card shadow security-card">

    <div class="security-header">

        <h5 class="mb-0">

            <i class="bi bi-shield-lock-fill me-2"></i>

            Keamanan Akun

        </h5>

    </div>

    <div class="card-body">

        <form action="{{ route('profile.password') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    <i class="bi bi-lock-fill me-2"></i>

                    Password Lama

                </label>

                <input
                    type="password"
                    name="current_password"
                    class="form-control @error('current_password') is-invalid @enderror"
                    placeholder="Masukkan password lama">

                @error('current_password')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">

                    <i class="bi bi-key-fill me-2"></i>

                    Password Baru

                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password baru">

                @error('password')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    Konfirmasi Password

                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru">

            </div>

            <div class="text-end">

                <button
                    type="submit"
                    class="btn btn-warning profile-btn">

                    <i class="bi bi-shield-check me-2"></i>

                    Ubah Password

                </button>

            </div>

        </form>

    </div>

</div>
