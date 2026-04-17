<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>
    <style>
        body {
            font-family: Arial;
            background: url('<?= base_url('assets/img/backgroundTugas4.jpg'); ?>') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
        }
        .box {
            max-width: 600px;
            margin: auto;
            background: rgba(255, 255, 255, 0.85);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4); 
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            padding-right: 0px;
            border-radius: 5px;
        }
        .btn {
            background: #2ecc71;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #26b863;
        }
        .btn2 {
            margin-top: 15px;
            display: inline-block;
            padding: 8px 12px;
            background: #e74c3c;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn2:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Tambah Artikel</h1>

    <form>
        Judul:
        <input type="text">

        Penulis:
        <input type="text">

        Isi:
        <textarea rows="5"></textarea>

        Sumber:
        <input type="text">

        <button class="btn">Simpan</button>
    </form>

    <br>
    <a class="btn2" href="<?= base_url('artikel'); ?>">Kembali</a>
</div>

</body>
</html>