<?php namespace App\Controllers;
use App\Models\BarangKeluarModel;
use App\Models\BarangModel;

class Barangkeluar extends BaseController {
    protected $bkM, $bM;
    public function __construct() { $this->bkM = new BarangKeluarModel(); $this->bM = new BarangModel(); }
    
    public function index() {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data = [
            'title' => 'Barang Keluar', 'active' => 'barangkeluar',
            'barangkeluar' => $this->bkM->select('barang_keluar.*, barang.nama_barang')->join('barang', 'barang.id_barang = barang_keluar.id_barang')->findAll(),
            'barang' => $this->bM->findAll()
        ];
        return view('barangkeluar/index', $data);
    }
    
    public function simpan() {
        $id_barang = $this->request->getPost('id_barang');
        $jumlah = $this->request->getPost('jumlah');
        
        $barang = $this->bM->find($id_barang);
        
        // Validasi: Stok tidak boleh minus
        if ($barang['stok'] < $jumlah) {
            return redirect()->to('/barangkeluar')->with('gagal', 'Transaksi gagal! Stok gudang tidak mencukupi.');
        }
        
        $this->bkM->save(['kode_keluar' => 'TRX-OUT-'.time(), 'id_barang' => $id_barang, 'jumlah' => $jumlah, 'tanggal' => $this->request->getPost('tanggal'), 'tujuan' => $this->request->getPost('tujuan')]);
        
        // Update Stok Otomatis (Kurangi Stok)
        $this->bM->update($id_barang, ['stok' => $barang['stok'] - $jumlah]);
        
        return redirect()->to('/barangkeluar')->with('pesan', 'Transaksi keluar berhasil dicatat.');
    }
    
    public function delete($id) {
        $transaksi = $this->bkM->find($id);
        $barang = $this->bM->find($transaksi['id_barang']);
        // Kembalikan stok
        $this->bM->update($transaksi['id_barang'], ['stok' => $barang['stok'] + $transaksi['jumlah']]);
        
        $this->bkM->delete($id);
        return redirect()->to('/barangkeluar')->with('pesan', 'Transaksi dibatalkan & stok dikembalikan.');
    }
}