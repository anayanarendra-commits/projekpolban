<?php

/** @var array $error */

$error = session()->getFlashdata('error');

if ($error) {
    echo "<ul>";
    foreach ($error as $value) {
        echo "<li>$value</li>";
    }
    echo "</ul>";
}
$sukses = session()->getFlashdata("sukses");

if ($sukses) {
    echo "<h1>" . $sukses . "</h1>";
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    <div>Nama</div>
    <div><input type="text" name="nama" value="<?php echo old('nama') ?>" /></div>
    <div>Email</div>
    <div><input type="text" name="email" value="<?php echo old('email') ?>" /></div>
    <div>password</div>
    <div><input type="password" name="password" /></div>
    <div>konfirmasi password</div>
    <div><input type="password" name="konfirmasi_password" /></div>
    <!-- <input type="file" name="gambar" /> -->
    <input type="submit" name="submit" value="KIRIM DATA" />
</form>