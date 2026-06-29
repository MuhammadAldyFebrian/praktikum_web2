<div class="card shadow profile-card mb-4">

    <div class="profile-header">

        <h5 class="mb-0">

            <i class="bi bi-pencil-square me-2"></i>

            Informasi Akun

        </h5>

    </div>

    <div class="card-body">

        {{-- Form Update Profile --}}
        <form
            id="profile-form"
            action="{{ route('profile.update') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        <i class="bi bi-person-fill me-2"></i>

                        Nama Lengkap

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}">

                    @error('name')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">

                        <i class="bi bi-envelope-fill me-2"></i>

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}">

                    @error('email')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    <i class="bi bi-camera-fill me-2"></i>

                    Foto Profile

                </label>

                <input
                    id="photo"
                    type="file"
                    name="photo"
                    class="form-control @error('photo') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png">

                <small class="text-muted">

                    Format yang diperbolehkan:
                    JPG, JPEG, PNG (Maksimal 2 MB)

                </small>

                @error('photo')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

        </form>

        {{-- Tombol --}}
        <div class="d-flex justify-content-center align-items-center gap-3 mt-4">

            <button
                type="submit"
                form="profile-form"
                class="btn btn-primary px-4">

                <i class="bi bi-check-circle-fill me-2"></i>

                Simpan Perubahan

            </button>

            @if($user->photo)

                <form
                    id="delete-photo-form"
                    action="{{ route('profile.photo.delete') }}"
                    method="POST"
                    class="m-0">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-outline-danger px-4">

                        <i class="bi bi-trash-fill me-2"></i>

                        Hapus Foto

                    </button>

                </form>

            @endif

        </div>

    </div>

</div>
