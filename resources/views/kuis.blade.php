
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Kuis & Tantangan | WebDev LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kuis.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">

</head>

<body class="materi-page quiz-page">

@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Pengguna';
    $initial = mb_strtoupper(mb_substr($userName, 0, 1));

    $activities = [

        [
            'id' => 'quiz-html',
            'type' => 'quiz',
            'topic' => 'html',
            'name' => 'HTML',
            'title' => 'Kuis HTML Dasar',
            'description' => 'Uji pemahamanmu tentang struktur dan elemen HTML.',
            'duration' => '10 menit',
            'difficulty' => 'Pemula',
            'points' => 50,
            'icon' => '</>',
            'questions' => [
                [
                    'question' => 'Apa kepanjangan dari HTML?',
                    'options' => [
                        'HyperText Markup Language',
                        'Hyper Transfer Machine Language',
                        'HighText Markdown Language',
                        'Home Tool Markup Language'
                    ],
                    'answer' => 0,
                    'explanation' => 'HTML adalah HyperText Markup Language, yaitu bahasa markup untuk menyusun struktur halaman web.'
                ],
                [
                    'question' => 'Elemen HTML untuk membuat judul utama adalah ...',
                    'options' => ['<p>', '<h1>', '<title>', '<head>'],
                    'answer' => 1,
                    'explanation' => 'Elemen h1 digunakan untuk membuat heading tingkat pertama atau judul utama.'
                ],
                [
                    'question' => 'Tag untuk membuat paragraf adalah ...',
                    'options' => ['<p>', '<br>', '<div>', '<span>'],
                    'answer' => 0,
                    'explanation' => 'Elemen p digunakan untuk membuat paragraf.'
                ],
                [
                    'question' => 'Apa fungsi atribut href pada elemen a?',
                    'options' => [
                        'Mengubah warna teks',
                        'Menampilkan gambar',
                        'Menentukan alamat tujuan tautan',
                        'Mengatur ukuran halaman'
                    ],
                    'answer' => 2,
                    'explanation' => 'Atribut href menentukan URL tujuan sebuah tautan.'
                ],
                [
                    'question' => 'Atribut untuk memberikan teks alternatif pada gambar adalah ...',
                    'options' => ['src', 'alt', 'href', 'class'],
                    'answer' => 1,
                    'explanation' => 'Atribut alt memberikan deskripsi alternatif pada gambar.'
                ]
            ]
        ],

        [
            'id' => 'quiz-css',
            'type' => 'quiz',
            'topic' => 'css',
            'name' => 'CSS',
            'title' => 'Kuis CSS Dasar',
            'description' => 'Uji pemahamanmu tentang selector, warna, dan layout CSS.',
            'duration' => '10 menit',
            'difficulty' => 'Pemula',
            'points' => 50,
            'icon' => '#',
            'questions' => [
                [
                    'question' => 'Apa fungsi utama CSS?',
                    'options' => [
                        'Mengatur tampilan halaman website',
                        'Menyimpan data pengguna',
                        'Mengelola database',
                        'Membuat struktur HTML'
                    ],
                    'answer' => 0,
                    'explanation' => 'CSS digunakan untuk mengatur tampilan visual halaman website.'
                ],
                [
                    'question' => 'Selector untuk class card yang benar adalah ...',
                    'options' => ['#card', 'card', '.card', '*card'],
                    'answer' => 2,
                    'explanation' => 'Selector class menggunakan tanda titik, misalnya .card.'
                ],
                [
                    'question' => 'Properti margin mengatur ...',
                    'options' => [
                        'Warna elemen',
                        'Jarak di luar elemen',
                        'Ukuran teks',
                        'Ketebalan tulisan'
                    ],
                    'answer' => 1,
                    'explanation' => 'Margin memberikan jarak di luar batas sebuah elemen.'
                ],
                [
                    'question' => 'Properti untuk memberikan ruang di dalam elemen adalah ...',
                    'options' => ['padding', 'margin', 'border', 'outline'],
                    'answer' => 0,
                    'explanation' => 'Padding mengatur ruang antara konten dan batas elemen.'
                ],
                [
                    'question' => 'Fitur CSS untuk menyesuaikan tampilan berdasarkan ukuran layar adalah ...',
                    'options' => [
                        'Animation',
                        'Text Transform',
                        'Box Shadow',
                        'Media Queries'
                    ],
                    'answer' => 3,
                    'explanation' => 'Media queries memungkinkan tampilan website menyesuaikan ukuran layar.'
                ]
            ]
        ],

        [
            'id' => 'quiz-js',
            'type' => 'quiz',
            'topic' => 'javascript',
            'name' => 'JavaScript',
            'title' => 'Kuis JavaScript Dasar',
            'description' => 'Uji pemahamanmu tentang variabel, fungsi, dan logika JavaScript.',
            'duration' => '10 menit',
            'difficulty' => 'Pemula',
            'points' => 50,
            'icon' => 'JS',
            'questions' => [
                [
                    'question' => 'Keyword const digunakan untuk membuat variabel yang ...',
                    'options' => [
                        'Selalu berubah otomatis',
                        'Tidak memiliki nilai awal',
                        'Tidak dapat di-assign ulang',
                        'Hanya menyimpan angka'
                    ],
                    'answer' => 2,
                    'explanation' => 'Variabel const tidak dapat di-assign ulang setelah deklarasi.'
                ],
                [
                    'question' => 'Metode untuk menjalankan fungsi ketika tombol diklik adalah ...',
                    'options' => [
                        'addEventListener("click", ...)',
                        'addStyle("click", ...)',
                        'createButton("click", ...)',
                        'setElement("click", ...)'
                    ],
                    'answer' => 0,
                    'explanation' => 'addEventListener digunakan untuk menangani event click.'
                ],
                [
                    'question' => 'Perintah console.log() digunakan untuk ...',
                    'options' => [
                        'Menghapus HTML',
                        'Mengubah warna halaman',
                        'Menampilkan informasi pada console',
                        'Membuat file CSS'
                    ],
                    'answer' => 2,
                    'explanation' => 'console.log() digunakan untuk menampilkan informasi pada console browser.'
                ],
                [
                    'question' => 'Struktur data untuk menyimpan beberapa nilai dalam satu variabel adalah ...',
                    'options' => ['Boolean', 'String', 'Number', 'Array'],
                    'answer' => 3,
                    'explanation' => 'Array digunakan untuk menyimpan kumpulan nilai.'
                ],
                [
                    'question' => 'Pernyataan if dan else digunakan untuk ...',
                    'options' => [
                        'Membuat gambar',
                        'Menjalankan kode berdasarkan kondisi',
                        'Mengatur ukuran halaman',
                        'Menghubungkan CSS'
                    ],
                    'answer' => 1,
                    'explanation' => 'if dan else merupakan struktur percabangan berdasarkan kondisi.'
                ]
            ]
        ],

        [
            'id' => 'challenge-html',
            'type' => 'challenge',
            'topic' => 'html',
            'name' => 'HTML',
            'title' => 'Buat Halaman Profil',
            'description' => 'Bangun halaman profil sederhana menggunakan HTML.',
            'duration' => '15 menit',
            'difficulty' => 'Pemula',
            'points' => 75,
            'icon' => '</>',
            'instructions' => 'Buat halaman profil sederhana yang berisi nama, deskripsi diri, dan tautan menuju website favorit.',
            'criteria' => [
                'Membuat judul menggunakan heading.',
                'Menambahkan deskripsi menggunakan paragraf.',
                'Membuat tautan menggunakan elemen a.'
            ],
            'starterCode' => "<h1>Profil Saya</h1>\n<p>Halo, nama saya ...</p>\n<a href=\"https://example.com\">Website favorit</a>"
        ],

        [
            'id' => 'challenge-css',
            'type' => 'challenge',
            'topic' => 'css',
            'name' => 'CSS',
            'title' => 'Desain Kartu Profil',
            'description' => 'Buat kartu profil yang rapi menggunakan CSS.',
            'duration' => '20 menit',
            'difficulty' => 'Menengah',
            'points' => 75,
            'icon' => '#',
            'instructions' => 'Buat kartu profil dengan latar putih, jarak bagian dalam, sudut membulat, dan warna teks yang nyaman dibaca.',
            'criteria' => [
                'Menggunakan background-color.',
                'Mengatur jarak menggunakan padding.',
                'Menggunakan border-radius.'
            ],
            'starterCode' => ".card {\n    background-color: white;\n    padding: 20px;\n    border-radius: 12px;\n}"
        ],

        [
            'id' => 'challenge-js',
            'type' => 'challenge',
            'topic' => 'javascript',
            'name' => 'JavaScript',
            'title' => 'Buat Tombol Interaktif',
            'description' => 'Buat tombol yang dapat mengubah teks ketika diklik.',
            'duration' => '20 menit',
            'difficulty' => 'Menengah',
            'points' => 75,
            'icon' => 'JS',
            'instructions' => 'Buat sebuah tombol. Ketika tombol diklik, teks pada halaman harus berubah menjadi pesan baru.',
            'criteria' => [
                'Memilih elemen tombol menggunakan JavaScript.',
                'Menggunakan event listener click.',
                'Mengubah teks menggunakan textContent.'
            ],
            'starterCode' => "const tombol = document.getElementById('tombol');\nconst pesan = document.getElementById('pesan');\n\ntombol.addEventListener('click', function() {\n    pesan.textContent = 'Berhasil diklik!';\n});"
        ]
    ];

    $materialUrls = [
        'html' => route('materi', ['topik' => 'html']),
        'css' => route('materi', ['topik' => 'css']),
        'javascript' => route('materi', ['topik' => 'javascript'])
    ];
@endphp

<div class="materi-layout">

    <!-- SIDEBAR -->
    <aside class="materi-sidebar">

        <a href="{{ route('dashboard') }}" class="materi-brand">
            <span class="materi-brand-icon">&lt;/&gt;</span>
            <span>WebDev <b>LMS</b></span>
        </a>

        <div class="materi-menu-label">MENU UTAMA</div>

        <nav class="materi-navigation">

            <a href="{{ route('dashboard') }}" class="materi-nav-link">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('materi', ['topik' => 'html']) }}"
               class="materi-nav-link">
                <span>▤</span> Materi Belajar
            </a>

            <a href="{{ route('kuis') }}"
               class="materi-nav-link active">
                <span>⌘</span> Kuis & Tantangan
            </a>

            <a href="{{ route('dashboard') }}#game-zone" class="materi-nav-link">
                <span>✳</span> Game Zone
            </a>

            <a href="{{ route('dashboard') }}#target" class="materi-nav-link">
                <span>◎</span> Target & Refleksi
            </a>

            <a href="{{ route('dashboard') }}#leaderboard" class="materi-nav-link">
                <span>♕</span> Leaderboard
            </a>

        </nav>

        <div class="materi-sidebar-tip">
            <span>✦</span>
            <strong>Belajar sambil mencoba.</strong>
            <p>Kesalahan adalah bagian dari proses untuk menjadi lebih baik.</p>
        </div>

        <div class="materi-sidebar-profile">

            <div class="materi-avatar">{{ $initial }}</div>

            <div>
                <strong>{{ $userName }}</strong>
                <small>Mahasiswa</small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Logout">↗</button>
            </form>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="materi-main">

        <header class="materi-topbar">

            <div class="materi-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Kuis & Tantangan</strong>
            </div>

            <div class="materi-user">

                <div class="materi-user-copy">
                    <strong>{{ $userName }}</strong>
                    <small>Ruang belajar pribadi</small>
                </div>

                <div class="materi-avatar">{{ $initial }}</div>

            </div>

        </header>

        <!-- HERO -->
        <section class="quiz-hero">

            <div class="quiz-hero-content">

                <span class="materi-eyebrow">PRACTICE & CHALLENGE</span>

                <h1>Uji kemampuanmu,<br>kembangkan skill coding.</h1>

                <p>
                    Kerjakan kuis untuk menguji pemahaman materi
                    dan selesaikan tantangan untuk melatih kemampuan praktikmu.
                </p>

                <div class="quiz-hero-note">
                    <span>✦</span>
                    Belajar, mencoba, dan berkembang setiap hari.
                </div>

            </div>

            <div class="quiz-hero-decoration">

                <div class="quiz-decoration-card">
                    <span>YOUR PROGRESS</span>
                    <strong>Keep Coding.</strong>
                    <code>&lt;learn&gt; + practice();</code>
                    <div class="quiz-decoration-line"></div>
                </div>

            </div>

        </section>

        <!-- STATISTIK -->
        <section class="quiz-stats-grid">

            <article class="quiz-stat-card">
                <span class="quiz-stat-icon">▤</span>
                <small>Total aktivitas</small>
                <strong>6</strong>
                <span>Kuis dan coding challenge</span>
            </article>

            <article class="quiz-stat-card">
                <span class="quiz-stat-icon purple">✓</span>
                <small>Aktivitas selesai</small>
                <strong id="completedCount">0</strong>
                <span>Aktivitas yang telah dikerjakan</span>
            </article>

            <article class="quiz-stat-card">
                <span class="quiz-stat-icon yellow">✦</span>
                <small>Total poin</small>
                <strong id="totalPoints">0</strong>
                <span>Poin dari hasil latihanmu</span>
            </article>

            <article class="quiz-stat-card">
                <span class="quiz-stat-icon green">★</span>
                <small>Nilai terbaik</small>
                <strong id="bestScore">0</strong>
                <span>Skor kuis tertinggi</span>
            </article>

        </section>

        <!-- DAFTAR AKTIVITAS -->
        <section class="quiz-activity-section">

            <div class="quiz-section-heading">
                <div>
                    <span class="materi-eyebrow">PILIH AKTIVITAS</span>
                    <h2>Kuis & Coding Challenge</h2>
                    <p>Pilih aktivitas sesuai materi yang sedang kamu pelajari.</p>
                </div>
            </div>

            <!-- FILTER JENIS -->
            <div class="quiz-filter-toolbar">

                <div class="quiz-type-tabs">

                    <button type="button"
                            class="quiz-type-tab active"
                            data-type-filter="all">
                        Semua aktivitas
                    </button>

                    <button type="button"
                            class="quiz-type-tab"
                            data-type-filter="quiz">
                        Kuis
                    </button>

                    <button type="button"
                            class="quiz-type-tab"
                            data-type-filter="challenge">
                        Coding Challenge
                    </button>

                </div>

            </div>

            <!-- FILTER TOPIK -->
            <div class="quiz-topic-filters">

                <span>Materi:</span>

                <button type="button"
                        class="quiz-topic-filter active"
                        data-topic-filter="all">
                    Semua
                </button>

                <button type="button"
                        class="quiz-topic-filter"
                        data-topic-filter="html">
                    HTML
                </button>

                <button type="button"
                        class="quiz-topic-filter"
                        data-topic-filter="css">
                    CSS
                </button>

                <button type="button"
                        class="quiz-topic-filter"
                        data-topic-filter="javascript">
                    JavaScript
                </button>

            </div>

            <!-- KARTU AKTIVITAS -->
            <div class="quiz-activity-grid" id="activityGrid">

                @foreach($activities as $activity)

                    <article class="quiz-activity-card"
                             data-activity-card
                             data-id="{{ $activity['id'] }}"
                             data-type="{{ $activity['type'] }}"
                             data-topic="{{ $activity['topic'] }}">

                        <div class="activity-card-top">

                            <span class="activity-topic-icon {{ $activity['topic'] }}">
                                {{ $activity['icon'] }}
                            </span>

                            <span class="activity-status" data-card-status>
                                Belum dimulai
                            </span>

                        </div>

                        <div class="activity-card-label">
                            {{ $activity['name'] }}
                            <span>·</span>
                            {{ $activity['type'] === 'quiz' ? 'KUIS' : 'PRAKTIK' }}
                        </div>

                        <h3>{{ $activity['title'] }}</h3>

                        <p>{{ $activity['description'] }}</p>

                        <div class="activity-card-meta">
                            <span>◷ {{ $activity['duration'] }}</span>
                            <span>✦ +{{ $activity['points'] }} poin</span>
                        </div>

                        <div class="activity-card-bottom">

                            <span class="activity-difficulty">
                                {{ $activity['difficulty'] }}
                            </span>

                            <button type="button"
                                    class="activity-start"
                                    data-open-activity="{{ $activity['id'] }}">

                                {{ $activity['type'] === 'quiz' ? 'Mulai kuis' : 'Mulai tantangan' }}

                                <span>→</span>

                            </button>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="quiz-empty-state" id="emptyActivities" hidden>
                Tidak ada aktivitas untuk kategori ini.
            </div>

        </section>

        <!-- PROGRES -->
        <section class="quiz-progress-panel">

            <div>
                <span class="materi-eyebrow">PERJALANAN BELAJARMU</span>
                <h3>Terus tingkatkan kemampuanmu.</h3>
                <p>
                    Selesaikan seluruh aktivitas untuk mengembangkan
                    pemahaman HTML, CSS, dan JavaScript.
                </p>
            </div>

            <div class="quiz-overall-progress">

                <div>
                    <strong id="overallProgressText">0% selesai</strong>
                    <span>6 aktivitas</span>
                </div>

                <div class="quiz-overall-track">
                    <span id="overallProgressBar"></span>
                </div>

            </div>

        </section>

        <footer class="materi-footer">
            <span>WebDev LMS</span>
            <span>Learn · Build · Grow</span>
        </footer>

    </main>

</div>

<!-- MODAL KUIS DAN TANTANGAN -->
<div class="quiz-modal" id="activityModal" aria-hidden="true">

    <div class="quiz-modal-backdrop" data-close-modal></div>

    <section class="quiz-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="modalTitle">

        <div class="quiz-modal-header">

            <div>
                <span class="materi-eyebrow" id="modalEyebrow">
                    AKTIVITAS BELAJAR
                </span>

                <h2 id="modalTitle">Judul aktivitas</h2>

                <p id="modalMeta"></p>
            </div>

            <button type="button"
                    class="quiz-modal-close"
                    id="closeActivity"
                    aria-label="Tutup">
                ×
            </button>

        </div>

        <div class="quiz-modal-body" id="modalBody"></div>

        <div class="quiz-modal-footer" id="modalFooter"></div>

    </section>

</div>

<div class="materi-toast"
     id="quizToast"
     role="status"
     aria-live="polite"></div>

<!-- DATA UNTUK JAVASCRIPT -->
<script>
window.QUIZ_PAGE = {
    activities: @json($activities),
    userId: @json((string) auth()->id()),
    materialUrls: @json($materialUrls)
};
</script>

<!-- JAVASCRIPT TERPISAH -->
<script src="{{ asset('js/kuis.js') }}" defer></script>
<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>

</body>
</html>
