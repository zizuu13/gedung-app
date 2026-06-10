<?php namespace App\Controllers;
use App\Models\BarangMasukModel;
use App\Models\BarangModel;

class Barangmasuk extends BaseController {
    protected $bmM, $bM;
    public function __construct() { $this->bmM = new BarangMasukModel(); $this->bM = new BarangModel(); }
    
    public function index() {
        if (!session()->get('logged_in')) return redirect()->to('/');
        $data = [
            'title' => 'Barang Masuk', 'active' => 'barangmasuk',
            'barangmasuk' => $this->bmM->select('barang_masuk.*, barang.nama_barang')->join('barang', 'barang.id_barang = barang_masuk.id_barang')->findAll(),
            'barang' => $this->bM->findAll()
        ];
        return view('barangmasuk/index', $data);
    }
    
    public function simpan() {
        $id_barang = $this->request->getPost('id_barang');
        $jumlah = $this->request->getPost('jumlah');
        
        // Simpan Transaksi Masuk
        $this->bmM->save(['kode_masuk' => 'TRX-IN-'.time(), 'id_barang' => $id_barang, 'jumlah' => $jumlah, 'tanggal' => $this->request->getPost('tanggal'), 'supplier' => $this->request->getPost('supplier')]);
        
        // Update Stok Otomatis (Stok Lama + Barang Baru Masuk)
        $barangLama = $this->bM->find($id_barang);
        $this->bM->update($id_barang, ['stok' => $barangLama['stok'] + $jumlah]);
        
        return redirect()->to('/barangmasuk')->with('pesan', 'Transaksi masuk berhasil direkam.');
    }
    
    public function delete($id) {
        $transaksi = $this->bmM->find($id);
        // Kurangi stok kembali sebelum menghapus riwayat
        $barang = $this->bM->find($transaksi['id_barang']);
        $this->bM->update($transaksi['id_barang'], ['stok' => $barang['stok'] - $transaksi['jumlah']]);
        
        $this->bmM->delete($id);
        return redirect()->to('/barangmasuk')->with('pesan', 'Transaksi dihapus & stok disesuaikan.');
    }
}