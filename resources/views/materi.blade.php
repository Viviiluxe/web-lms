@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Pengguna';
    $initial = mb_strtoupper(mb_substr($userName, 0, 1));

    $courses = [
        'html' => [
            'name' => 'HTML',
            'fullName' => 'HyperText Markup Language',
            'description' => 'Pelajari cara membangun struktur dan konten halaman website.',
            'icon' => '</>',
            'lang' => 'html',
            'modules' => [
                [
                    'title' => 'Pengenalan HTML',
                    'description' => 'Memahami pengertian, fungsi, dan cara kerja HTML dalam membangun halaman website.',
                    'duration' => '15 menit',
                    'objectives' => [
                        'Memahami pengertian dan fungsi HTML.',
                        'Mengenal cara kerja HTML pada browser.',
                        'Mengetahui alat yang digunakan untuk menulis HTML.'
                    ],
                    'explanation' => [
                        'HTML merupakan bahasa markup yang digunakan untuk menyusun struktur konten sebuah halaman website. HTML membantu browser mengenali bagian-bagian halaman seperti judul, paragraf, gambar, tautan, dan berbagai elemen lainnya.',
                        'HTML adalah singkatan dari HyperText Markup Language. "HyperText" berarti teks yang dapat saling terhubung melalui tautan, sedangkan "Markup" berarti penandaan: kita memberi tanda pada teks agar browser tahu fungsi setiap bagiannya.',
                        'Saat kamu membuka sebuah website, browser mengunduh file HTML, membacanya dari atas ke bawah, lalu menampilkannya sebagai halaman yang kamu lihat. Untuk menulis HTML, kamu cukup memakai editor teks seperti VS Code dan browser seperti Chrome atau Edge.'
                    ],
                    'tip' => 'Simpan kode HTML di file berekstensi .html lalu buka dengan browser. Ubah sedikit isinya, simpan, dan muat ulang untuk melihat perubahannya.',
                    'code' => "<h1>Selamat Datang</h1>\n<p>Saya sedang belajar HTML.</p>\n<a href=\"https://example.com\">Kunjungi website</a>"
                ],
                [
                    'title' => 'Struktur HTML dan Elemen Dasar',
                    'description' => 'Mengenal struktur dokumen HTML, elemen head, body, heading, dan paragraf.',
                    'duration' => '25 menit',
                    'objectives' => [
                        'Memahami struktur dasar dokumen HTML.',
                        'Mengenal fungsi elemen head dan body.',
                        'Membuat halaman sederhana menggunakan HTML.'
                    ],
                    'explanation' => [
                        'Setiap halaman website memiliki struktur dasar. Dokumen HTML biasanya dimulai dengan deklarasi DOCTYPE, diikuti elemen html, head, dan body. Bagian head menyimpan informasi halaman, sedangkan body berisi konten yang terlihat oleh pengguna.',
                        'Elemen html adalah pembungkus seluruh halaman. Atribut lang="id" memberi tahu browser dan mesin pencari bahwa bahasa halaman adalah Bahasa Indonesia. Di dalam head, meta charset UTF-8 memastikan huruf dan simbol tampil dengan benar, sedangkan title menentukan teks yang muncul pada tab browser.',
                        'Elemen body berisi semua yang dilihat pengguna: judul, paragraf, gambar, dan lainnya. Tulis elemen secara bersarang dengan indentasi yang rapi, dan pastikan setiap tag pembuka seperti <body> ditutup dengan tag penutup </body>.'
                    ],
                    'tip' => 'Biasakan memakai indentasi (4 spasi) pada elemen yang bersarang. Kode yang rapi jauh lebih mudah dibaca dan diperbaiki.',
                    'code' => "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n    <meta charset=\"UTF-8\">\n    <title>Website Pertamaku</title>\n</head>\n<body>\n    <h1>Halo, Web Developer!</h1>\n    <p>Saya sedang belajar HTML.</p>\n</body>\n</html>"
                ],
                [
                    'title' => 'Membuat Paragraf, Heading, dan Link',
                    'description' => 'Mengatur teks, judul, paragraf, dan tautan pada halaman website.',
                    'duration' => '20 menit',
                    'objectives' => [
                        'Menggunakan heading dari h1 sampai h6.',
                        'Membuat paragraf menggunakan elemen p.',
                        'Membuat tautan menggunakan elemen a.'
                    ],
                    'explanation' => [
                        'HTML menyediakan elemen untuk mengatur susunan teks. Heading digunakan untuk menunjukkan tingkat judul, paragraf untuk menampilkan tulisan, dan hyperlink untuk menghubungkan halaman dengan sumber lainnya.',
                        'HTML punya enam tingkat heading, dari h1 hingga h6. Gunakan h1 untuk judul utama halaman, h2 untuk bagian besar, dan seterusnya. Pilih heading berdasarkan tingkat kepentingan, bukan ukuran huruf, karena tampilan dapat diatur kemudian dengan CSS.',
                        'Elemen a (anchor) membuat tautan, dengan alamat tujuan ditulis pada atribut href. Untuk membuka tautan di tab baru, tambahkan target="_blank". Paragraf dibuat dengan elemen p, dan browser otomatis memberi jarak antar paragraf.'
                    ],
                    'tip' => 'Satu halaman idealnya hanya punya satu h1. Jangan melompati tingkat heading, misalnya dari h1 langsung ke h4.',
                    'code' => "<h1>Judul Utama</h1>\n<h2>Subjudul</h2>\n<p>Ini adalah sebuah paragraf.</p>\n<a href=\"https://example.com\">Klik di sini</a>"
                ],
                [
                    'title' => 'Gambar, List, dan Tabel',
                    'description' => 'Menambahkan gambar, membuat daftar, serta menyusun data menggunakan tabel.',
                    'duration' => '25 menit',
                    'objectives' => [
                        'Menampilkan gambar menggunakan img.',
                        'Membuat daftar menggunakan ul dan ol.',
                        'Membuat tabel menggunakan table, tr, dan td.'
                    ],
                    'explanation' => [
                        'Halaman website tidak hanya berisi teks. Kita juga dapat menambahkan gambar, membuat daftar informasi, serta menyajikan data secara terstruktur menggunakan tabel.',
                        'Elemen img tidak memerlukan tag penutup dan membutuhkan dua atribut: src untuk lokasi file gambar dan alt untuk teks pengganti. Teks alt ditampilkan bila gambar gagal dimuat dan dibaca oleh pembaca layar bagi pengguna tunanetra.',
                        'Daftar bertitik dibuat dengan ul, daftar bernomor dengan ol, dan setiap butirnya memakai li. Tabel tersusun dari table, tr untuk baris, th untuk judul kolom, dan td untuk sel data. Gunakan tabel hanya untuk menyajikan data, bukan untuk mengatur tata letak halaman.'
                    ],
                    'tip' => 'Selalu isi atribut alt dengan deskripsi singkat yang bermakna, bukan sekadar "gambar".',
                    'code' => "<img src=\"gambar.jpg\" alt=\"Gambar contoh\">\n\n<ul>\n    <li>HTML</li>\n    <li>CSS</li>\n</ul>\n\n<table border=\"1\">\n    <tr><th>Nama</th><th>Nilai</th></tr>\n    <tr><td>Vivi</td><td>90</td></tr>\n</table>"
                ],
                [
                    'title' => 'Formulir HTML',
                    'description' => 'Membuat formulir untuk menerima informasi dari pengguna.',
                    'duration' => '30 menit',
                    'objectives' => [
                        'Memahami fungsi elemen form.',
                        'Menggunakan input, label, dan button.',
                        'Membuat formulir pendaftaran sederhana.'
                    ],
                    'explanation' => [
                        'Formulir HTML digunakan untuk menerima data dari pengguna. Elemen form dapat berisi kolom teks, email, password, pilihan, dan tombol untuk mengirimkan data.',
                        'Setiap kolom input sebaiknya punya label. Hubungkan keduanya dengan atribut for pada label dan id pada input, sehingga mengklik label akan langsung memfokuskan kolomnya. Hal ini juga membantu pengguna pembaca layar.',
                        'Atribut type menentukan perilaku input, misalnya text, email, password, number, atau checkbox. Atribut placeholder menampilkan petunjuk singkat, sedangkan required membuat kolom wajib diisi sebelum formulir dikirim. Atribut action dan method pada form menentukan ke mana dan bagaimana data dikirim.'
                    ],
                    'tip' => 'Gunakan type="email" untuk kolom email. Browser akan ikut memeriksa format alamatnya sebelum formulir dikirim.',
                    'code' => "<form>\n    <label>Nama:</label>\n    <input type=\"text\" placeholder=\"Nama kamu\">\n\n    <label>Email:</label>\n    <input type=\"email\" placeholder=\"Email kamu\">\n\n    <button type=\"submit\">Kirim</button>\n</form>"
                ]
            ],
            'starter' => "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n    <meta charset=\"UTF-8\">\n    <title>Latihan HTML</title>\n</head>\n<body>\n    <h1>Halo, Web Developer!</h1>\n    <p>Saya sedang belajar HTML di WebDev LMS.</p>\n</body>\n</html>"
        ],

        'css' => [
            'name' => 'CSS',
            'fullName' => 'Cascading Style Sheets',
            'description' => 'Pelajari cara mengatur tampilan, warna, layout, dan responsivitas website.',
            'icon' => '#',
            'lang' => 'css',
            'modules' => [
                [
                    'title' => 'Pengenalan CSS',
                    'description' => 'Memahami fungsi CSS dan hubungannya dengan HTML.',
                    'duration' => '15 menit',
                    'objectives' => [
                        'Memahami pengertian dan fungsi CSS.',
                        'Mengenal tiga cara penggunaan CSS.',
                        'Menghubungkan file CSS dengan HTML.'
                    ],
                    'explanation' => [
                        'CSS merupakan bahasa stylesheet yang digunakan untuk mengatur tampilan halaman website. Dengan CSS, kita dapat mengatur warna, ukuran teks, jarak, posisi, dan berbagai aspek visual lainnya.',
                        'Ada tiga cara menambahkan CSS: inline lewat atribut style pada elemen, internal lewat elemen style di dalam head, dan eksternal lewat file .css yang dihubungkan dengan elemen link. Cara eksternal paling direkomendasikan karena satu file dapat dipakai oleh banyak halaman.',
                        'Aturan CSS ditulis dengan pola selector { property: value; }. Selector memilih elemen, property menyatakan aspek yang diubah, dan value adalah nilainya. Jangan lupa tanda titik koma di akhir setiap deklarasi.'
                    ],
                    'tip' => 'Jika gayamu tidak muncul, periksa dulu tanda kurung kurawal dan titik koma. Kesalahan kecil di sana sering membuat aturan setelahnya diabaikan.',
                    'code' => "h1 {\n    color: maroon;\n    font-size: 32px;\n}\n\np {\n    color: #555555;\n}"
                ],
                [
                    'title' => 'Selector, Property, dan Value',
                    'description' => 'Mengenal selector dan cara menentukan gaya pada elemen HTML.',
                    'duration' => '25 menit',
                    'objectives' => [
                        'Memahami selector CSS.',
                        'Mengenal property dan value.',
                        'Menggunakan selector elemen, class, dan ID.'
                    ],
                    'explanation' => [
                        'CSS menggunakan selector untuk menentukan elemen HTML yang akan diberikan gaya. Setiap aturan CSS terdiri dari selector dan deklarasi yang berisi property serta value.',
                        'Ada tiga selector yang paling sering dipakai. Selector elemen seperti h1 mengenai semua elemen sejenis. Selector class diawali titik, misalnya .highlight, dan dapat dipakai berulang. Selector ID diawali tanda pagar, misalnya #judul, dan hanya untuk satu elemen.',
                        'Saat beberapa aturan bertabrakan, CSS memilih berdasarkan specificity: ID lebih kuat daripada class, dan class lebih kuat daripada selector elemen. Bila tingkatnya sama, aturan yang ditulis paling akhir yang berlaku. Inilah alasan mengapa disebut Cascading.'
                    ],
                    'tip' => 'Utamakan class untuk memberi gaya. Class lebih fleksibel daripada ID dan tidak membuat aturanmu sulit ditimpa.',
                    'code' => "h1 {\n    color: maroon;\n}\n\n.highlight {\n    background-color: yellow;\n}\n\n#judul {\n    text-align: center;\n}"
                ],
                [
                    'title' => 'Warna, Font, dan Box Model',
                    'description' => 'Mengatur warna, tipografi, margin, padding, dan border.',
                    'duration' => '25 menit',
                    'objectives' => [
                        'Mengatur warna teks dan background.',
                        'Menggunakan font dan ukuran teks.',
                        'Memahami margin, padding, dan border.'
                    ],
                    'explanation' => [
                        'Box Model menjelaskan bagaimana setiap elemen HTML memiliki area konten, padding, border, dan margin. Pemahaman konsep ini membantu kita mengatur ukuran dan jarak antar elemen.',
                        'Warna dapat ditulis dengan nama (maroon), kode hex (#7b2343), rgb(), atau hsl(). Untuk teks gunakan font-family, font-size, dan font-weight. Sertakan font cadangan, misalnya font-family: Arial, sans-serif, agar tampilan tetap baik bila font utama tidak tersedia.',
                        'Dari dalam ke luar, box model tersusun atas content, padding, border, dan margin. Tambahkan box-sizing: border-box agar lebar dan tinggi sudah termasuk padding dan border, sehingga perhitungan ukuran menjadi lebih mudah.'
                    ],
                    'tip' => 'Klik kanan elemen di browser lalu pilih Inspect untuk melihat diagram box model elemen tersebut secara langsung.',
                    'code' => ".card {\n    background: white;\n    padding: 20px;\n    margin: 15px;\n    border: 1px solid #ddd;\n    border-radius: 12px;\n}"
                ],
                [
                    'title' => 'Layout dengan Flexbox dan Grid',
                    'description' => 'Menyusun posisi elemen menggunakan sistem layout CSS.',
                    'duration' => '30 menit',
                    'objectives' => [
                        'Memahami display flex.',
                        'Mengatur posisi menggunakan justify-content.',
                        'Mengenal dasar CSS Grid.'
                    ],
                    'explanation' => [
                        'Flexbox dan Grid merupakan sistem layout CSS. Flexbox cocok untuk menyusun elemen dalam satu dimensi, sedangkan Grid digunakan untuk membuat tata letak dua dimensi.',
                        'Flexbox bekerja pada dua sumbu. justify-content mengatur penataan di sumbu utama, align-items mengatur sumbu silang, dan gap memberi jarak antar item. Tambahkan flex-wrap: wrap agar item turun ke baris berikutnya saat ruang tidak cukup.',
                        'CSS Grid membagi area menjadi baris dan kolom. Dengan grid-template-columns: repeat(3, 1fr), kamu mendapat tiga kolom sama lebar. Gunakan Flexbox untuk menata satu arah seperti menu navigasi, dan Grid untuk tata letak halaman atau galeri kartu.'
                    ],
                    'tip' => 'Property flex dan grid dipasang pada elemen induk, sedangkan yang diatur adalah anak-anaknya.',
                    'code' => ".container {\n    display: flex;\n    justify-content: center;\n    align-items: center;\n    gap: 20px;\n}\n\n.grid {\n    display: grid;\n    grid-template-columns: repeat(2, 1fr);\n}"
                ],
                [
                    'title' => 'Responsive Design',
                    'description' => 'Membuat tampilan website yang menyesuaikan ukuran layar.',
                    'duration' => '30 menit',
                    'objectives' => [
                        'Memahami konsep responsive design.',
                        'Menggunakan media queries.',
                        'Membuat layout yang menyesuaikan perangkat.'
                    ],
                    'explanation' => [
                        'Responsive design memungkinkan tampilan website menyesuaikan ukuran layar perangkat. Media query dapat digunakan untuk menerapkan aturan CSS berdasarkan kondisi layar.',
                        'Langkah pertama adalah menambahkan meta viewport pada head: meta name="viewport" content="width=device-width, initial-scale=1". Tanpa tag ini, ponsel akan menampilkan halaman dalam ukuran desktop yang diperkecil.',
                        'Pendekatan mobile first menulis gaya dasar untuk layar kecil lebih dulu, lalu menambah aturan untuk layar yang lebih lebar dengan min-width. Gunakan satuan relatif seperti persen, rem, dan fr, serta max-width: 100% pada gambar agar tidak keluar dari layar.'
                    ],
                    'tip' => 'Tekan F12 di browser lalu aktifkan mode perangkat untuk mencoba tampilan websitemu di ukuran layar ponsel dan tablet.',
                    'code' => ".container {\n    width: 90%;\n    margin: auto;\n}\n\n@media (max-width: 600px) {\n    .container {\n        width: 100%;\n    }\n}"
                ]
            ],
            'starter' => "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n<meta charset=\"UTF-8\">\n<title>Latihan CSS</title>\n<style>\nbody {\n    font-family: Arial, sans-serif;\n    padding: 30px;\n    background: #fff5f8;\n}\nh1 {\n    color: #7b2343;\n}\n.card {\n    padding: 20px;\n    background: white;\n    border-radius: 12px;\n    border: 1px solid #ead5df;\n}\n</style>\n</head>\n<body>\n    <div class=\"card\">\n        <h1>Belajar CSS</h1>\n        <p>Ubah style untuk melihat hasilnya!</p>\n    </div>\n</body>\n</html>"
        ],

        'javascript' => [
            'name' => 'JavaScript',
            'fullName' => 'JavaScript Programming Language',
            'description' => 'Pelajari dasar pemrograman dan cara membuat website interaktif.',
            'icon' => 'JS',
            'lang' => 'js',
            'modules' => [
                [
                    'title' => 'Pengenalan JavaScript',
                    'description' => 'Memahami fungsi JavaScript dan penggunaannya pada website.',
                    'duration' => '15 menit',
                    'objectives' => [
                        'Memahami pengertian JavaScript.',
                        'Mengetahui peran JavaScript pada website.',
                        'Mengenal cara menghubungkan JavaScript dengan HTML.'
                    ],
                    'explanation' => [
                        'JavaScript merupakan bahasa pemrograman yang dapat membuat halaman website menjadi interaktif. JavaScript memungkinkan website merespons tindakan pengguna, memproses data, dan memperbarui konten halaman.',
                        'JavaScript dapat ditulis di dalam elemen script pada HTML atau di file terpisah berekstensi .js yang dipanggil dengan atribut src. Menaruh script di akhir body membuat halaman tampil lebih dulu sebelum kode dijalankan.',
                        'Bersama HTML dan CSS, JavaScript membentuk tiga pilar web: HTML untuk struktur, CSS untuk tampilan, dan JavaScript untuk perilaku. Gunakan console.log() untuk memeriksa nilai dan menemukan kesalahan saat program berjalan.'
                    ],
                    'tip' => 'Buka Console di browser (F12) untuk melihat pesan dari console.log() dan pesan error yang membantu menemukan masalah.',
                    'code' => "console.log(\"Halo, Web Developer!\");\nconsole.log(\"Selamat belajar JavaScript!\");"
                ],
                [
                    'title' => 'Variabel, Tipe Data, dan Operator',
                    'description' => 'Menyimpan data dan melakukan operasi menggunakan JavaScript.',
                    'duration' => '25 menit',
                    'objectives' => [
                        'Mengenal let dan const.',
                        'Memahami tipe data dasar.',
                        'Menggunakan operator aritmatika.'
                    ],
                    'explanation' => [
                        'Variabel digunakan untuk menyimpan data dalam program. JavaScript menyediakan let dan const untuk mendeklarasikan variabel. Data dapat berupa string, number, boolean, dan tipe data lainnya.',
                        'Gunakan const sebagai pilihan utama, dan let hanya bila nilainya memang akan berubah. Tulis nama variabel dengan huruf kecil di awal dan gaya camelCase, misalnya namaLengkap. Hindari var karena aturan cakupannya sering membingungkan.',
                        'Tipe data dasar meliputi string (teks dalam tanda kutip), number (angka), dan boolean (true atau false). Operator aritmatika yang umum adalah +, -, *, /, dan % untuk sisa bagi. Operator + pada string berfungsi menggabungkan teks.'
                    ],
                    'tip' => 'Beri nama variabel yang menjelaskan isinya, misalnya totalHarga, bukan sekadar x atau a.',
                    'code' => "let nama = \"Vivi\";\nlet umur = 20;\nconst kelas = \"Web Development\";\n\nlet hasil = 10 + 5;\n\nconsole.log(nama);\nconsole.log(hasil);"
                ],
                [
                    'title' => 'Percabangan dan Perulangan',
                    'description' => 'Mengatur alur program menggunakan kondisi dan perulangan.',
                    'duration' => '30 menit',
                    'objectives' => [
                        'Menggunakan if dan else.',
                        'Memahami switch.',
                        'Menggunakan for dan while.'
                    ],
                    'explanation' => [
                        'Percabangan digunakan untuk menentukan tindakan berdasarkan kondisi tertentu. Perulangan digunakan untuk menjalankan instruksi berulang kali selama kondisi terpenuhi.',
                        'Kondisi ditulis dengan if, else if, dan else. Gunakan operator === untuk membandingkan nilai sekaligus tipenya, bukan ==. Operator logika && (dan), || (atau), dan ! (bukan) memungkinkan kamu menggabungkan beberapa kondisi.',
                        'Perulangan for cocok saat jumlah pengulangan sudah diketahui, sedangkan while cocok bila perulangan bergantung pada kondisi. Pastikan kondisi pada while suatu saat menjadi salah, jika tidak program akan berjalan tanpa henti.'
                    ],
                    'tip' => 'Saat membuat perulangan, selalu tanyakan: kapan perulangan ini berhenti? Jawabannya mencegah perulangan tanpa akhir.',
                    'code' => "let nilai = 85;\n\nif (nilai >= 75) {\n    console.log(\"Lulus\");\n} else {\n    console.log(\"Belum lulus\");\n}\n\nfor (let i = 1; i <= 5; i++) {\n    console.log(i);\n}"
                ],
                [
                    'title' => 'Function dan Array',
                    'description' => 'Membuat fungsi dan mengelola kumpulan data.',
                    'duration' => '30 menit',
                    'objectives' => [
                        'Membuat function.',
                        'Menggunakan parameter dan return.',
                        'Mengenal array dan indeks.'
                    ],
                    'explanation' => [
                        'Function merupakan blok kode yang dirancang untuk menjalankan tugas tertentu dan dapat digunakan kembali. Array digunakan untuk menyimpan beberapa nilai dalam satu variabel.',
                        'Function dideklarasikan dengan kata kunci function, diikuti nama, parameter dalam tanda kurung, dan badan fungsi. Parameter adalah nilai masukan, sedangkan return mengembalikan hasil. Kode setelah return tidak akan dijalankan.',
                        'Array menyimpan banyak nilai dalam satu variabel dan diakses lewat indeks yang dimulai dari 0. Properti length memberi jumlah elemen, push() menambah elemen di akhir, dan perulangan dapat dipakai untuk memproses seluruh isi array.'
                    ],
                    'tip' => 'Satu function sebaiknya mengerjakan satu tugas saja. Function yang kecil lebih mudah diuji dan dipakai ulang.',
                    'code' => "function sapa(nama) {\n    return \"Halo, \" + nama;\n}\n\nlet hasil = sapa(\"Vivi\");\nconsole.log(hasil);\n\nlet bahasa = [\"HTML\", \"CSS\", \"JS\"];\nconsole.log(bahasa[0]);"
                ],
                [
                    'title' => 'DOM dan Event Interaktif',
                    'description' => 'Menghubungkan JavaScript dengan elemen HTML.',
                    'duration' => '35 menit',
                    'objectives' => [
                        'Memahami Document Object Model.',
                        'Memilih elemen HTML dengan JavaScript.',
                        'Menggunakan event listener.'
                    ],
                    'explanation' => [
                        'DOM merupakan representasi struktur dokumen HTML yang dapat diakses dan dimanipulasi menggunakan JavaScript. Dengan DOM, kita dapat mengubah teks, gaya, dan merespons tindakan pengguna.',
                        'Langkah umumnya ada tiga: pilih elemen dengan getElementById atau querySelector, pasang event seperti click atau input dengan addEventListener, lalu ubah elemen lewat properti seperti textContent atau style. Pola ini dipakai pada hampir semua fitur interaktif.',
                        'Pastikan elemen sudah ada sebelum dipilih, karena itu elemen script biasanya diletakkan di akhir body. Bila hasilnya null atau muncul error, periksa kembali apakah id pada HTML sama persis dengan yang ditulis di JavaScript, termasuk huruf besar dan kecilnya.'
                    ],
                    'tip' => 'Jika tombol tidak merespons, buka Console. Pesan error di sana biasanya menunjukkan elemen mana yang tidak ditemukan.',
                    'code' => "const tombol = document.getElementById(\"tombol\");\nconst judul = document.getElementById(\"judul\");\n\ntombol.addEventListener(\"click\", function() {\n    judul.textContent = \"Berhasil diklik!\";\n});"
                ]
            ],
            'starter' => "<!DOCTYPE html>\n<html lang=\"id\">\n<head>\n<meta charset=\"UTF-8\">\n<title>Latihan JavaScript</title>\n</head>\n<body style=\"font-family:Arial;padding:30px\">\n    <h1 id=\"judul\">Halo, Web Developer!</h1>\n    <p id=\"pesan\">Klik tombol untuk mencoba JavaScript.</p>\n    <button id=\"tombol\">Klik Saya</button>\n\n    <script>\n    const tombol = document.getElementById('tombol');\n    const pesan = document.getElementById('pesan');\n\n    tombol.addEventListener('click', function() {\n        pesan.textContent = 'JavaScript berhasil dijalankan!';\n    });\n    </script>\n</body>\n</html>"
        ]
    ];

    // Poin penting, tantangan, dan kuis singkat untuk tiap modul.
    $extras = [
        'html' => [
            ['kp' => ['HTML adalah bahasa markup, bukan bahasa pemrograman.', 'Browser membaca HTML lalu menampilkannya sebagai halaman.', 'File HTML disimpan dengan ekstensi .html.'],
             'challenge' => 'Muat contoh ke editor, lalu ubah teks pada <h1> menjadi namamu dan klik Run.',
             'quiz' => ['q' => 'HTML adalah singkatan dari…', 'options' => ['HyperText Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language'], 'answer' => 0, 'explanation' => 'HTML = HyperText Markup Language, bahasa markup untuk menyusun struktur halaman web.']],
            ['kp' => ['<!DOCTYPE html> memberi tahu browser bahwa dokumen ini HTML5.', '<head> berisi informasi halaman, <body> berisi konten yang tampil.', 'Sebagian besar tag pembuka punya tag penutup.'],
             'challenge' => 'Tambahkan satu elemen <p> baru di dalam <body> yang berisi hobimu.',
             'quiz' => ['q' => 'Elemen mana yang berisi konten yang tampil di browser?', 'options' => ['<head>', '<body>', '<title>'], 'answer' => 1, 'explanation' => '<body> berisi semua konten yang dilihat pengguna, sedangkan <head> berisi informasi halaman.']],
            ['kp' => ['<h1> adalah judul terpenting, <h6> yang paling kecil.', 'Atribut href menentukan alamat tujuan tautan.', 'Sebaiknya satu halaman hanya punya satu <h1>.'],
             'challenge' => 'Buat satu <h2> dan satu tautan <a> yang menuju https://example.com.',
             'quiz' => ['q' => 'Atribut yang menentukan alamat tujuan sebuah link adalah…', 'options' => ['src', 'href', 'alt'], 'answer' => 1, 'explanation' => 'href (hypertext reference) menyimpan alamat tujuan pada elemen <a>.']],
            ['kp' => ['Atribut alt menjelaskan gambar dan penting untuk aksesibilitas.', '<ul> untuk daftar bertitik, <ol> untuk daftar bernomor.', '<tr> adalah baris, <td> adalah sel, <th> adalah judul kolom.'],
             'challenge' => 'Buat daftar <ul> berisi tiga makanan favoritmu.',
             'quiz' => ['q' => 'Tag untuk membuat daftar bernomor adalah…', 'options' => ['<ul>', '<ol>', '<li>'], 'answer' => 1, 'explanation' => '<ol> (ordered list) menampilkan daftar bernomor, sedangkan <ul> bertitik.']],
            ['kp' => ['<label> memberi nama pada kolom input.', 'Atribut type menentukan jenis input: text, email, password, dan lain-lain.', '<button type="submit"> mengirim isi formulir.'],
             'challenge' => 'Tambahkan input type="password" dengan label "Kata sandi".',
             'quiz' => ['q' => 'Atribut yang menentukan jenis kolom input adalah…', 'options' => ['name', 'type', 'value'], 'answer' => 1, 'explanation' => 'type menentukan jenis input, misalnya text, email, atau password.']]
        ],
        'css' => [
            ['kp' => ['CSS mengatur tampilan, HTML mengatur struktur.', 'CSS bisa dipakai secara inline, internal (<style>), atau eksternal (file .css).', 'Aturan CSS ditulis: selector { property: value; }'],
             'challenge' => 'Muat contoh ke editor CSS, lalu ubah warna judul menjadi warna favoritmu.',
             'quiz' => ['q' => 'CSS digunakan untuk…', 'options' => ['Mengatur tampilan halaman', 'Membuat database', 'Menjalankan server'], 'answer' => 0, 'explanation' => 'CSS mengatur tampilan: warna, ukuran, jarak, dan tata letak halaman.']],
            ['kp' => ['Selector elemen: h1. Class: .nama. ID: #nama.', 'Class boleh dipakai berkali-kali, ID hanya sekali per halaman.', 'Property adalah apa yang diubah, value adalah nilainya.'],
             'challenge' => 'Beri warna latar pada .card menggunakan property background.',
             'quiz' => ['q' => 'Selector untuk class bernama "kartu" adalah…', 'options' => ['#kartu', '.kartu', 'kartu'], 'answer' => 1, 'explanation' => 'Class dipilih dengan awalan titik, misalnya .kartu. Tanda # untuk ID.']],
            ['kp' => ['Box model: content, padding, border, lalu margin.', 'padding adalah jarak di dalam border, margin di luar border.', 'border-radius membuat sudut menjadi membulat.'],
             'challenge' => 'Ubah padding .card menjadi 40px dan border-radius menjadi 24px.',
             'quiz' => ['q' => 'Jarak di dalam border sebuah elemen disebut…', 'options' => ['margin', 'padding', 'gap'], 'answer' => 1, 'explanation' => 'padding adalah ruang antara konten dan border, sedangkan margin ada di luar border.']],
            ['kp' => ['display: flex menyusun anak elemen dalam satu baris atau kolom.', 'justify-content mengatur sumbu utama, align-items sumbu silang.', 'Grid cocok untuk tata letak dua dimensi (baris dan kolom).'],
             'challenge' => 'Buat tiga kotak dalam satu baris memakai display: flex dan gap: 16px.',
             'quiz' => ['q' => 'Property untuk membuat flexbox adalah…', 'options' => ['display: flex', 'position: flex', 'flex: display'], 'answer' => 0, 'explanation' => 'Flexbox diaktifkan dengan display: flex pada elemen induk.']],
            ['kp' => ['Meta viewport membuat tampilan pas di layar ponsel.', 'Media query menerapkan CSS hanya pada ukuran layar tertentu.', 'Gunakan satuan relatif seperti %, rem, dan fr.'],
             'challenge' => 'Tambahkan media query max-width: 600px yang mengubah warna latar body.',
             'quiz' => ['q' => 'Fitur CSS untuk menyesuaikan tampilan dengan lebar layar adalah…', 'options' => ['Selector', 'Media query', 'Keyframes'], 'answer' => 1, 'explanation' => 'Media query (@media) menerapkan aturan CSS berdasarkan kondisi layar seperti lebarnya.']]
        ],
        'javascript' => [
            ['kp' => ['JavaScript membuat halaman menjadi interaktif.', 'console.log() menampilkan pesan di Console untuk debugging.', 'JavaScript berjalan langsung di browser.'],
             'challenge' => 'Muat contoh ke editor JavaScript, ubah pesannya, lalu lihat hasilnya di Console.',
             'quiz' => ['q' => 'Fungsi untuk menampilkan pesan di console adalah…', 'options' => ['print()', 'console.log()', 'echo()'], 'answer' => 1, 'explanation' => 'console.log() menampilkan pesan di Console browser.']],
            ['kp' => ['let untuk nilai yang bisa berubah, const untuk nilai tetap.', 'Tipe data dasar: string, number, dan boolean.', 'Operator: + - * / dan % (sisa bagi).'],
             'challenge' => 'Buat variabel umur, lalu tampilkan umur + 1 dengan console.log.',
             'quiz' => ['q' => 'Berapa hasil dari 10 + 5 * 2 ?', 'options' => ['30', '20', '25'], 'answer' => 1, 'explanation' => 'Perkalian dihitung lebih dulu: 5 * 2 = 10, lalu 10 + 10 = 20.']],
            ['kp' => ['if menjalankan kode jika kondisi benar, else jika salah.', 'Operator perbandingan: ===, !==, >, <, >=, <=.', 'for dipakai saat jumlah perulangan sudah diketahui.'],
             'challenge' => 'Buat kondisi: jika nilai >= 75 tampilkan "Lulus", jika tidak tampilkan "Ulangi".',
             'quiz' => ['q' => 'Berapa kali console.log berjalan pada for (let i = 0; i < 4; i++)?', 'options' => ['3 kali', '4 kali', '5 kali'], 'answer' => 1, 'explanation' => 'i bernilai 0, 1, 2, 3 sehingga perulangan berjalan 4 kali.']],
            ['kp' => ['Function dipanggil dengan namanya, misalnya sapa("Vivi").', 'return mengembalikan nilai dari sebuah function.', 'Indeks array dimulai dari 0.'],
             'challenge' => 'Buat function kali(a, b) yang mengembalikan a * b, lalu tampilkan kali(4, 5).',
             'quiz' => ['q' => 'Indeks pertama sebuah array adalah…', 'options' => ['0', '1', '-1'], 'answer' => 0, 'explanation' => 'Array dalam JavaScript dimulai dari indeks 0.']],
            ['kp' => ['document.getElementById memilih elemen berdasarkan id.', 'addEventListener menjalankan fungsi saat sebuah event terjadi.', 'textContent mengubah isi teks sebuah elemen.'],
             'challenge' => 'Ubah kode agar teks judul berubah menjadi namamu saat tombol diklik.',
             'quiz' => ['q' => 'Method untuk menjalankan fungsi saat elemen diklik adalah…', 'options' => ['addEventListener', 'onlyClick', 'listenEvent'], 'answer' => 0, 'explanation' => 'addEventListener("click", fungsi) menjalankan fungsi ketika elemen diklik.']]
        ]
    ];

    $topik = in_array($topik ?? 'html', ['html', 'css', 'javascript'], true)
        ? ($topik ?? 'html')
        : 'html';

    $course = $courses[$topik];
    $moduleCount = count($course['modules']);

    $moduleNumber = (int) request()->query('modul', 1);
    $moduleNumber = max(1, min($moduleNumber, $moduleCount));

    $lesson = $course['modules'][$moduleNumber - 1];
    $extra = $extras[$topik][$moduleNumber - 1];

    // $completedModules & $totalPoints dikirim dari controller.
    // Diberi nilai cadangan supaya halaman tidak error bila belum dikirim.
    $doneModules = collect($completedModules ?? [])->values()->all();
    $userPoints  = (int) ($totalPoints ?? 0);

    $pageData = [
        'topic' => $topik,
        'module' => $moduleNumber,
        'moduleCount' => $moduleCount,
        'userId' => (string) (auth()->id() ?? 'guest'),
        'progress' => $doneModules,
        'xp' => $userPoints,
        'starter' => $course['starter'],
        'example' => $lesson['code'],
        'lang' => $course['lang'],
        'quiz' => [
            'answer' => $extra['quiz']['answer'],
            'explanation' => $extra['quiz']['explanation'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $course['name'] }} · Materi Belajar | WebDev LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materi.css') }}?v={{ @filemtime(public_path('css/materi.css')) }}">

    <!-- CodeMirror Editor -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
    <link rel="stylesheet" href="{{ asset('css/pomodoro.css') }}">
</head>

<body class="materi-page">

<div class="materi-layout">

    <!-- SIDEBAR -->
    <aside class="materi-sidebar" id="materiSidebar">

        <a href="{{ route('dashboard') }}" class="materi-brand">
            <span class="materi-brand-icon">&lt;/&gt;</span>
            <span>WebDev <b>LMS</b></span>
        </a>

        <div class="materi-menu-label">MENU UTAMA</div>

        <nav class="materi-navigation">
            <a href="{{ route('dashboard') }}" class="materi-nav-link">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('materi', ['topik' => 'html']) }}" class="materi-nav-link active">
                <span>▤</span> Materi Belajar
            </a>

            <a href="{{ route('kuis') }}" class="materi-nav-link">
                <span>⌘</span> Kuis & Tantangan
            </a>

            <a href="{{ route('game-zone') }}" class="materi-nav-link">
                <span>✳</span> Game Zone
            </a>

            <a href="{{ route('target-refleksi') }}" class="materi-nav-link">
                <span>◎</span> Target & Refleksi
            </a>

            <a href="{{ route('leaderboard') }}" class="materi-nav-link">
                <span>♛</span> Leaderboard
            </a>
        </nav>

        <div class="materi-sidebar-tip">
            <span>✦</span>
            <strong>Belajar sedikit, konsisten.</strong>
            <p>Kemajuan kecil setiap hari akan membantumu menjadi developer yang lebih baik.</p>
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

    <!-- MAIN -->
    <main class="materi-main">

        <header class="materi-topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu" id="menuButton" aria-label="Buka menu">☰</button>

                <div class="materi-breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span>/</span>
                    <span>Materi Belajar</span>
                    <span>/</span>
                    <strong>{{ $course['name'] }}</strong>
                </div>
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
        <section class="materi-hero">

            <div class="materi-hero-content">
                <span class="materi-eyebrow">LEARNING CENTER</span>

                <h1>Belajar {{ $course['name'] }},<br><em>selangkah demi selangkah.</em></h1>

                <p>{{ $course['description'] }}</p>

                <div class="course-switch" aria-label="Pilih materi">
                    @foreach($courses as $key => $item)
                        <a href="{{ route('materi', ['topik' => $key]) }}"
                           class="course-pill {{ $topik === $key ? 'selected' : '' }}">
                            <span class="pill-icon">{{ $item['icon'] }}</span>
                            {{ $item['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="hero-progress">
                <div class="ring">
                    <svg viewBox="0 0 108 108" aria-hidden="true">
                        <circle class="bg" cx="54" cy="54" r="46"></circle>
                        <circle class="fg" id="ringFill" cx="54" cy="54" r="46"></circle>
                    </svg>
                    <b id="courseProgressText">0%</b>
                </div>

                <div>
                    <div class="hero-progress-heading">Progres {{ $course['name'] }}</div>
                    <small id="courseProgressDescription">Selesaikan modul untuk menambah progres.</small>
                </div>
            </div>

        </section>

        <!-- DAFTAR MODUL -->
        <div class="section-top">
            <div>
                <span class="materi-eyebrow">{{ strtoupper($course['name']) }} LEARNING PATH</span>
                <h2>Pilih modul belajarmu</h2>
                <p>{{ $course['fullName'] }}</p>
            </div>
            <span class="module-total">{{ $moduleCount }} Modul</span>
        </div>

        <nav class="stepper" aria-label="Daftar modul">
            @foreach($course['modules'] as $index => $module)
                <a href="{{ route('materi', ['topik' => $topik]) . '?modul=' . ($index + 1) }}"
                   class="step-card {{ $moduleNumber === $index + 1 ? 'active' : '' }}"
                   data-module="{{ $index + 1 }}">
                    <span class="step-state" data-status>○</span>
                    <span class="step-num">{{ sprintf('%02d', $index + 1) }}</span>
                    <strong>{{ $module['title'] }}</strong>
                    <small>◷ {{ $module['duration'] }}</small>
                </a>
            @endforeach
        </nav>

        <!-- MATERI -->
        <div class="lesson-grid">

            <article class="lesson-panel">

                <div class="lesson-meta">
                    <span class="lesson-label">MODUL {{ $moduleNumber }} DARI {{ $moduleCount }}</span>
                    <span class="lesson-duration">◷ {{ $lesson['duration'] }}</span>
                </div>

                <h2>{{ $lesson['title'] }}</h2>

                <p class="lesson-intro">{{ $lesson['description'] }}</p>

                <div class="lesson-divider"></div>

                <section class="lesson-objectives">
                    <h3>Tujuan Pembelajaran</h3>
                    <ul>
                        @foreach($lesson['objectives'] as $objective)
                            <li><span>✓</span> {{ $objective }}</li>
                        @endforeach
                    </ul>
                </section>

                <section class="lesson-theory">
                    <h3>Materi Pembelajaran</h3>
                    @foreach((array) $lesson['explanation'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </section>

                <section class="lesson-example">
                    <div class="example-heading">
                        <div>
                            <h3>Contoh Kode {{ $course['name'] }}</h3>
                            <p>Perhatikan contoh berikut, lalu coba di editor.</p>
                        </div>

                        <div class="example-btns">
                            <button type="button" class="ghost-btn" id="copyExample">Salin kode</button>
                            <button type="button" class="ghost-btn solid" id="tryExample">Coba di editor ↓</button>
                        </div>
                    </div>

                    <div class="code-block">
                        <div class="code-head">
                            <div class="code-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                            <span class="code-lang">{{ $course['lang'] }}</span>
                        </div>
                        <pre class="example-code"><code id="exampleCode">{{ $lesson['code'] }}</code></pre>
                    </div>
                </section>

                <section class="lesson-note">
                    <span>✦</span>
                    <p>
                        <strong>Tips belajar:</strong>
                        {{ $lesson['tip'] }}
                    </p>
                </section>

                <!-- KUIS SINGKAT -->
                <section class="quiz-card" id="quizCard">
                    <span class="materi-eyebrow">KUIS SINGKAT</span>
                    <h3>{{ $extra['quiz']['q'] }}</h3>

                    <div class="quiz-options">
                        @foreach($extra['quiz']['options'] as $i => $option)
                            <button type="button" class="quiz-option" data-index="{{ $i }}">
                                <span class="q-letter">{{ chr(65 + $i) }}</span>
                                {{ $option }}
                            </button>
                        @endforeach
                    </div>

                    <div class="quiz-feedback" id="quizFeedback" hidden></div>
                </section>

                <div class="lesson-navigation">
                    @if($moduleNumber > 1)
                        <a href="{{ route('materi', ['topik' => $topik]) . '?modul=' . ($moduleNumber - 1) }}" class="lesson-prev">
                            ← Materi sebelumnya
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if($moduleNumber < $moduleCount)
                        <a href="{{ route('materi', ['topik' => $topik]) . '?modul=' . ($moduleNumber + 1) }}" class="lesson-next">
                            Materi berikutnya →
                        </a>
                    @else
                        <a href="{{ route('kuis') }}" class="lesson-next">Lanjut ke kuis →</a>
                    @endif
                </div>

            </article>

            <!-- KOLOM SAMPING -->
            <aside class="lesson-side">

                <section class="side-card">
                    <h3>Poin Penting</h3>
                    <ul class="keypoints">
                        @foreach($extra['kp'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </section>

                <section class="side-card">
                    <h3>Checklist Pemahaman</h3>

                    <label class="check-item">
                        <input type="checkbox" class="lesson-check">
                        <span class="custom-checkbox"></span>
                        <span>Saya memahami materi yang dipelajari.</span>
                    </label>

                    <label class="check-item">
                        <input type="checkbox" class="lesson-check">
                        <span class="custom-checkbox"></span>
                        <span>Saya memahami contoh kode.</span>
                    </label>

                    <label class="check-item">
                        <input type="checkbox" class="lesson-check">
                        <span class="custom-checkbox"></span>
                        <span>Saya sudah mencoba praktik sendiri.</span>
                    </label>

                    <div class="checklist-progress">
                        <span id="checklistText">0 dari 3 selesai</span>
                        <div class="checklist-track"><span id="checklistBar"></span></div>
                    </div>

                    <button type="button" id="completeLesson" class="complete-button">
                        ✓ Tandai Modul Selesai (+20 poin)
                    </button>

                    <p class="complete-feedback" id="completeFeedback"></p>
                </section>

            </aside>
        </div>

        <!-- CODE PLAYGROUND -->
        <div class="section-top" id="playground">
            <div>
                <span class="materi-eyebrow">PRAKTIK LANGSUNG</span>
                <h2>Code Playground</h2>
                <p>Tulis kode, lihat hasilnya seketika.</p>
            </div>
        </div>

        <section class="playground-section">

            <div class="challenge-banner">
                <span class="c-icon">◎</span>
                <div>
                    <strong>Tantangan modul ini</strong>
                    <p>{{ $extra['challenge'] }}</p>
                </div>
            </div>

            <div class="play-grid">

                <!-- EDITOR -->
                <div class="editor-card" id="editorCard">

                    <div class="card-head">
                        <div>
                            <h3>Editor Kode</h3>
                            <small>Kodemu tersimpan otomatis di browser</small>
                        </div>

                        <div class="head-actions">
                            <label class="switch" title="Jalankan kode otomatis saat mengetik">
                                <input type="checkbox" id="autoRun"> Auto-run
                            </label>
                            <button type="button" class="ghost-btn" id="resetCode">Reset</button>
                        </div>
                    </div>

                    <div class="editor-toolbar">
                        <div class="editor-tabs">
                            <button type="button" class="editor-tab active" data-editor-tab="html">
                                <span class="tab-dot html-dot"></span> HTML
                            </button>
                            <button type="button" class="editor-tab" data-editor-tab="css">
                                <span class="tab-dot css-dot"></span> CSS
                            </button>
                            <button type="button" class="editor-tab" data-editor-tab="js">
                                <span class="tab-dot js-dot"></span> JavaScript
                            </button>
                        </div>

                        <button type="button" class="editor-fullscreen" id="editorFullscreen" title="Layar penuh">⛶</button>
                    </div>

                    <div class="editor-workspace">
                        <div class="editor-pane active" id="paneHtml"><div id="editorHtml"></div></div>
                        <div class="editor-pane" id="paneCss"><div id="editorCss"></div></div>
                        <div class="editor-pane" id="paneJs"><div id="editorJs"></div></div>
                    </div>

                    <div class="editor-footer">
                        <div class="editor-language-info">
                            <span class="editor-online-dot"></span>
                            <span id="editorStatus">Editor siap digunakan</span>
                        </div>

                        <div class="footer-actions">
                            <button type="button" class="run-btn" id="runCode">▶ Run Code <kbd>Ctrl+Enter</kbd></button>
                        </div>
                    </div>

                </div>

                <!-- PREVIEW + CONSOLE -->
                <div class="preview-col">

                    <div class="preview-card">
                        <div class="card-head">
                            <div>
                                <h3>Live Preview</h3>
                                <small>Hasil dari kode yang kamu buat</small>
                            </div>

                            <div class="head-actions">
                                <div class="device-btns" id="deviceBtns">
                                    <button type="button" class="device-btn active" data-width="100%" title="Desktop">▭</button>
                                    <button type="button" class="device-btn" data-width="640px" title="Tablet">▯</button>
                                    <button type="button" class="device-btn" data-width="375px" title="Ponsel">▯</button>
                                </div>
                                <button type="button" class="device-btn" id="refreshPreview" title="Muat ulang preview">↻</button>
                            </div>
                        </div>

                        <div class="preview-wrap">
                            <div class="preview-frame" id="previewFrame">
                                <iframe id="codePreview" title="Hasil kode website" sandbox="allow-scripts"></iframe>
                            </div>
                        </div>
                    </div>

                    <section class="console-panel">
                        <div class="console-heading">
                            <div><span>⌘</span><strong>Console</strong></div>
                            <button type="button" id="clearConsole">Bersihkan</button>
                        </div>

                        <div class="console-output" id="consoleOutput">
                            <div class="console-empty">Belum ada pesan. Jalankan kode untuk melihat hasilnya.</div>
                        </div>
                    </section>

                </div>
            </div>
        </section>

        <footer class="materi-footer">
            <span>WebDev LMS</span>
            <span>Learn · Build · Grow</span>
        </footer>

    </main>
</div>

<canvas id="confetti"></canvas>
<div class="materi-toast" id="materiToast" role="status" aria-live="polite"></div>

<script type="application/json" id="materiData">@json($pageData)</script>

<!-- CodeMirror -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/css/css.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/htmlmixed/htmlmixed.min.js"></script>

<script src="{{ asset('js/materi.js') }}?v={{ @filemtime(public_path('js/materi.js')) }}"></script>
<script src="{{ asset('js/pomodoro.js') }}?v={{ @filemtime(public_path('js/pomodoro.js')) }}"></script>

</body>
</html>