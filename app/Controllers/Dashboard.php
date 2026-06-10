<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\BarangMasukModel;
use App\Models\BarangKeluarModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/');

        $bModel = new BarangModel();
        $bmModel = new BarangMasukModel();
        $bkModel = new BarangKeluarModel();

        // Hitung total ringkasan data statistik
        $totalBarang = $bModel->countAllResults();
        
        // Sum total Qty Masuk & Keluar
        $totalMasuk = $bmModel->selectSum('jumlah')->first()['jumlah'] ?? 0;
        $totalKeluar = $bkModel->selectSum('jumlah')->first()['jumlah'] ?? 0;
        
        // Cari barang dengan stok minim (< 5)
        $stokMenipis = $bModel->where('stok <', 5)->countAllResults();

        $data = [
            'title'        => 'Dashboard Overview',
            'active'       => 'dashboard',
            'totalBarang'  => $totalBarang,
            'totalMasuk'   => $totalMasuk,
            'totalKeluar'  => $totalKeluar,
            'stokMenipis'  => $stokMenipis,
            'recentMasuk'  => $bmModel->select('barang_masuk.*, barang.nama_barang')->join('barang', 'barang.id_barang = barang_masuk.id_barang')->orderBy('id_masuk', 'DESC')->findAll(5)
        ];

        return view('dashboard/index', $data);
    }
}