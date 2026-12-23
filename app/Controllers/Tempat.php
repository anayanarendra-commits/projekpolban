<?php

namespace App\Controllers;

use App\Models\ModelTempat;

class Tempat extends BaseController
{
    public function index()
    {
        $model = new ModelTempat();

        $data = [
            'judul' => 'Daftar Tempat Polban',
            'tempat' => $model->findAll()
        ];

        return view('tempat/index', $data);
    }


    public function tambah()
    {
        if ($this->request->getMethod() === 'POST') {

            $model = new ModelTempat();

            $data = [
                'nama_tempat' => $this->request->getPost('nama_tempat'),
                'lokasi'      => $this->request->getPost('lokasi'),
                'deskripsi'   => $this->request->getPost('deskripsi')
            ];

            $model->insert($data);

            return redirect()->to('/tempat')
                ->with('success', 'Data tempat berhasil ditambahkan!');
        }

        return view('tempat/tambah');
    }

    public function edit($id)
    {
        $model = new ModelTempat();

        if ($this->request->getMethod() === 'POST') {

            $data = [
                'nama_tempat' => $this->request->getPost('nama_tempat'),
                'lokasi'      => $this->request->getPost('lokasi'),
                'deskripsi'   => $this->request->getPost('deskripsi')
            ];

            $model->update($id, $data);

            return redirect()->to('/tempat')
                ->with('success', 'Data tempat berhasil diperbarui!');
        }

        $data = [
            'tempat' => $model->find($id)
        ];

        return view('tempat/edit', $data);
    }

    public function hapus($id)
    {
        $model = new ModelTempat();

        $model->delete($id);

        return redirect()->to('/tempat');
    }
}