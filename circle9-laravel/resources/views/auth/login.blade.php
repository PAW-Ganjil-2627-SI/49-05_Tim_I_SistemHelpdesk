
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | IT Support Helpdesk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="text-center mb-4">
                <h2 class="fw-bold text-gold">
                    IT Support / Helpdesk
                </h2>

                <p class="text-github-muted">
                    Login ke akun Anda
                </p>
            </div>

            <div class="card-custom">

                <h4 class="text-center mb-4">
                    Welcome Back
                </h4>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf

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

                    <div class="mb-4">
                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control form-control-github"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-gold"
                                    onclick="togglePassword()">
                                Lihat
                            </button>

                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-custom-gold w-100">
                        Login
                    </button>

                </form>

                <hr class="my-4">

                <p class="text-center text-github-muted mb-2">
                    Belum punya akun?
                </p>

                <a href="{{ route('register') }}"
                   class="btn btn-outline-gold w-100">
                    Daftar Akun
                </a>

            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');

    input.type = input.type === 'password'
        ? 'text'
        : 'password';
}
</script>

</body>
</html>
