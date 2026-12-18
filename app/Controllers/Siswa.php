<?php

namespace App\Controllers;

use App\Controllers\admin\Siswa as Adminsiswa;

class Siswa extends BaseController
{
    public function index(): string
    {
        $Adminsiswa = new Adminsiswa();
        $Adminsiswa->index();
        return view('siswa/index');
    }
    public function siswa_detail($kelas, $sekolah)
    {
        echo "<h1>Saya siswa kelas $kelas dari sekolah $sekolah</h1>";
        #return view("siswa");
        $this->validasi();
    }
    protected function validasi()
    {
        echo "Saya adalah fungsi protected untuk validasi";
    }
}
