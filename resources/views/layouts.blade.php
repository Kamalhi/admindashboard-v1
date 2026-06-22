<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Boxicon --}}
    <!-- Basic Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/basic/boxicons.min.css" rel="stylesheet">
    <!-- Filled Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/filled/boxicons-filled.min.css" rel="stylesheet">
    <!-- Brand Icons -->
    <link href="https://cdn.boxicons.com/3.0.8/fonts/brands/boxicons-brands.min.css" rel="stylesheet">
</head>

<body class="">
    <nav>
        @include('pages.navbar')
    </nav>
    <div class="content">
        @yield('content')
    </div>

    {{-- Modal Login --}}
    <div class="modal-overlay {{ $errors->login->any() ? 'show' : '' }}" id="modal-login">
        <div class="modal-wrap login">
            <span class="modal-close"
                onclick="document.getElementById('modal-login').classList.remove('show')">&times;</span>
            <div class="login-case">
                <h2>Masuk</h2>
                <form action="{{ route('login.post') }}" method="POST" class="form-auth">
                    @csrf
                    <div class="email-login">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="email@example.com">

                        @if ($errors->login->has('email'))
                            <small>{{ $errors->login->first('email') }}</small>
                        @endif
                    </div>
                    <div class="password-login">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="••••••••">
                    </div>
                    <div class="btn-masuk">
                        <button type="submit">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Register --}}
    <div class="modal-overlay {{ $errors->register->any() ? 'show' : '' }}" id="modal-register">
        <div class="modal-wrap daftar">
            <span class="modal-close"
                onclick="document.getElementById('modal-register').classList.remove('show')">&times;</span>
            <div class="daftar-case">
                <h2>Daftar</h2>
                <form action="{{ route('register') }}" method="POST" class="form-auth">
                    @csrf
                    <div class="nama-daftar">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap">
                        @if ($errors->register->has('name'))
                            <small>{{ $errors->register->first('name') }}</small>
                        @endif
                    </div>
                    <div class="email-daftar">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="email@example.com">
                        @if ($errors->register->has('email'))
                            <small>{{ $errors->register->first('email') }}</small>
                        @endif
                    </div>
                    <div class="group-pw">
                        <div class="password-daftar">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Min. 8 karakter">
                        </div>

                        <div class="konfirmpw-daftar">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password">
                            @if ($errors->register->has('password'))
                                <small>{{ $errors->register->first('password') }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="btn-daftar">
                        <button type="submit">Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
