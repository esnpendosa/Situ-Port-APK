<?php
/**
 * Indonesian translations for the static pages (keyed by page slug).
 * Titles and bodies fall back to the database row when a slug is absent here.
 */
$share = '50';

return [
    'about' => [
        'title' => 'Tentang PortForge',
        'body' => <<<HTML
<h2>Satu katalog untuk port Android</h2>
<p>PortForge adalah katalog berbasis komunitas yang membantu pemain menemukan game PC dan konsol yang diadaptasi untuk ponsel dan tablet Android. Kami tidak mengembangkan setiap port yang terdaftar di sini — kami mengumpulkan rilis dari berbagai kreator agar lebih mudah membandingkan versi, memeriksa kebutuhan perangkat, dan membaca catatan pemasangan sebelum mengunduh.</p>
<h2>Yang akan Anda temukan di setiap halaman</h2>
<ul>
<li>Versi, edisi, dan tanggal pembaruan terakhir</li>
<li>Kebutuhan penyimpanan, RAM, dan Android</li>
<li>Tangkapan layar, changelog, dan panduan pemasangan langkah demi langkah</li>
<li>Opsi unduhan untuk APK launcher dan, bila diperlukan, paket data</li>
</ul>
<h2>Kredit tetap milik kreator</h2>
<p>Setiap entri dikelola oleh porter independen. Nama kreator dan tautan proyek ditampilkan di setiap halaman, dan mitra terdaftar dapat menerbitkan pembaruan langsung melalui dashboard kreator.</p>
<h2>Bagaimana situs ini dibiayai</h2>
<p>PortForge gratis digunakan. Biaya hosting dan bandwidth dibayar dari iklan di halaman unduhan serta penempatan bersponsor yang diberi label jelas. Kami tidak pernah menyisipkan iklan atau perangkat lunak yang tidak diinginkan ke dalam file yang kami daftarkan.</p>
HTML,
    ],
    'authors' => [
        'title' => 'Untuk Kreator Port',
        'body' => <<<HTML
<h2>Bawa port Android Anda ke lebih banyak pemain</h2>
<p>PortForge mengundang kreator port untuk menerbitkan dan memelihara rilis mereka di sini. Jangkau audiens yang sedang mencari port Android, perbarui halaman unduhan Anda, dan dapatkan <strong>bagi hasil {$share}%</strong> dari pendapatan iklan yang dihasilkan halaman unduhan Anda.</p>
<h2>Yang Anda dapatkan</h2>
<ul>
<li><strong>Port Anda, halaman Anda.</strong> Kami dapat menugaskan Anda ke entri yang sudah ada atau membuat entri baru yang Anda kelola.</li>
<li><strong>Terbitkan pembaruan.</strong> Build baru, changelog, kebutuhan perangkat, dan catatan perangkat yang diuji, semuanya dari satu formulir.</li>
<li><strong>Bagi hasil halaman unduhan.</strong> Bagi hasil {$share}% dari pendapatan iklan yang tampil di halaman unduhan Anda, dihitung bulanan dan dibayarkan dalam USDT.</li>
<li><strong>Audiens yang lebih luas.</strong> Halaman Anda terdaftar di katalog, sitemap, dan newsletter mingguan.</li>
</ul>
<h2>Cara penerbitan</h2>
<ol>
<li><strong>Siapkan port Anda.</strong> Deskripsi, beberapa tangkapan layar, kebutuhan perangkat, dan catatan pemasangan.</li>
<li><strong>Unggah file Anda.</strong> Bagikan build terbaru atau tautkan hosting Anda sendiri.</li>
<li><strong>Pemeriksaan moderasi singkat.</strong> Kami menguji launcher sebelum diterbitkan.</li>
<li><strong>Jangkau komunitas.</strong> Setelah disetujui, port Anda diterbitkan dan mulai menghitung unduhan.</li>
</ol>
<h2>Bagaimana penghasilan dihitung</h2>
<p>Bagi hasil dihitung berdasarkan impresi dan klik iklan yang tercatat di halaman unduhan port Anda. Angka {$share}% adalah penawaran bawaan; ketentuan akhir disepakati secara individual. Penghasilan bergantung pada lalu lintas dan minat pengguna, sehingga kami tidak dapat menjanjikan jumlah tetap.</p>
<h2>Daftar bergabung</h2>
<p>Kirimkan port Anda, tautan, dan perkenalan singkat melalui formulir di bawah. Kami biasanya membalas dalam dua hari kerja.</p>
HTML,
    ],
    'guide' => [
        'title' => 'Panduan Pemasangan',
        'body' => <<<HTML
<h2>Sebelum memasang</h2>
<p>Port Android didistribusikan di luar Play Store, sehingga perangkat Anda akan meminta izin untuk memasang aplikasi dari sumber tidak dikenal. Aktifkan izin tersebut hanya untuk browser atau pengelola file yang Anda gunakan untuk mengunduh file.</p>
<h2>Langkah demi langkah</h2>
<ol>
<li><strong>Periksa kebutuhan</strong> di halaman port: versi Android, ruang kosong, RAM, dan arsitektur prosesor (sebagian besar port membutuhkan perangkat arm64 64-bit).</li>
<li><strong>Unduh APK</strong> menggunakan tombol unduh. Anda akan melewati halaman bersponsor singkat terlebih dahulu, lalu tautan aman sekali pakai akan memulai unduhan.</li>
<li><strong>Pasang APK.</strong> Buka notifikasi atau temukan file di folder Unduhan dan ketuk Pasang.</li>
<li><strong>Tambahkan data game bila perlu.</strong> Sebagian port membutuhkan paket data. Ekstrak isinya ke <code>/Android/obb/&lt;package-name&gt;/</code> atau <code>/Android/data/&lt;package-name&gt;/</code> persis seperti yang dijelaskan di catatan.</li>
<li><strong>Jalankan dan atur.</strong> Berikan izin penyimpanan, pilih resolusi dan kontrol di launcher, lalu mulai game.</li>
</ol>
<h2>Pertanyaan umum</h2>
<h3>Apa arti "Launcher only"?</h3>
<p>Unduhan berisi launcher yang menjalankan game, tetapi tidak menyertakan file game asli. Anda perlu menyalin file tersebut dari salinan game asli yang Anda miliki.</p>
<h3>Mengapa game tertutup saat dijalankan?</h3>
<p>Biasanya karena salah satu dari tiga hal: paket data berada di folder yang salah, perangkat tidak memiliki fitur grafis yang dibutuhkan (Vulkan 1.1 / OpenGL ES 3.1), atau RAM kosong terlalu kecil. Mulai ulang ponsel, tutup aplikasi latar belakang, lalu coba lagi.</p>
<h3>Bisakah memakai controller?</h3>
<p>Bisa. Sebagian besar port mendukung gamepad Bluetooth (Xbox, DualShock, DualSense, dan gamepad XInput generik). Pasangkan controller di pengaturan Android sebelum menjalankan game.</p>
<h3>Apakah filenya aman?</h3>
<p>Kami menguji launcher sebelum menerbitkan dan tidak pernah menyisipkan iklan atau perangkat lunak tambahan ke file yang kami hosting. Sebagian launcher memiliki kode anti-tamper yang mungkin ditandai sebagai false positive oleh pemindai keamanan — jika ragu, jangan pasang.</p>
<h2>Peringatan Play Protect</h2>
<p>Google Play Protect dapat menampilkan peringatan tentang aplikasi yang dipasang dari luar Play Store. Baca peringatannya, periksa sumber file, dan lanjutkan hanya jika Anda memercayai halaman tempat Anda mengunduh.</p>
HTML,
    ],
    'contact' => [
        'title' => 'Kontak',
        'body' => <<<HTML
<h2>Hubungi kami</h2>
<p>Ada pertanyaan tentang entri, tautan unduhan yang rusak, iklan, atau kemitraan? Isi formulir di bawah dan kami akan menghubungi Anda kembali. Kami berupaya membalas dalam dua hari kerja.</p>
<p>Kontak pengembang: <a href="mailto:aadscreet@gmail.com">aadscreet@gmail.com</a>.</p>
HTML,
    ],
    'requests' => [
        'title' => 'Ajukan Port',
        'body' => <<<HTML
<h2>Game apa yang sebaiknya di-port berikutnya?</h2>
<p>Beri tahu kami game PC atau konsol yang ingin Anda lihat di Android. Permintaan dengan judul game, genre, dan alasan singkat paling berguna — dan jika ada kreator yang mengambilnya, kami akan menyebutkannya di newsletter mingguan.</p>
HTML,
    ],
    'dmca' => [
        'title' => 'DMCA / Penghapusan',
        'body' => <<<HTML
<h2>Masalah hak cipta</h2>
<p>PortForge menghormati karya pengembang game, penerbit, dan kreator port. Kami tidak meng-hosting salinan bajakan dari game asli, dan kami tidak mengklaim kepemilikan atas file pihak ketiga yang terdaftar di katalog ini.</p>
<h2>Mengajukan permintaan</h2>
<p>Jika Anda yakin suatu entri atau file melanggar hak cipta Anda, kirim email kepada kami dengan:</p>
<ul>
<li>Nama, organisasi, dan detail kontak Anda</li>
<li>URL persis halaman atau file yang dimaksud</li>
<li>Deskripsi karya berhak cipta</li>
<li>Pernyataan bahwa Anda memiliki keyakinan baik bahwa penggunaan tersebut tidak diizinkan</li>
<li>Pernyataan, dengan ancaman hukuman sumpah palsu, bahwa informasi akurat dan Anda adalah pemilik atau agen resmi</li>
</ul>
<p>Permintaan yang sah diproses dalam 72 jam. Halaman disembunyikan sementara saat kami meninjau, dan pelanggar berulang dihapus dari katalog.</p>
HTML,
    ],
    'privacy' => [
        'title' => 'Kebijakan Privasi',
        'body' => <<<HTML
<h2>Yang kami kumpulkan</h2>
<p>Kami menekan pengumpulan data seminimal mungkin. Saat Anda menjelajahi PortForge, server kami mencatat alamat IP, user agent browser, halaman yang diminta, dan waktu permintaan untuk keamanan serta statistik agregat. Kami tidak mewajibkan akun untuk menjelajahi atau mengunduh.</p>
<h2>Cookie</h2>
<p>Kami menggunakan cookie sesi kecil untuk keamanan (perlindungan CSRF) dan untuk mengingat preferensi tema di browser Anda. Mitra iklan dan alat analitik, bila diaktifkan oleh pengelola situs, dapat memasang cookie mereka sendiri atau menggunakan web beacon. Anda dapat memblokir cookie di pengaturan browser.</p>
<h2>Formulir</h2>
<p>Saat Anda mengirim pesan, mengajukan port, atau mendaftar program mitra, kami menyimpan nama, alamat email, dan pesan yang Anda berikan agar dapat merespons. Langganan newsletter hanya menyimpan alamat email Anda dan dapat dihapus kapan saja atas permintaan.</p>
<h2>Iklan</h2>
<p>Iklan di halaman unduhan diberi label. Jumlah impresi dan klik iklan disimpan dalam bentuk agregat; kami tidak membuat profil pribadi darinya. Jaringan iklan pihak ketiga, bila digunakan, mengikuti kebijakan privasi mereka sendiri.</p>
<h2>Pilihan Anda</h2>
<p>Untuk meminta salinan atau penghapusan informasi apa pun yang Anda kirimkan kepada kami, hubungi alamat email di halaman kontak.</p>
HTML,
    ],
    'terms' => [
        'title' => 'Ketentuan Penggunaan',
        'body' => <<<HTML
<h2>Menggunakan PortForge</h2>
<p>Dengan mengakses situs web ini, Anda menyetujui ketentuan ini. PortForge adalah katalog port Android dari game PC dan konsol. Entri disediakan untuk informasi; unduhan disediakan oleh kreator atau hosting masing-masing.</p>
<h2>Penggunaan yang dapat diterima</h2>
<ul>
<li>Jangan mencoba merusak, membebani secara berlebihan, atau menyalahgunakan situs web atau sistem unduhannya.</li>
<li>Jangan melakukan scraping katalog dengan laju yang mengganggu layanan bagi pengunjung lain.</li>
<li>Jangan menggunakan bagian komentar untuk spam, pelecehan, atau konten ilegal.</li>
</ul>
<h2>Konten pihak ketiga</h2>
<p>Nama kreator, merek dagang, dan judul game adalah milik pemiliknya masing-masing. Port adalah adaptasi tidak resmi kecuali dinyatakan lain. Anda bertanggung jawab memastikan bahwa penggunaan Anda atas file apa pun mematuhi hukum negara Anda dan hak pemilik game asli.</p>
<h2>Tanpa jaminan</h2>
<p>Katalog disediakan "sebagaimana adanya" tanpa jaminan apa pun. Kami berusaha menguji dan memperbarui entri, tetapi tidak dapat menjamin bahwa suatu port akan berjalan pada setiap konfigurasi perangkat.</p>
<h2>Perubahan</h2>
<p>Kami dapat memperbarui ketentuan ini dari waktu ke waktu. Tetap menggunakan situs setelah perubahan berarti Anda menerima ketentuan yang direvisi.</p>
HTML,
    ],
    'disclaimer' => [
        'title' => 'Penafian',
        'body' => <<<HTML
<h2>Informasi umum</h2>
<p>PortForge tidak mengembangkan game atau port yang terdaftar di sini kecuali dinyatakan secara eksplisit. Semua kredit, nomor versi, dan catatan pemasangan berasal dari kreator masing-masing atau dari pengujian sebelum penerbitan.</p>
<h2>Ketersediaan unduhan</h2>
<p>Entri tidak menjamin tautan unduhan masih aktif, atau bahwa port kompatibel dengan perangkat Anda. Sebagian launcher membutuhkan file game yang harus Anda salin dari salinan game asli yang Anda miliki secara sah.</p>
<h2>Keamanan</h2>
<p>Kami memindai dan menguji launcher sebelum menerbitkan, tetapi tidak ada pemindaian yang dapat membuktikan file sepenuhnya bebas risiko. Pasang dengan hati-hati dan gunakan alat keamanan yang tepercaya. Google Play Protect dan layanan serupa dapat menampilkan peringatan tentang aplikasi yang dipasang di luar toko resmi.</p>
<h2>Pengungkapan afiliasi dan iklan</h2>
<p>Situs ini didukung oleh iklan. Penempatan bersponsor diberi label. Pengiklan tidak memengaruhi entri editorial, rating, atau komentar.</p>
HTML,
    ],
];
