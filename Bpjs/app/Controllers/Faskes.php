<?php

namespace App\Controllers;

use App\Models\FaskesModel;

class Faskes extends BaseController
{
    public function index()
    {
        $keyword     = trim((string) $this->request->getGet('keyword'));
        $faskesModel = new FaskesModel();

        if ($keyword !== '') {
            $faskesModel->groupStart()
                ->like('nama_faskes', $keyword)
                ->orLike('alamat', $keyword)
                ->orLike('kode_faskes', $keyword)
                ->groupEnd();
        }

        return view('faskes/index', [
            'title'   => 'Pencarian Fasilitas Kesehatan - BPJS Kesehatan',
            'faskes'  => $faskesModel->orderBy('id', 'DESC')->findAll(),
            'keyword' => $keyword,
        ]);
    }

    public function search()
    {
        $keyword = trim((string) $this->request->getGet('keyword'));
        $type    = trim((string) $this->request->getGet('type'));

        $faskesModel = new FaskesModel();

        if ($keyword !== '') {
            $faskesModel->groupStart()
                ->like('nama_faskes', $keyword)
                ->orLike('alamat', $keyword)
                ->orLike('kode_faskes', $keyword)
                ->groupEnd();
        }

        if ($type !== '' && $type !== 'Semua') {
            $faskesModel->where('jenis_faskes', $type);
        }

        return $this->response->setJSON($faskesModel->orderBy('id', 'DESC')->findAll());
    }
}