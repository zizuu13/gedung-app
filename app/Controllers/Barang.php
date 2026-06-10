<?php namespace App\Controllers;
use App\Models\{BarangModel, KategoriModel, SatuanModel, GudangModel};

class Barang extends BaseController {
    protected $bM, $kM, $sM, $gM;
    
    public function __construct() {
        $this->bM = new BarangModel(); 
        $this->kM = new KategoriModel();
        $this->sM = new SatuanModel(); 
        $this->gM = new GudangModel();
    }
    
    public function index() {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data = [
            'title' => 'Master Barang', 'active' => 'barang',
            'barang' => $this->bM->getBarangLengkap(),
            'kategori' => $this->kM->findAll(), 
            'satuan' => $this->sM->findAll(), 
            'gudang' => $this->gM->findAll()
        ];
        return view('barang/index', $data);
    }
    
    public function simpan() {
        // PERBAIKAN DI SINI: Gunakan insert() alih-alih save()
        $this->bM->insert([
            'id_barang' => $this->request->getPost('id_barang'), 
            'nama_barang' => $this->request->getPost('nama_barang'), 
            'id_kategori' => $this->request->getPost('id_kategori'), 
            'id_satuan' => $this->request->getPost('id_satuan'), 
            'id_gudang' => $this->request->getPost('id_gudang'), 
            'stok' => $this->request->getPost('stok')
        ]);
        return redirect()->to('/barang')->with('pesan', 'Barang berhasil disimpan.');
    }
    
    public function update($id) {
        $this->bM->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'), 
            'id_kategori' => $this->request->getPost('id_kategori'), 
            'id_satuan' => $this->request->getPost('id_satuan'), 
            'id_gudang' => $this->request->getPost('id_gudang'), 
            'stok' => $this->request->getPost('stok')
        ]);
        return redirect()->to('/barang')->with('pesan', 'Barang berhasil diupdate.');
    }
    
    public function delete($id) {
        $this->bM->delete($id);
        return redirect()->to('/barang')->with('pesan', 'Barang berhasil dihapus.');
    }
}