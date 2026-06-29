<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LapanganModel;

class Courts extends BaseController
{
    protected LapanganModel $model;

    public function __construct()
    {
        $this->model = new LapanganModel();
    }

    public function index()
    {
        return view('admin/courts/index', [
            'title'   => 'Manage Courts — Admin',
            'courts'  => $this->model->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/courts/form', [
            'title'  => 'Add Court — Admin',
            'court'  => null,
            'action' => base_url('admin/courts/store'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_lapangan' => 'required|max_length[100]',
            'jenis'         => 'required|in_list[indoor,outdoor]',
            'harga_siang'   => 'required|numeric',
            'harga_malam'   => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fotoName = null;
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $fotoName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/courts', $fotoName);
        }

        $this->model->insert([
            'nama_lapangan' => $this->request->getPost('nama_lapangan'),
            'jenis'         => $this->request->getPost('jenis'),
            'harga_siang'   => $this->request->getPost('harga_siang'),
            'harga_malam'   => $this->request->getPost('harga_malam'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'fasilitas'     => $this->request->getPost('fasilitas'),
            'foto'          => $fotoName,
            'status'        => 'aktif',
        ]);

        return redirect()->to('/admin/courts')->with('success', 'Court added successfully.');
    }

    public function edit(int $id)
    {
        $court = $this->model->find($id);
        if (! $court) return redirect()->to('/admin/courts')->with('error', 'Court not found.');

        return view('admin/courts/form', [
            'title'  => 'Edit Court — Admin',
            'court'  => $court,
            'action' => base_url('admin/courts/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $court = $this->model->find($id);
        if (! $court) return redirect()->to('/admin/courts')->with('error', 'Court not found.');

        $rules = [
            'nama_lapangan' => 'required|max_length[100]',
            'jenis'         => 'required|in_list[indoor,outdoor]',
            'harga_siang'   => 'required|numeric',
            'harga_malam'   => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lapangan' => $this->request->getPost('nama_lapangan'),
            'jenis'         => $this->request->getPost('jenis'),
            'harga_siang'   => $this->request->getPost('harga_siang'),
            'harga_malam'   => $this->request->getPost('harga_malam'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'fasilitas'     => $this->request->getPost('fasilitas'),
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && ! $foto->hasMoved()) {
            $fotoName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/courts', $fotoName);
            $data['foto'] = $fotoName;
        }

        $this->model->update($id, $data);
        return redirect()->to('/admin/courts')->with('success', 'Court updated successfully.');
    }

    public function toggleStatus(int $id)
    {
        $this->model->toggleStatus($id);
        return redirect()->to('/admin/courts')->with('success', 'Court status updated.');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);
        return redirect()->to('/admin/courts')->with('success', 'Court deleted successfully.');
    }
}
