<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tempat Polban</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, sans-serif;
            background: #f0f7ff;
            color: #29415f;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(50, 90, 130, 0.08);
        }

        h1 {
            color: #315b85;
            margin-top: 0;
        }

        .deskripsi {
            color: #71869d;
            margin-bottom: 25px;
        }

        .tambah {
            display: inline-block;
            background: #77aee8;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #dceeff;
            color: #315b85;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e8f0f8;
        }

        tr:hover {
            background: #f6faff;
        }

        .edit {
            color: #2878bd;
            text-decoration: none;
            margin-right: 10px;
        }

        .hapus {
            color: #dc6262;
            text-decoration: none;
        }

        .kosong {
            text-align: center;
            color: #8295a9;
            padding: 25px;
        }

        .notifikasi {
            background: #e2f5e9;
            color: #287447;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #bce5cb;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Daftar Tempat Polban</h1>
        <p class="deskripsi">
            Informasi dan daftar lokasi yang tersedia di lingkungan Polban.
        </p>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="notifikasi">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <a href="<?= base_url('tempat/tambah') ?>" class="tambah">
            + Tambah Tempat
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tempat</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($tempat)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($tempat as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($item['nama_tempat']) ?></td>
                            <td><?= esc($item['lokasi']) ?></td>
                            <td><?= esc($item['deskripsi']) ?></td>
                            <td>
                                <a class="edit"
                                    href="<?= base_url('tempat/edit/' . $item['id_tempat']) ?>">
                                    Edit
                                </a>

                                <a class="hapus"
                                    href="<?= base_url('tempat/hapus/' . $item['id_tempat']) ?>"
                                    onclick="return confirm('apakah anda yakin ingin menghapus tempat ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="kosong">
                            Belum ada data tempat.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</body>

</html>