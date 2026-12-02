
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | WebDev LMS</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="register-page">
        <section class="register-info">
            <div class="register-brand">
<div class="register-brand">
    <div class="register-brand-icon">&lt;/&gt;</div>
    <span>WebDev LMS</span>
</div>            </div>

            <div class="register-intro">
                <h1>Mulai perjalananmu,<br>
                    <span>bangun masa depan.</span>
                </h1>
                <p>
                    Kuasai HTML, CSS, dan JavaScript melalui materi,
                    tantangan coding, serta pengalaman belajar yang seru.
                </p>
            </div>

            <div class="register-benefits">
                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    <span>Materi terstruktur</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    <span>Target belajar</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    <span>Coding challenge</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-check">✓</span>
                    <span>Gamifikasi</span>
                </div>
            </div>

            <div class="register-showcase">
                <div class="showcase-top">
                    <div>
                        <span class="showcase-label">YOUR LEARNING SPACE</span>
                        <h3>Belajar sambil membangun.</h3>
                        <p>Idemu, kreativitasmu, kode pertamamu.</p>
                    </div>
                    <div class="showcase-icon">&lt;/&gt;</div>
                </div>

                <div class="code-preview">
                    <div class="code-preview-header">
                        <div class="window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <span>hello-world.html</span>
                        <span class="code-status">HTML</span>
                    </div>

                    <pre><code><span class="code-purple">&lt;h1&gt;</span>
  Halo, Web Developer!
<span class="code-purple">&lt;/h1&gt;</span>
<span class="code-pink">&lt;p&gt;</span>
  Perjalananku dimulai di sini.
<span class="code-pink">&lt;/p&gt;</span></code></pre>
                </div>

                <div class="showcase-bottom">
                    <div class="showcase-stat">
                        <span class="stat-icon">✦</span>
                        <div>
                            <strong>Learn</strong>
                            <small>Pahami materi</small>
                        </div>
                    </div>
                    <div class="showcase-stat">
                        <span class="stat-icon">⌘</span>
                        <div>
                            <strong>Practice</strong>
                            <small>Latihan coding</small>
                        </div>
                    </div>
                    <div class="showcase-stat">
                        <span class="stat-icon">↗</span>
                        <div>
                            <strong>Grow</strong>
                            <small>Lihat progres</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="register-form-wrap">
            <form action="{{ route('register.store') }}"
                  method="POST"
                  class="register-form">

                @csrf

                <div class="register-form-heading">
                    <div class="eyebrow">GABUNG BERSAMA KAMI</div>
                    <h2>Buat akun baru</h2>
                    <p class="subtitle">
                        Satu langkah kecil untuk memulai perjalanan web development-mu.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="register-alert">
                        Periksa kembali data yang kamu masukkan.
                    </div>
                @endif

                <div class="form-group">
                    <label for="name">Nama lengkap</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <div class="register-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="register-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="register-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit">Daftar sekarang <span>→</span></button>

                <div class="register-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </div>

            </form>
        </section>
    </main>
</body>
</html>
