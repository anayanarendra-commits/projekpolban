<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class Siswa extends BaseController
{
    public function index()
    {
        echo "<h1>Saya siswa dari directory admin</h1>";
    }

    public function siswa_detail($kelas, $sekolah)
    {
        echo "<h1>Saya siswa kelas $kelas dari sekolah $sekolah</h1>";
        $this->validasi();
    }

    protected function validasi()
    {
        echo "Saya adalah fungsi protected untuk validasi";
    }
}
