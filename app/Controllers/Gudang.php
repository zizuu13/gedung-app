<?php namespace App\Controllers;
use App\Models\GudangModel;
class Gudang extends BaseController {
    protected $gModel;
    public function __construct() { $this->gModel = new GudangModel(); }
    public function index() {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data = ['title' => 'Master Gudang', 'active' => 'gudang', 'gudang' => $this->gModel->findAll()];
        return view('gudang/index', $data);
    }
    public function simpan() {
        $this->gModel->save(['kode_gudang' => $this->request->getPost('kode_gudang'), 'nama_gudang' => $this->request->getPost('nama_gudang'), 'kapasitas' => $this->request->getPost('kapasitas'), 'lokasi' => $this->request->getPost('lokasi')]);
        return redirect()->to('/gudang')->with('pesan', 'Gudang ditambahkan.');
    }
    public function update($id) {
        $this->gModel->update($id, ['nama_gudang' => $this->request->getPost('nama_gudang'), 'kapasitas' => $this->request->getPost('kapasitas'), 'lokasi' => $this->request->getPost('lokasi')]);
        return redirect()->to('/gudang')->with('pesan', 'Gudang diupdate.');
    }
    public function delete($id) {
        $this->gModel->delete($id);
        return redirect()->to('/gudang')->with('pesan', 'Gudang dihapus.');
    }
}