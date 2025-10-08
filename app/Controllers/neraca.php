<?php

namespace App\Controllers;

use App\Models\NeracaModel;

class Neraca extends BaseController
{
    protected $rekeningData;

    public function __construct()
    {
        $this->rekeningData = new NeracaModel();
    }

    // READ (Tampilkan semua data)
    public function index()
    {
        $cari= $this->request->getVar('cari');
        if($cari){
                $rekening = $this->rekeningData->findData($cari);
        }else{
            $rekening= $this->rekeningData;
        }
        $data = [
            'title' => 'Data Neraca',
            'neraca' => $this->rekeningData->getRek()
        ];
        return view('neraca/index', $data);
    }

    // READ (Detail)
    public function detail($id)
    {
        $data = [
            'title' => 'Detail Neraca',
            'neraca' => $this->rekeningData->getRek($id)
        ];
        return view('neraca/detail', $data);
    }
    
    // CREATE (Form Tambah)
    public function tambah()
    {
        $data = [
                'title' => 'Tambah Data Neraca',
                'validation' => \Config\Services::validation()
            ];
        return view('neraca/tambah', $data);
    }

    // CREATE (Simpan)
    public function simpan()
    {
        $this->rekeningData->save([
            'kode_rek'      => $this->request->getVar('kode_rek'),
            'nama_rek'      => $this->request->getVar('nama_rek'),
            'debit_awal'    => $this->request->getVar('debit_awal'),
            'kredit_awal'   => $this->request->getVar('kredit_awal'),
            'mutasi_debit'  => $this->request->getVar('mutasi_debit'),
            'mutasi_kredit' => $this->request->getVar('mutasi_kredit'),
            'sisa_debit'    => $this->request->getVar('sisa_debit'),
            'sisa_kredit'   => $this->request->getVar('sisa_kredit')
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan');
        return redirect()->to('/neraca');
    }

    // UPDATE (Form Edit)
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Neraca',
            'neraca' => $this->rekeningData->getRek($id),
            'validation' => \Config\Services::validation()
        ];
        return view('neraca/edit', $data);
    }

    // UPDATE (Simpan perubahan)
    public function update($id)
    {
        $this->rekeningData->update($id, [
            'kode_rek'      => $this->request->getVar('kode_rek'),
            'nama_rek'      => $this->request->getVar('nama_rek'),
            'debit_awal'    => $this->request->getVar('debit_awal'),
            'kredit_awal'   => $this->request->getVar('kredit_awal'),
            'mutasi_debit'  => $this->request->getVar('mutasi_debit'),
            'mutasi_kredit' => $this->request->getVar('mutasi_kredit'),
            'sisa_debit'    => $this->request->getVar('sisa_debit'),
            'sisa_kredit'   => $this->request->getVar('sisa_kredit')
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diupdate');
        return redirect()->to('/neraca');
    }

    // DELETE
    public function delete($id)
    {
        $this->rekeningData->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus');
        return redirect()->to('/neraca');
    }
}
