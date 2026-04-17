<!DOCTYPE html>
<html>
<head>
    <title>Detail Artikel</title>
    <style>
        body {
            font-family: Arial;
            background: url('<?= base_url('assets/img/backgroundTugas4.jpg'); ?>') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
        }
        .box {
            max-width: 900px;
            margin: auto;
            background: rgba(255, 255, 255, 0.85);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        h4 {
            color: #3d4e5f;
            text-align: center;
        }
        p {
            line-height: 1.6;
            text-align: justify;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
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
    <h1><?= $artikel['judul']; ?></h1>
    <h4>Oleh : <?= $artikel['penulis']; ?></h4>
    <p><?= nl2br($artikel['isi']); ?></p>
    <p>
    Sumber : 
    <a href="<?= $artikel['sumber']; ?>" target="_blank">
        <?= $artikel['sumber']; ?>
    </a>
</p>

    <a class="btn" href="<?= base_url('artikel'); ?>">⬅ Kembali</a>
</div>

</body>
</html>