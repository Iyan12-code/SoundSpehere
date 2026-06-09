<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\StockTransaction;
use App\Models\Instrument;
// Pastikan Anda memanggil model transaksi Anda jika ada (misal: use App\Models\InventoryTransaction;)

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Kode ini akan mengirim variabel $notifications ke file components/header.blade.php
        View::composer('components.header', function ($view) {
            
            // Siapkan wadah (koleksi) kosong untuk menampung daftar notifikasi
            $notifications = collect();

            // ----------------------------------------------------
            // KONDISI 1: Cek Stok Alat Musik yang Menipis (< 5)
            // ----------------------------------------------------
            $stokMenipis = Instrument::where('stock', '<', 5)->get();
            
            foreach ($stokMenipis as $item) {
                // Masukkan ke dalam daftar notifikasi
                $notifications->push((object)[
                    'title' => 'Stok Menipis!',
                    'message' => "Stok {$item->name} hanya tersisa {$item->stock} unit.",
                    'time' => $item->updated_at ? $item->updated_at->diffForHumans() : 'Baru saja',
                    'icon' => 'warning', // Nama ikon dari Google Material Symbols
                    'iconBackground' => 'bg-tertiary-container/30 text-tertiary', // Warna peringatan (kuning/orange)
                    'url' => route('master.instruments.show', $item->id), // Link saat di-klik
                ]);
            }

            // ----------------------------------------------------
            // KONDISI 2: Cek Riwayat Barang Masuk Terbaru
            // ----------------------------------------------------
            // Ganti nama modelnya dengan StockTransaction, dan typenya 'in' (masuk)
            $totalStockIn = StockTransaction::where('transaction_type', 'masuk')->latest()->take(5)->get();

            foreach ($totalStockIn as $stockMasuk) {
                $notifications->push((object) [
                    'title' => 'Barang Masuk Baru!',
                    // Mengambil jumlah barang dan nama instrumennya
                    'message' => "{$stockMasuk->quantity} unit {$stockMasuk->instrument->name} baru telah ditambahkan.",
                    'time' => $stockMasuk->created_at->diffForHumans(),
                    'icon' => 'inventory_2', // Icon material untuk barang masuk
                    'iconBackground' => 'bg-primary-container/30 text-primary',
                    'url' => route('reports'),
                ]);
            }


            // ----------------------------------------------------
            // KONDISI 2: Cek Riwayat Barang Masuk/Keluar Terbaru
            // ----------------------------------------------------
            // Contoh jika Anda punya tabel dan Model untuk Riwayat Transaksi:
            /*
            $transaksiTerbaru = \App\Models\InventoryTransaction::latest()->take(3)->get();
            foreach ($transaksiTerbaru as $tx) {
                $isMasuk = $tx->type == 'in';
                $notifications->push((object)[
                    'title' => $isMasuk ? 'Barang Masuk' : 'Barang Keluar',
                    'message' => "{$tx->quantity} unit {$tx->instrument->name} telah " . ($isMasuk ? 'masuk' : 'keluar'),
                    'time' => $tx->created_at->diffForHumans(),
                    'icon' => $isMasuk ? 'inventory_2' : 'local_shipping',
                    'iconBackground' => $isMasuk ? 'bg-primary-container/30 text-primary' : 'bg-error-container/30 text-error',
                    'url' => '#',
                ]);
            }
            */

            // Kirim kumpulan notifikasi tersebut ke header
            $view->with('notifications', $notifications);
        });
    }
}
