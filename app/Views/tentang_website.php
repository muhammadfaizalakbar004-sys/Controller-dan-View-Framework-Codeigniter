<!DOCTYPE html>
<html>
<head>
    <title>Tentang</title>
    <style>
        body {
            font-family: Arial;
            background: url('<?= base_url('assets/img/backgroundTugas4.jpg'); ?>') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
        }
        .box {
            max-width: 800px;
            margin: auto;
            background: rgba(255, 255, 255, 0.85);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        h1 {
            text-align: center;
        }
        p {
            text-align: justify;
        }

        .soal {
            background: rgba(255, 255, 255, 0);
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        h3 {
            text-align: center;
        }
        .btn {
            margin-top: 15px;
            display: inline-block;
            padding: 8px 12px;
            background: #e74c3c;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Tentang Website</h1>
    <p>
    Website ini merupakan aplikasi sederhana yang dibuat untuk memenuhi tugas mata kuliah Pemrograman Web Lanjut. 
    Aplikasi ini dikembangkan menggunakan framework CodeIgniter 4 dengan menerapkan konsep MVC (Model-View-Controller).
    </p>
    <p>
    Fitur utama pada website ini meliputi halaman beranda yang menampilkan daftar artikel, halaman detail artikel 
    yang berisi informasi lengkap, halaman tentang website, serta halaman form tambah artikel (simulasi).
    </p>
    <p>
    Data artikel yang ditampilkan masih menggunakan data statis yang disimpan dalam controller, sehingga belum 
    terhubung dengan database. Namun , website ini sudah mampu menggambarkan alur kerja dasar dalam 
    pengembangan aplikasi web menggunakan framework.
    </p>
    <p>
    Tujuan dari pembuatan website ini adalah untuk memahami bagaimana cara mengelola tampilan (view) dan logika 
    program (controller), serta mengimplementasikan struktur MVC dalam pengembangan aplikasi web.
    </p>

    <div class="soal">
        <h3>Ketentuan Soal Penugasan</h3>
        <h5>Deskripsi Tugas </h5>
        <p>Mahasiswa diminta untuk menganalisis kebutuhan sistem sederhana dan
        engimplementasikannya menggunakan konsep MVC (Model–View–Controller) pada 
        framework CodeIgniter dengan fokus pada Controller dan View. Tugas ini bertujuan untuk 
        melatih kemampuan analisis, evaluasi, dan perancangan aplikasi web menggunakan framework.
        </p>
        <h5>Studi Kasus</h5>
        <p>Sebuah website manajemen artikel/blog sederhana akan dibuat untuk menampilkan informasi artikel kepada pengguna. <br>
        •	Halaman Home yang menampilkan daftar artikel <br>
        •	Halaman Detail Artikel <br>
        •	Halaman Tentang Website <br>
        •	Halaman Form Tambah Artikel (simulasi) <br>
        •	Data artikel dapat berupa data statis (array) di dalam controller
        </p>
    </div>

    <h3>Nama Anggota Kelompok</h3>
    <p>
    1. Yudhistira Wahyu Septianto (2023018001) <br>
    2. Neora Rifky Nur Pratama (2023018027)<br>
    3. Muhammad Faizal Akbar (2023018004)<br>
    4.
    </p>

    <a class="btn" href="<?= base_url('artikel'); ?>">Kembali</a>
</div>

</body>
</html>