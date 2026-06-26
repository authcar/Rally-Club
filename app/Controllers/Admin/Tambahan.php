<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TambahanModel;

class Tambahan extends BaseController
{
    protected TambahanModel $model;

    public function __construct()
    {
        $this->model = new TambahanModel();
    }

    public function index()
    {
        return view('admin/tambahan/index', [
            'title'    => 'Kelola Tambahan — Admin',
            'tambahan' => $this->model->orderBy('id_tambahan', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_item'  => 'required|max_length[100]',
            'harga_sewa' => 'required|numeric|greater_than_equal_to[0]',
            'stok'       => 'required|is_natural',
            'satuan'     => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'nama_item'  => $this->request->getPost('nama_item'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'stok'       => $this->request->getPost('stok'),
            'satuan'     => $this->request->getPost('satuan') ?: 'unit',
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/tambahan')->with('success', 'Item tambahan berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $item = $this->model->find($id);
        if (! $item) {
            return redirect()->to('/admin/tambahan')->with('error', 'Item tidak ditemukan.');
        }

        $rules = [
            'nama_item'  => 'required|max_length[100]',
            'harga_sewa' => 'required|numeric|greater_than_equal_to[0]',
            'stok'       => 'required|is_natural',
            'satuan'     => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'nama_item'  => $this->request->getPost('nama_item'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'stok'       => $this->request->getPost('stok'),
            'satuan'     => $this->request->getPost('satuan') ?: 'unit',
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/tambahan')->with('success', 'Item tambahan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/tambahan')->with('error', 'Item tidak ditemukan.');
        }

        $this->model->delete($id);
        return redirect()->to('/admin/tambahan')->with('success', 'Item tambahan berhasil dihapus.');
    }
}
