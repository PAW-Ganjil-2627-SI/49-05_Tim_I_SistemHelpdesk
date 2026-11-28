<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | IT Support Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="text-center mb-4">

                <h2 class="fw-bold text-gold">
                    IT Support / Helpdesk
                </h2>

                <p class="text-github-muted">
                    Buat akun baru
                </p>

            </div>

            <div class="card-custom">

                <h4 class="text-center mb-4">
                    Registrasi User
                </h4>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.proses') }}"
                      method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control form-control-github"
                               value="{{ old('name') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control form-control-github"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control form-control-github"
                                   minlength="8"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-gold"
                                    onclick="togglePassword('password')">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Konfirmasi Password
                        </label>

                        <div class="input-group">
                            <input type="password"
                                   name="password_confirmation"
                                   id="password_confirmation"
                                   class="form-control form-control-github"
                                   minlength="8"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-gold"
                                    onclick="togglePassword('password_confirmation')">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-custom-gold w-100">
                        Daftar Sekarang
                    </button>

                </form>

                <hr class="my-4">

                <p class="text-center text-github-muted mb-2">
                    Sudah punya akun?
                </p>

                <a href="{{ route('login') }}"
                   class="btn btn-outline-gold w-100">
                    Kembali ke Login
                </a>

            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);

    input.type = input.type === 'password'
        ? 'text'
        : 'password';
}
</script>

</body>
</html>
