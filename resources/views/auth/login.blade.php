<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <main>
        <section>
            <h1>Login</h1>
            <p>Silakan masuk ke Sistem Inventaris.</p>

            @if (session('success'))
            <p>{{ session('success') }}</p>
            @endif

            @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div>
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required>
                </div>

                <div>
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required>
                </div>

                <button type="submit">Login</button>
            </form>

            <p>
                Belum punya akun?
                <a href="{{ route('register') }}">
                    Daftar di sini
                </a>
            </p>
        </section>
    </main>
</body>

</html>