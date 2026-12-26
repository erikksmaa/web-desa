<?php

/*
 * Isi contoh untuk website desa. Semua nama orang, angka kegiatan, nomor telepon, dan peristiwa di sini rekaan.
 * Visi, misi, sejarah, luas, penduduk, dan batas wilayah diambil dari rancangan awal website desa.
 *
 * days: berapa hari sebelum hari ini. week dan day: pekan relatif terhadap pekan ini, dan hari (0 = Senin).
 */

return [
    'settings' => [
        'site.name' => 'Desa Kaliprau',
        'site.tagline' => 'Informasi, layanan, dan kabar warga dari desa melati di pesisir Pemalang.',
        'village.address' => "Balai Desa Kaliprau\nKecamatan Ulujami, Kabupaten Pemalang\nJawa Tengah",
        'village.phone' => '(0285) 555-0142',
        'village.email' => 'balaidesa@kaliprau.example',
        'village.office_hours' => "Senin sampai Kamis: 08.00 sampai 15.00\nJumat: 08.00 sampai 11.00\nSabtu, Minggu, dan hari libur: tutup",
        'village.area' => '4.170.000 m²',
        'village.population' => '8.659 jiwa',
        'village.families' => '2.540 KK',
        'village.hamlets' => '4 dusun, 32 RT',
        'village.border_north' => 'Laut Jawa',
        'village.border_east' => 'Desa Tasikrejo',
        'village.border_south' => 'Desa Rowosari',
        'village.border_west' => 'Desa Kertosari',
        'village.vision' => 'Mewujudkan desa yang mandiri, transparan, dan sejahtera dengan mengedepankan pelayanan publik berkualitas, pemberdayaan masyarakat, serta pelestarian nilai gotong royong dalam kehidupan bermasyarakat.',
        'village.mission' => "Meningkatkan kualitas pelayanan publik desa secara cepat, transparan, dan akuntabel berbasis teknologi.\nMendorong kemandirian ekonomi masyarakat melalui pengembangan potensi lokal seperti UMKM, pertanian, dan pariwisata desa.\nMewujudkan tata kelola pemerintahan desa yang bersih dan partisipatif dengan melibatkan seluruh elemen masyarakat.\nMemperkuat nilai kebersamaan dan gotong royong dalam kehidupan sosial warga desa.\nMeningkatkan pembangunan infrastruktur desa yang merata dan berkelanjutan demi menunjang kesejahteraan warga.\nMenjaga kelestarian lingkungan hidup sebagai bagian dari pembangunan berwawasan lingkungan.",
        'village.history' => "Desa Kaliprau merupakan salah satu desa di wilayah Kecamatan Ulujami, Kabupaten Pemalang, Jawa Tengah. Nama Kaliprau berasal dari kata kali yang berarti sungai, dan prau yang berarti perahu. Konon, pada masa lalu wilayah ini merupakan daerah aliran sungai yang ramai dilalui perahu para pedagang dan nelayan, sehingga kegiatan ekonomi masyarakat sangat bergantung pada jalur air.\n\nDalam perjalanan sejarahnya, Desa Kaliprau mengalami banyak perubahan, terutama setelah masa kemerdekaan Republik Indonesia. Pemerintah desa mulai dibentuk secara resmi, dan pembagian RT dan RW mulai diterapkan untuk memudahkan pelayanan kepada masyarakat.\n\nSaat ini, Desa Kaliprau terus berkembang dengan masyarakat yang hidup rukun dan bergotong royong, serta memiliki potensi di sektor pertanian, peternakan, dan perikanan.",
        'village.head_welcome' => "Assalamu'alaikum warahmatullahi wabarakatuh.\n\nSelamat datang di website Desa Kaliprau. Lewat halaman ini kami ingin warga lebih mudah mendapat kabar desa, mengunduh formulir, dan mengetahui jadwal kegiatan tanpa harus datang ke balai desa terlebih dahulu.\n\nKami terbuka terhadap saran. Bila ada informasi yang kurang jelas atau perlu diperbarui, silakan sampaikan kepada perangkat desa pada jam pelayanan.\n\nWassalamu'alaikum warahmatullahi wabarakatuh.",
        'footer.description' => 'Desa pesisir di Kecamatan Ulujami yang hidup dari sawah, tambak, dan kebun melati.',
        'social.facebook' => 'https://www.facebook.com/',
        'social.instagram' => 'https://www.instagram.com/',
        'social.youtube' => 'https://www.youtube.com/',
        'map.embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31690.671973547924!2d109.54984426136373!3d-6.850507451604594!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7027ffc2ceadef%3A0x5027a76e35651a0!2sKaliprahu%2C%20Kaliprau%2C%20Kec.%20Ulujami%2C%20Kabupaten%20Pemalang%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1753608882085!5m2!1sid!2sid',
    ],

    'banners' => [
        ['title' => 'Selamat datang di Desa Kaliprau', 'subtitle' => 'Kabar warga, layanan, dan agenda desa dalam satu tempat.', 'image' => 'resources/images/hero-desa.jpg', 'cta' => ['Kenali desa kami', 'profile.index']],
        ['title' => 'Harum melati dari pesisir Pemalang', 'subtitle' => 'Kebun melati menjadi sumber penghasilan harian bagi banyak keluarga.', 'image' => 'melati-putih', 'cta' => ['Baca kabar petani', 'news.index']],
        ['title' => 'Hidup dari sawah dan tambak', 'subtitle' => 'Petani dan petambak merawat lahan yang sama dari generasi ke generasi.', 'image' => 'resources/images/sawah-desa.jpg', 'cta' => ['Lihat galeri desa', 'gallery.index']],
        ['title' => 'Bersama menjaga pesisir', 'subtitle' => 'Ikuti jadwal tanam bakau, kerja bakti, dan musyawarah di kalender desa.', 'image' => 'perahu-senja', 'cta' => ['Buka kalender agenda', 'agendas.index']],
    ],

    'officials' => [
        ['Purwanto Hadisiswoyo', 'Kepala Desa', 'Memimpin pemerintahan desa dan memimpin musyawarah desa bersama BPD.'],
        ['Agus Prasetyana', 'Sekretaris Desa', 'Mengoordinasikan administrasi desa dan menyiapkan dokumen perencanaan.'],
        ['Siti Maesaroh', 'Kaur Tata Usaha dan Umum', 'Mengurus surat masuk dan keluar, arsip, serta inventaris balai desa.'],
        ['Dewi Kusumaningrum', 'Kaur Keuangan', 'Mengelola kas desa dan menyusun laporan keuangan.'],
        ['Bayu Setyadarma', 'Kaur Perencanaan', 'Menyusun rencana kerja desa dan memantau pelaksanaan kegiatan.'],
        ['Tarmuji Wibisana', 'Kasi Pemerintahan', 'Melayani urusan kependudukan, pertanahan, dan ketertiban.'],
        ['Nur Azizatun', 'Kasi Pelayanan', 'Membantu warga mengurus surat keterangan dan legalisasi dokumen.'],
        ['Eko Widiyarso', 'Kasi Kesejahteraan', 'Mengurus kegiatan pembangunan, kesehatan, dan bantuan sosial.'],
        ['Rasmadi Subrata', 'Kepala Dusun Krajan', 'Menghubungkan warga Dusun Krajan dengan pemerintah desa.'],
        ['Kusnanto Wirya', 'Kepala Dusun Lor', 'Menghubungkan warga Dusun Lor dengan pemerintah desa.'],
        ['Solikin Atmaja', 'Kepala Dusun Pesisir', 'Mendampingi warga nelayan dan petambak di wilayah pesisir.'],
    ],

    'news_categories' => ['Pemerintahan Desa', 'Kegiatan Warga', 'Layanan Publik', 'Pembangunan', 'Ekonomi Warga'],

    'news' => [
        ['days' => 0, 'views' => 86, 'category' => 'Ekonomi Warga', 'image' => 'melati-kebun', 'title' => 'Bunga melati sedang lebat, warga memetik sejak subuh',
            'excerpt' => 'Hujan yang turun merata membuat kebun melati di sisi utara desa berbunga lebih banyak dari biasanya.',
            'content' => "Sebelum matahari terbit, kebun melati di Dusun Lor sudah ramai oleh warga yang memetik kuncup bunga. Kuncup harus dipetik saat masih tertutup agar tetap segar ketika sampai di tangan pembeli.\n\nMenurut Rukmini, salah seorang pemetik, bunga sedang lebat sejak dua pekan terakhir. Dalam satu pagi ia bisa memetik hampir dua kali lipat dibanding bulan lalu. \"Kalau hujannya pas, tidak terlalu deras, bunganya bagus,\" katanya.\n\nMelati dari desa ini dijual ke pengepul untuk dironce menjadi hiasan pengantin dan sebagian dikirim sebagai campuran teh. Harga bunga biasanya naik menjelang musim hajatan.\n\nPemerintah desa berencana mengadakan pelatihan merawat tanaman melati bersama penyuluh pertanian. Jadwalnya akan diumumkan lewat website ini dan melalui ketua RT."],
        ['days' => 2, 'views' => 143, 'category' => 'Pembangunan', 'image' => 'irigasi', 'title' => 'Saluran irigasi selesai dikeruk, air kembali sampai ke ujung sawah',
            'excerpt' => 'Endapan lumpur yang menghambat aliran air sudah dibersihkan. Petani bisa mulai menyiapkan lahan.',
            'content' => "Pengerukan saluran irigasi yang dikerjakan sejak awal bulan sudah selesai. Air kini mengalir lancar sampai ke petak sawah paling ujung, yang pada musim lalu sering kekeringan.\n\nPekerjaan dilakukan dengan sistem padat karya. Warga yang ikut bekerja menerima upah harian dari anggaran desa. Selain mengeruk lumpur, warga juga memperbaiki dua pintu air yang bocor.\n\nTarmuji Wibisana dari pemerintah desa meminta warga tidak membuang sampah ke saluran. Saat pengerukan, petugas menemukan banyak plastik yang menyumbat gorong-gorong.\n\nPembagian giliran air tetap mengikuti jadwal kelompok tani. Petani yang airnya belum lancar bisa melapor kepada kepala dusun masing-masing."],
        ['days' => 4, 'views' => 211, 'category' => 'Kegiatan Warga', 'image' => 'tanam-mangrove', 'title' => 'Warga dan pelajar menanam bibit bakau di tepi pantai',
            'excerpt' => 'Ratusan bibit bakau ditanam untuk menahan abrasi yang mulai mendekati area tambak.',
            'content' => "Puluhan warga Dusun Pesisir bersama pelajar menanam bibit bakau di tepi pantai pada Minggu pagi. Penanaman dipusatkan di titik yang paling sering terkena ombak saat air pasang.\n\nBibit ditancapkan bersama tongkat bambu agar tidak hanyut. Setiap kelompok bertanggung jawab memeriksa bibitnya sebulan sekali dan mengganti yang mati.\n\n\"Dulu jarak tambak ke pantai masih jauh. Sekarang makin dekat, jadi harus dijaga bersama,\" kata Solikin Atmaja, Kepala Dusun Pesisir.\n\nPenanaman berikutnya dijadwalkan bulan depan. Warga yang ingin ikut bisa melihat tanggalnya di kalender agenda desa."],
        ['days' => 7, 'views' => 97, 'category' => 'Ekonomi Warga', 'image' => 'bandeng', 'title' => 'Panen bandeng jelang akhir tahun, ukuran ikan lebih seragam',
            'excerpt' => 'Petambak mulai memanen bandeng yang ditebar pertengahan tahun. Sebagian langsung dibeli warga di tepi tambak.',
            'content' => "Beberapa petambak di Dusun Pesisir mulai memanen bandeng pekan ini. Ikan yang ditebar pada pertengahan tahun tumbuh cukup seragam sehingga lebih mudah dijual.\n\nPanen dilakukan pagi hari ketika air tambak masih dingin. Ikan kemudian disortir menurut ukuran dan dimasukkan ke dalam wadah berisi es.\n\nSebagian hasil panen dibeli langsung oleh warga, sisanya dibawa ke pasar. Beberapa ibu rumah tangga juga mengolahnya menjadi bandeng presto untuk dijual menjelang libur akhir tahun."],
        ['days' => 9, 'views' => 178, 'category' => 'Layanan Publik', 'image' => 'tensi', 'title' => 'Posyandu lansia kini memeriksa tekanan darah setiap bulan',
            'excerpt' => 'Pemeriksaan gratis untuk warga lanjut usia di semua dusun. Cukup membawa kartu periksa.',
            'content' => "Warga lanjut usia kini bisa memeriksakan tekanan darah setiap bulan di posyandu dusun masing-masing. Pemeriksaan tidak dipungut biaya.\n\nSelain tekanan darah, kader juga mencatat berat badan dan keluhan kesehatan. Bila hasilnya perlu ditindaklanjuti, warga akan dibantu mendaftar ke puskesmas.\n\nNur Azizatun mengingatkan agar warga membawa kartu periksa supaya perkembangannya bisa dipantau dari bulan ke bulan. Warga yang belum punya kartu akan dibuatkan di tempat.\n\nJadwal lengkap setiap dusun bisa diunduh di halaman Berkas."],
        ['days' => 12, 'views' => 132, 'category' => 'Kegiatan Warga', 'image' => 'belajar-komputer', 'title' => 'Anak-anak belajar komputer di balai desa setiap Sabtu sore',
            'excerpt' => 'Kelas gratis ini diajar oleh pemuda desa dan terbuka untuk siswa SD kelas lima sampai SMP.',
            'content' => "Balai desa ramai oleh anak-anak setiap Sabtu sore. Mereka belajar mengetik, membuat dokumen, dan mencari bahan pelajaran di internet dengan bimbingan pemuda desa.\n\nKelas dibagi menjadi dua kelompok karena jumlah komputer terbatas. Satu komputer dipakai bergantian oleh dua anak.\n\nOrang tua yang ingin mendaftarkan anaknya bisa datang ke balai desa pada jam pelayanan. Peserta tidak dipungut biaya, tetapi diminta hadir secara rutin."],
        ['days' => 15, 'views' => 164, 'category' => 'Ekonomi Warga', 'image' => 'batik-tulis', 'title' => 'Ibu-ibu Dusun Tengah belajar membatik motif melati',
            'excerpt' => 'Pelatihan enam kali pertemuan ini menyiapkan kelompok perajin batik yang pertama di desa.',
            'content' => "Belasan ibu di Dusun Tengah mengikuti pelatihan membatik selama enam kali pertemuan. Motif yang dipelajari mengambil bentuk bunga melati, tanaman yang banyak tumbuh di desa ini.\n\nPada pertemuan pertama, peserta belajar membuat pola dan memegang canting. Pertemuan berikutnya dilanjutkan dengan pewarnaan dan pelorodan malam.\n\nSetelah pelatihan selesai, peserta akan membentuk kelompok usaha. Pemerintah desa membantu menyediakan tempat kerja bersama dan mengenalkan hasilnya di acara kecamatan."],
        ['days' => 19, 'views' => 205, 'category' => 'Kegiatan Warga', 'image' => 'bola-ibu', 'title' => 'Laga persahabatan ibu-ibu antar-RT berlangsung meriah',
            'excerpt' => 'Pertandingan yang digelar di lapangan desa ini lebih banyak mengundang tawa daripada gol.',
            'content' => "Lapangan desa penuh oleh sorak penonton saat tim ibu-ibu antar-RT bertanding sepak bola. Pertandingan berlangsung singkat, sepuluh menit setiap babak, dan lebih banyak mengundang tawa daripada gol.\n\nPanitia sengaja tidak memungut biaya pendaftaran agar semua RT bisa ikut. Hadiahnya berupa bahan pokok yang dikumpulkan dari sumbangan warga.\n\nKarena peminatnya banyak, panitia berencana mengadakan pertandingan serupa pada peringatan hari kemerdekaan tahun depan."],
        ['days' => 23, 'views' => 118, 'category' => 'Pemerintahan Desa', 'image' => 'pasar', 'title' => 'Penataan lapak pasar pagi dibahas bersama pedagang',
            'excerpt' => 'Pedagang dan pemerintah desa sepakat menggeser sebagian lapak agar jalan tidak macet.',
            'content' => "Pemerintah desa mengundang pedagang pasar pagi untuk membahas penataan lapak. Pada jam ramai, kendaraan sering terhenti karena sebagian lapak memakai badan jalan.\n\nHasil pertemuan menyepakati lapak sayur dan ikan digeser ke sisi timur. Tempat parkir sepeda motor dipindah ke halaman belakang.\n\nPenataan dilakukan bertahap mulai awal bulan. Pedagang tidak dikenai biaya pemindahan."],
        ['days' => 28, 'views' => 91, 'category' => 'Kegiatan Warga', 'image' => 'bibit', 'title' => 'Bibit sayur gratis untuk pekarangan rumah',
            'excerpt' => 'Setiap keluarga bisa mengambil bibit cabai, tomat, dan seledri di balai desa selama persediaan ada.',
            'content' => "Pemerintah desa bersama ibu-ibu PKK membagikan bibit sayur untuk ditanam di pekarangan. Tersedia bibit cabai, tomat, dan seledri.\n\nPekarangan yang sempit bukan halangan. Bibit bisa ditanam di dalam polybag, ember bekas, atau karung.\n\nKader PKK akan berkeliling untuk membantu warga yang tanamannya terserang hama. Hasil panen boleh dipakai sendiri atau dijual melalui kelompok wanita tani."],
        ['days' => 34, 'views' => 76, 'category' => 'Layanan Publik', 'image' => 'buku', 'title' => 'Pojok baca balai desa menerima sumbangan buku',
            'excerpt' => 'Buku anak, pertanian, dan keterampilan paling banyak dicari pengunjung.',
            'content' => "Pojok baca di balai desa kini buka setiap jam pelayanan. Warga yang menunggu surat selesai bisa membaca di tempat atau meminjam buku selama satu pekan.\n\nBuku anak, pertanian, dan keterampilan paling banyak dicari. Karena jumlahnya masih sedikit, pengelola menerima sumbangan buku bekas yang masih layak baca.\n\nSumbangan bisa diserahkan langsung ke petugas di balai desa."],
        ['days' => 41, 'views' => 154, 'category' => 'Pembangunan', 'image' => 'petani', 'title' => 'Musim tanam dimulai, pupuk disalurkan lewat kelompok tani',
            'excerpt' => 'Petani diminta memastikan namanya sudah tercatat di kelompok tani sebelum mengambil pupuk.',
            'content' => "Petani mulai menanam padi setelah hujan turun beberapa hari berturut-turut. Untuk mendukung musim tanam ini, pupuk disalurkan melalui kelompok tani di setiap dusun.\n\nPetani diminta memastikan namanya sudah tercatat sebelum mengambil pupuk. Pencatatan bisa dilakukan dengan membawa fotokopi KTP dan keterangan luas lahan.\n\nPenyuluh pertanian menyarankan jarak tanam yang tidak terlalu rapat agar hama lebih mudah dikendalikan."],
    ],

    'announcements' => [
        ['days' => 0, 'expires' => 12, 'title' => 'Jam pelayanan balai desa selama libur akhir tahun', 'content' => "Pelayanan di balai desa tutup pada tanggal merah dan cuti bersama akhir tahun. Pelayanan dibuka kembali pada hari kerja berikutnya mulai pukul 08.00 WIB.\n\nUntuk keperluan mendesak seperti surat keterangan kematian, warga dapat menghubungi kepala dusun masing-masing."],
        ['days' => 1, 'expires' => 30, 'title' => 'Pemutakhiran data keluarga penerima bantuan', 'content' => "Warga penerima bantuan sosial diminta memeriksa data keluarganya di balai desa. Bawa KTP dan Kartu Keluarga asli beserta fotokopinya.\n\nPemeriksaan ini tidak dipungut biaya dan tidak boleh diwakilkan kepada pihak di luar keluarga."],
        ['days' => 3, 'expires' => 45, 'title' => 'Pendaftaran bantuan alat usaha untuk UMKM', 'content' => "Pelaku usaha rumahan yang sudah berjalan sedikitnya enam bulan dapat mendaftar bantuan alat usaha.\n\nSyarat pendaftaran: fotokopi KTP, surat keterangan usaha, dan foto tempat usaha. Formulir keterangan usaha tersedia di halaman Berkas."],
        ['days' => 6, 'expires' => null, 'title' => 'Waspada demam berdarah pada musim hujan', 'content' => "Warga diminta menguras bak mandi sepekan sekali, menutup tempat penampungan air, dan mengubur barang bekas yang bisa menampung air hujan.\n\nBila ada anggota keluarga yang demam lebih dari dua hari, segera periksakan ke puskesmas."],
        ['days' => 11, 'expires' => null, 'title' => 'Iuran sampah dibayarkan melalui ketua RT', 'content' => "Mulai bulan depan iuran sampah dibayarkan melalui ketua RT, tidak lagi kepada petugas pengangkut. Setiap pembayaran akan dicatat dan diberi tanda terima.\n\nSampah diangkut setiap Selasa dan Jumat pagi."],
    ],

    'agendas' => [
        ['week' => -4, 'day' => 6, 'start' => '07:00', 'end' => '10:00', 'title' => 'Kerja bakti membersihkan saluran air', 'location' => 'Dusun Krajan', 'description' => 'Warga membersihkan saluran air menjelang puncak musim hujan. Bawa cangkul, sabit, atau karung.'],
        ['week' => -3, 'day' => 5, 'start' => '08:00', 'end' => '11:00', 'title' => 'Posyandu balita Dusun Krajan', 'location' => 'Balai desa', 'description' => 'Penimbangan, pengukuran tinggi badan, dan pemberian makanan tambahan. Bawa buku KIA.'],
        ['week' => -2, 'day' => 3, 'start' => '19:30', 'end' => '22:00', 'title' => 'Musyawarah penyusunan anggaran desa', 'location' => 'Balai desa', 'description' => 'Pembahasan usulan kegiatan dari setiap dusun untuk anggaran tahun depan.'],
        ['week' => -1, 'day' => 6, 'start' => '06:30', 'end' => '10:00', 'title' => 'Penanaman bakau di pesisir', 'location' => 'Pantai Dusun Pesisir', 'description' => 'Penanaman bersama warga dan pelajar. Panitia menyediakan bibit dan sarung tangan.'],
        ['week' => 0, 'day' => 6, 'start' => '06:00', 'end' => '08:00', 'title' => 'Senam sehat warga', 'location' => 'Lapangan desa', 'description' => 'Senam bersama untuk semua usia, dilanjutkan pemeriksaan tekanan darah gratis.'],
        ['week' => 1, 'day' => 1, 'start' => '09:00', 'end' => '12:00', 'title' => 'Rapat evaluasi kegiatan desa', 'location' => 'Balai desa', 'description' => 'Evaluasi pelaksanaan kegiatan selama setahun bersama BPD dan ketua RT.'],
        ['week' => 1, 'day' => 5, 'start' => '08:00', 'end' => '11:00', 'title' => 'Posyandu balita Dusun Krajan', 'location' => 'Balai desa', 'description' => 'Penimbangan dan imunisasi sesuai jadwal. Bawa buku KIA dan datang sebelum pukul 10.00.'],
        ['week' => 1, 'day' => 5, 'start' => '15:30', 'end' => '17:00', 'title' => 'Kelas komputer anak', 'location' => 'Balai desa', 'description' => 'Kelas gratis untuk siswa SD kelas lima sampai SMP. Pendaftaran di balai desa.'],
        ['week' => 2, 'day' => 2, 'start' => '08:00', 'end' => '11:00', 'title' => 'Posyandu lansia Dusun Lor', 'location' => 'Rumah kader Dusun Lor', 'description' => 'Pemeriksaan tekanan darah dan konsultasi kesehatan untuk warga lanjut usia.'],
        ['week' => 2, 'day' => 4, 'start' => '08:00', 'end' => '15:00', 'days' => 2, 'title' => 'Pelatihan membatik motif melati', 'location' => 'Rumah kerja Dusun Tengah', 'description' => 'Pertemuan lanjutan selama tiga hari untuk kelompok perajin batik. Bahan disediakan.'],
        ['week' => 3, 'day' => 3, 'start' => '19:30', 'end' => '21:30', 'title' => 'Musyawarah desa rencana kerja', 'location' => 'Balai desa', 'description' => 'Penyampaian rencana kerja desa dan tanya jawab dengan warga. Terbuka untuk umum.'],
        ['week' => 4, 'day' => 6, 'start' => '07:00', 'end' => '10:00', 'title' => 'Kerja bakti jalan lingkungan', 'location' => 'Dusun Lor dan Dusun Tengah', 'description' => 'Perbaikan bahu jalan dan pemangkasan pohon yang mengganggu kabel.'],
        ['week' => 6, 'day' => 6, 'start' => '06:30', 'end' => '10:00', 'title' => 'Penanaman bakau tahap kedua', 'location' => 'Pantai Dusun Pesisir', 'description' => 'Penggantian bibit yang mati dan penanaman di titik baru.'],
    ],

    'document_categories' => ['Peraturan Desa', 'Laporan Desa', 'Formulir Layanan'],

    'documents' => [
        ['days' => 1, 'downloads' => 64, 'category' => 'Formulir Layanan', 'file' => 'formulir-keterangan-domisili', 'title' => 'Formulir permohonan surat keterangan domisili', 'description' => 'Diisi sebelum datang ke balai desa. Lampirkan fotokopi KTP, KK, dan surat pengantar RT.'],
        ['days' => 3, 'downloads' => 41, 'category' => 'Formulir Layanan', 'file' => 'formulir-keterangan-usaha', 'title' => 'Formulir permohonan surat keterangan usaha', 'description' => 'Untuk pengajuan pinjaman, izin, dan pendaftaran bantuan UMKM.'],
        ['days' => 6, 'downloads' => 87, 'category' => 'Laporan Desa', 'file' => 'jadwal-posyandu', 'title' => 'Jadwal posyandu balita dan lansia', 'description' => 'Jadwal setiap dusun untuk enam bulan ke depan.'],
        ['days' => 14, 'downloads' => 29, 'category' => 'Laporan Desa', 'file' => 'laporan-realisasi-anggaran', 'title' => 'Ringkasan realisasi anggaran desa', 'description' => 'Ringkasan anggaran dan realisasi setiap bidang kegiatan.'],
        ['days' => 25, 'downloads' => 18, 'category' => 'Peraturan Desa', 'file' => 'peraturan-kebersihan-lingkungan', 'title' => 'Rancangan peraturan kebersihan lingkungan', 'description' => 'Naskah yang akan dibahas dalam musyawarah desa.'],
    ],

    'albums' => [
        ['days' => 3, 'title' => 'Hamparan sawah saat musim tanam', 'description' => 'Suasana sawah desa pada awal musim tanam.', 'photos' => ['sawah-pagi' => 'Sawah di pagi hari', 'petani' => 'Petani menyiangi padi', 'padi-muda' => 'Padi muda berumur tiga pekan', 'sawah-luas' => 'Pematang menuju ujung sawah']],
        ['days' => 6, 'title' => 'Kebun melati', 'description' => 'Melati tumbuh di pekarangan dan kebun warga di sisi utara desa.', 'photos' => ['melati-mekar' => 'Bunga yang sudah mekar', 'melati-putih' => 'Serumpun melati', 'melati-kebun' => 'Melati di kebun warga', 'melati-daun' => 'Tanaman melati setelah hujan']],
        ['days' => 10, 'title' => 'Pesisir dan hutan bakau', 'description' => 'Bakau menahan abrasi dan menjadi tempat ikan berkembang biak.', 'photos' => ['mangrove-sungai' => 'Bakau di tepi muara', 'mangrove-akar' => 'Akar napas bakau', 'pantai-senja' => 'Pantai menjelang malam', 'tanam-mangrove' => 'Menanam bibit baru']],
        ['days' => 16, 'title' => 'Tambak dan perahu nelayan', 'description' => 'Kegiatan warga pesisir dari pagi sampai petang.', 'photos' => ['perahu-biru' => 'Perahu bersandar', 'kampung-nelayan' => 'Menyiapkan perahu', 'tambak-jalan' => 'Pematang tambak', 'tambak' => 'Tambak di tepi jalan desa', 'perahu-senja' => 'Perahu saat matahari terbenam']],
        ['days' => 22, 'title' => 'Usaha warga', 'description' => 'Batik, masakan, dan pasar pagi yang menggerakkan ekonomi desa.', 'photos' => ['batik-motif' => 'Kain batik siap jual', 'batik-tulis' => 'Mewarnai kain', 'makanan' => 'Nasi urap buatan warga', 'pasar' => 'Pasar pagi']],
    ],
];
