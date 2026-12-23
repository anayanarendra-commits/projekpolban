<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tempat</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: Arial, sans-serif;
            background: #f0f7ff;
            color: #29415f;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(50, 90, 130, 0.08);
        }

        h1 {
            color: #315b85;
            margin-top: 0;
        }

        p {
            color: #8295a9;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #426487;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbdff2;
            border-radius: 7px;
            margin-bottom: 20px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #77aee8;
        }

        button,
        .kembali {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        button {
            background: #77aee8;
            color: white;
        }

        .kembali {
            background: #e7f1fc;
            color: #426487;
            margin-right: 8px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Tambah Tempat</h1>
        <p>Silakan masukkan informasi tempat baru.</p>

        <form action="<?= base_url('tempat/tambah') ?>" method="post">

            <label>Nama Tempat</label>
            <input type="text" name="nama_tempat" placeholder="Masukkan nama tempat" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi" placeholder="Masukkan lokasi" required>

            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Masukkan deskripsi tempat"></textarea>

            <a href="<?= base_url('tempat') ?>" class="kembali">Kembali</a>
            <button type="submit">Simpan Data</button>

        </form>

    </div>

</body>

</html>