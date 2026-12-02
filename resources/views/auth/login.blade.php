
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WebDev LMS</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="hero-panel">
            <div class="hero-content">
                <a href="{{ route('login') }}" class="brand">
                    <span class="brand-icon">&lt;/&gt;</span>
                    <span>WebDev <b>LMS</b></span>
                </a>

                <div class="hero-text">
                    <span class="eyebrow">LEARN · BUILD · GROW</span>

                    <h1>
                        Belajar web development,
                        <span>terencana dan terukur.</span>
                    </h1>

                    <p>
                        Kuasai HTML, CSS, dan JavaScript melalui materi,
                        tantangan coding, serta target belajar yang membantumu
                        berkembang secara konsisten.
                    </p>

                    <div class="feature-list">
                        <span>✓ Materi terstruktur</span>
                        <span>✓ Target belajar</span>
                        <span>✓ Coding challenge</span>
                        <span>✓ Gamifikasi</span>
                    </div>
                </div>

                <div class="code-card">
                    <div class="code-header">
                        <div class="window-dots">
                            <i></i><i></i><i></i>
                        </div>
                        <span>hello-world.html</span>
                        <span class="code-status">HTML</span>
                    </div>

                    <div class="code-body">
                        <div><span class="line">01</span> <span class="purple">&lt;html&gt;</span></div>
                        <div><span class="line">02</span> &nbsp; <span class="purple">&lt;body&gt;</span></div>
                        <div><span class="line">03</span> &nbsp;&nbsp;&nbsp; <span class="pink">&lt;h1&gt;</span>Hello, Developer!<span class="pink">&lt;/h1&gt;</span></div>
                        <div><span class="line">04</span> &nbsp; <span class="purple">&lt;/body&gt;</span></div>
                        <div><span class="line">05</span> <span class="purple">&lt;/html&gt;</span></div>
                    </div>

                    <div class="code-footer">
                        <span>● Keep learning</span>
                        <span>01 / 03</span>
                    </div>
                </div>

                <p class="hero-footer">
                    Your journey to becoming a web developer starts here.
                </p>
            </div>
        </section>

        <section class="form-panel">
            <div class="login-card">
                <div class="mobile-brand">
                    <span class="brand-icon">&lt;/&gt;</span>
                    <span>WebDev <b>LMS</b></span>
                </div>

                <div class="welcome-icon">✦</div>
                <p class="form-label">SELAMAT DATANG KEMBALI</p>
                <h2>Login ke akunmu</h2>

                <p class="form-description">
                    Lanjutkan perjalanan belajarmu dan capai target berikutnya.
                </p>

                <form id="loginForm" action="{{ route('login.store') }}" method="POST">
    @csrf

                   <div class="form-group">
    <label for="email">Email</label>
    <input
        type="email"
        id="email"
        name="email"
        placeholder="nama@email.com"
        value="{{ old('email') }}"
        autocomplete="email"
        required
    >

    @error('email')
        <small class="register-error">{{ $message }}</small>
    @enderror
</div>

                    <div class="form-group">
                        <div class="label-row">
                            <label for="password">Password</label>
                        </div>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>

                        <a href="#" class="forgot-link"
                           onclick="return false;">
                            Lupa password?
                        </a>
                    </div>

                    <button type="submit" class="login-button">
                        Masuk ke akun <span>→</span>
                    </button>
                </form>

                <div class="divider"><span>atau</span></div>

                <div class="register-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>

                <div class="security-note">
                    <span>⌑</span>
                    Platform belajar untuk tumbuh, satu langkah setiap hari.
                </div>
            </div>
        </section>
    </main>
</body>
</html>
