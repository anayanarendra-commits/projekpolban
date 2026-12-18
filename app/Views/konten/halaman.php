<?php

/** @var string $judul_halaman */
/** @var string $isi_halaman */
/** @var string[] $gerakan5m */
?>

<?php echo $this->extend("layout/layout_utama") ?>
<?php echo $this->section("konten_utama") ?>

<h1><?php echo $judul_halaman ?></h1>
<?php echo view_cell("\App\Libraries\Lib_halaman::info", ['kategori' => 'Informasi', 'penulis' => 'sugondo joyo']) ?>
<div><?php echo $isi_halaman ?></div>
<div>
    <ul>
        <?php
        foreach ($gerakan5m as $k => $v) {
            echo "<li>$v</li>";
        }
        ?>
    </ul>
</div>
<?php echo $this->include("komponen/sidebar") ?>
<?php echo $this->endSection() ?>