<div class="card shadow profile-card mb-4">

    <div class="profile-header">

        <h4 class="mb-0">

            <i class="bi bi-person-circle me-2"></i>

            Profile Saya

        </h4>

    </div>

    <div class="card-body text-center">

        <img
            id="preview-image"
            src="{{ $user->photo
                ? asset('storage/profile/'.$user->photo)
                : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0d6efd&color=fff&size=250' }}"
            class="profile-avatar">

        <h3 class="profile-name mt-4">

            {{ $user->name }}

        </h3>

        <p class="profile-email">

            {{ $user->email }}

        </p>

        <div class="mb-3">

            <span class="badge-online ms-2">

                <i class="bi bi-circle-fill me-1"></i>

                Online

            </span>

        </div>

        <div class="row mt-4">

            <div class="col-md-6">

                <div class="border rounded-4 p-3">

                    <h6 class="text-muted mb-1">

                        Bergabung

                    </h6>

                    <strong>

                        {{ $user->created_at->format('d F Y') }}

                    </strong>

                </div>

            </div>

            <div class="col-md-6 mt-3 mt-md-0">

                <div class="border rounded-4 p-3">

                    <h6 class="text-muted mb-1">

                        Status

                    </h6>

                    <strong class="text-success">

                        Aktif

                    </strong>

                </div>

            </div>

        </div>

    </div>

</div>
