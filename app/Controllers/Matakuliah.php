<?php

namespace App\Controllers;

use App\Models\MatakuliahModel;

class Matakuliah extends BaseController
{
    protected $matkulModel;

    public function __construct()
    {
        $this->matkulModel = new MatakuliahModel();
        helper(['form', 'url']);
    }
    public function index()
    {
        $perPage = 10;
        $matakuliah = $this->matkulModel->getMatakuliahPaginated($perPage);
        $pager = $this->matkulModel->pager;

        $data = [
            'title' => 'Daftar Mata Kuliah',
            'content' => view('matakuliah/index', [
                'matakuliah' => $matakuliah,
                'pager'      => $pager,
                'startNo'    => ($pager->getCurrentPage('matakuliah') - 1) * $perPage + 1,
            ])
        ];

        echo view('layout/template', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Mata Kuliah',
            'content' => view('matakuliah/create', ['validation' => \Config\Services::validation() ?? null])
        ];
        echo view('layout/template', $data);
    }

    public function store()
    {
        $rules = [
            'kode_mk' => [
                'rules' => 'required|is_unique[matakuliah.kode_mk]',
                'errors' => [
                    'required' => 'Kode MK harus diisi',
                    'is_unique' => 'Kode MK sudah terdaftar'
                ]
            ],
            'nama_mk' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama MK harus diisi']
            ],
            'sks' => [
                'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[6]',
                'errors' => [
                    'required' => 'SKS harus diisi',
                    'numeric' => 'SKS harus berupa angka',
                    'greater_than' => 'SKS min 1',
                    'less_than_equal_to' => 'SKS maksimal 6'
                ]
            ],
            'semester' => [
                'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[8]',
                'errors' => [
                    'required' => 'Semester harus diisi',
                    'numeric' => 'Semester harus berupa angka',
                    'greater_than' => 'Semester min 1',
                    'less_than_equal_to' => 'Semester maksimal 8'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Gagal menambahkan data. Periksa kembali input Anda');
            return redirect()->to('matakuliah/add')->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->matkulModel->save([
            'kode_mk' => $this->request->getVar('kode_mk'),
            'nama_mk' => $this->request->getVar('nama_mk'),
            'sks' => $this->request->getVar('sks'),
            'semester' => $this->request->getVar('semester'),
        ]);

        session()->setFlashdata('success', 'Data mata kuliah berhasil ditambahkan');
        return redirect()->to('/matakuliah');
    }

    public function edit($id)
    {
        $matakuliah = $this->matkulModel->getMatakuliah($id);

        $data = [
            'title' => 'Edit Mata Kuliah',
            'content' => view('matakuliah/edit', [
                'matakuliah' => $matakuliah,
                'validation' => \Config\Services::validation() ?? null
            ])
        ];

        if (empty($matakuliah)) {
            session()->setFlashdata('error', 'Data tidak ditemukan');
            return redirect()->to('/matakuliah');
        }

        echo view('layout/template', $data);
    }

    public function update($id)
    {
        $rules = [
            'kode_mk' => [
                'rules' => "required|is_unique[matakuliah.kode_mk,id,{$id}]",
                'errors' => [
                    'required' => 'Kode MK harus diisi',
                    'is_unique' => 'Kode MK sudah terdaftar'
                ]
            ],
            'nama_mk' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama MK harus diisi']
            ],
            'sks' => [
                'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[6]',
                'errors' => [
                    'required' => 'SKS harus diisi',
                    'numeric' => 'SKS harus berupa angka',
                    'greater_than' => 'SKS min 1',
                    'less_than_equal_to' => 'SKS maksimal 6'
                ]
            ],
            'semester' => [
                'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[8]',
                'errors' => [
                    'required' => 'Semester harus diisi',
                    'numeric' => 'Semester harus berupa angka',
                    'greater_than' => 'Semester min 1',
                    'less_than_equal_to' => 'Semester maksimal 8'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Gagal mengubah data. Periksa kembali input Anda');
            return redirect()->to("matakuliah/edit/{$id}")->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->matkulModel->update($id, [
            'kode_mk' => $this->request->getVar('kode_mk'),
            'nama_mk' => $this->request->getVar('nama_mk'),
            'sks' => $this->request->getVar('sks'),
            'semester' => $this->request->getVar('semester'),
        ]);

        session()->setFlashdata('success', 'Data mata kuliah berhasil diupdate');
        return redirect()->to('/matakuliah');
    }

    public function delete($id)
    {
        $matkul = $this->matkulModel->find($id);

        if ($matkul) {
            $this->matkulModel->delete($id);
            session()->setFlashdata('success', 'Data mata kuliah berhasil dihapus');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan');
        }

        return redirect()->to('/matakuliah');
    }
}
