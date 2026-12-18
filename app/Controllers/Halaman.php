<?php

namespace App\Controllers;

use App\Models\ModelHalaman;
use App\Models\ModelCustom;

class Halaman extends BaseController
{
    public function index()
    {
        $data['title'] = "Tetap waspada";
        $data['judul_halaman'] = "Tetap waspada corona masih ada";
        $data['isi_halaman'] = "Tetap semangat dan patuhi 5m";
        $data['gerakan5m'] = [
            'Memakai masker',
            'Mencuci tangan',
            'Menjaga jarak',
            'Menjauhi kerumunan',
            'Membatasi mobilisasi'
        ];

        #echo view("header", $data);
        echo view("konten/halaman", $data);
        #echo view("footer", $data);
    }
    public function info($parameter)
    {
        return "Ditulis di Kategori: <b>" . $parameter['kategori'] . "</b>, Penulis: <b>" . $parameter['penulis'] . "</b>";
    }

    //CRUD : Create, Read, Update, Delete
    public function halaman_create()
    { // nama sesuai dgn yg di database sm yg di field halaman create
        $halamanModel = new ModelHalaman();
        if ($this->request->getMethod() == 'POST') {   // cek atau proses yg masukin data pake post
            $dataHalaman = [
                'halaman_judul' => $_POST['halaman_judul'],  // nama sesuai dgn yg di database sm yg di field halaman create
                'halaman_isi' => $_POST['halaman_isi']
            ];
            $halamanModel->save($dataHalaman); //insert, update
        }
        $data['title'] = "Memasukan Data Baru";
        echo view("konten/halaman_create", $data);
    }

    //halaman READ
    public function halaman_read()
    {
        $halamanModel = new ModelHalaman();
        $data['title'] = "Menampilkan Data Baru";
        $data['halaman_isi'] = $halamanModel->findAll();
        echo view("konten/halaman_read", $data);
    }

    //halaman update
    public function halaman_update($id)
    {
        $halamanModel = new ModelHalaman();
        $data['title'] = "Melakukan Update Data";

        if ($this->request->getMethod() == 'POST') {
            $dataHalaman = [
                'id_halaman' => $id,
                'halaman_judul' => $_POST['halaman_judul'],
                'halaman_isi' => $_POST['halaman_isi']
            ];

            $halamanModel->save($dataHalaman);

            return redirect()->to('halaman/halaman_read');
        }

        $data['halaman_isi'] = $halamanModel->find($id);
        echo view("konten/halaman_update", $data);
    }

    //halaman delete
    public function halaman_delete($id)
    {
        $halamanModel = new ModelHalaman();
        $halamanModel->delete($id);

        return redirect()->to('halaman/halaman_read');
    }

    public function halaman_cek()
    {
        $halamanCustom = new ModelCustom();
        $data = $halamanCustom->getData();

        print_r($data);
    }
    //validasi

    //validasi
    public function halaman_form_validasi()
    {
        $data = [];
        $data['error'] = [];

        if ($this->request->getMethod() == 'POST') {
            //var_dump($this->request->getVar());
            $nama = $this->request->getVar('nama');
            $email = $this->request->getVar('email');
            $password = $this->request->getVar('password');
            $konfirmasi_password = $this->request->getVar('konfirmasi_password');

            $validation = \Config\Services::validation();

            $aturan = [
                "nama" => [
                    "label" => "Nama",
                    "rules" => "required|min_length[4]",
                    "errors" => [
                        'required' => "{field} harus di isi",
                        'min_length' => "{field} harus berukuran 4 karakter"
                    ]
                ],
                "email" => [
                    "label" => "Email",
                    "rules" => "required|valid_email",
                    "errors" => [
                        'required' => "{field} harus di isi",
                        'valid_email' => "Alamat Email tidak valid"
                    ]
                ],
                "password" => [
                    "label" => "Password",
                    "rules" => "required",
                    "errors" => [
                        'required' => "{field} harus di isi",
                    ]
                ],
                "konfirmasi_password" => [
                    "label" => "Konfirmasi Password",
                    "rules" => "required|matches[password]",
                    "errors" => [
                        'required' => "{field} harus di isi",
                        'matches' => "{field} tidak sesuai dengan password"
                    ]
                ],
                // 'gambar' => [
                //     'label' => 'Gambar',
                //     'rules' => 'uploaded[gambar]|is_image[gambar]|ext_in[gambar,jpg]|mime_in[gambar,image/jpeg]',
                //     'errors' => [
                //         'uploaded' => 'Silahkan masukan {field}',
                //         'is_image' => 'File yang diperbolehkan adalah gambar',
                //     ]
                // ]
            ];

            $validation->setRules($aturan);

            if ($validation->withRequest($this->request)->run()) {
                echo "<h1>TIDAK ADA KENDALA</h1>";
                session()->setFlashdata("sukses", "Behasil melakukan validasi");
                return redirect()->back();
                // $gambar = $this->request->getFile('gambar');
                // echo 'Nama file gambar: ' . $gambar->getName();
                // if ($gambar->isValid() && !$gambar->hasMoved()) {
                //     $gambar->move("./upload/gambar");
                //     echo '<br>Nama file gambar baru: ' . $gambar->getName();
            } else {
                $error = $validation->getErrors();
                //$data['error'] = $error;
                session()->setFlashdata('error', $error);
                return redirect()->back()->withInput();
            }
        }

        echo view("konten/halaman_form_validasi", $data);
    }
}
