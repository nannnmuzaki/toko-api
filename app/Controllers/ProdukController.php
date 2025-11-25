<?php

namespace App\Controllers;

use App\Models\Produk;

class ProdukController extends RestfulController 
{
    public function list()
    {
        $model = new Produk();
        $produk = $model->findAll();
        return $this->responseHasil(200, true, $produk);
    }

    public function detail($id = null)
    {
        $model = new Produk();
        $produk = $model->find($id);
        return $this->responseHasil(200, true, $produk);
    }

    public function create()
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga'),
        ];

        $model = new Produk();
        $model->save($data);
        $produk = $model->find($model->getInsertID());

        return $this->responseHasil(200, true, $produk);
    }

    public function ubah($id = null)
    {
        $data = [
            'kode_produk' => $this->request->getVar('kode_produk'),
            'nama_produk' => $this->request->getVar('nama_produk'),
            'harga'       => $this->request->getVar('harga'),
        ];

        $model = new Produk();
        $model->update($id, $data);
        $produk = $model->find($id);

        return $this->responseHasil(200, true, $produk);
    }

    public function delete($id = null)
    {
        $model = new Produk();
        $produk = $model->delete($id);
        return $this->responseHasil(200, true, $produk);
    }

}