<?php

/** @var string $title */
?>

<?php echo $this->extend("layout/layout_utama") ?>
<?php echo $this->section("konten_utama") ?>

<h1><?php echo $title ?></h1>
<form action="" method="POST">
    <table>
        <tr>
            <td>Judul</td>
            <td><input type="text" style="width:400px" name="halaman_judul" /></td>
        </tr>
        <tr>
            <td>Isi</td>
            <td><textarea style="width:400px" name="halaman_isi"></textarea></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="simpan" value="Simpan Data" />
            </td>
        </tr>
    </table>
</form>
<?php echo $this->endSection() ?>