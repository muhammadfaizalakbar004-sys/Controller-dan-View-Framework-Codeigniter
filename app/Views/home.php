<!DOCTYPE html>
<html>
<head>
    <title>Daftar Artikel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('<?= base_url('assets/img/backgroundTugas4.jpg'); ?>') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background: rgba(255, 255, 255, 0.7);
            padding: 20px;
            padding-bottom: 40px;
            margin-bottom: 15px;
            margin-top: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        .card {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        .card h3 {
            margin: 0;
            color: #f8f8f8;
        }
        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #3498db;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background: #2980b9;
        }
        .nav {
            text-align: center;
            margin-top: 20px;
        }
        .nav a {
            margin: 0 10px;
            text-decoration: none;
            color: #2c2a2a;
            font-weight: bold;
        }
        .btnTentang {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 12px;
            background: #3c9ae7;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btnTentang:hover {
            background: #2770ac;
        }
        .btnTambah {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 12px;
            background: #eee23d;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btnTambah:hover {
            background: #9e961e;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Daftar Artikel</h1>

    <?php foreach($artikel as $a): ?>
        <div class="card">
            <h3><?= $a['judul']; ?></h3>
            <a class="btn" href="<?= base_url('artikel/detail/'.$a['id']); ?>">Baca Detail</a>
        </div>
    <?php endforeach; ?>

    <div class="nav">
        <a class="btnTentang" href="<?= base_url('artikel/tentang'); ?>">Tentang</a>
        <a class="btnTambah" href="<?= base_url('artikel/tambah'); ?>">Tambah Artikel</a>
    </div>
</div>

</body>
</html>