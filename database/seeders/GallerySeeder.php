<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

/**
 * Mengisi galeri dengan 4 foto asli (file ada di public/images/gallery/).
 * Foto masuk ke database, jadi bisa diganti, disembunyikan, atau dihapus
 * lewat dasbor admin: Konten website → Galeri foto → tombol "Ganti".
 *
 * Aman dijalankan ulang: foto yang sudah terdaftar dilewati.
 *
 *   php artisan db:seed --class=GallerySeeder
 */
class GallerySeeder extends Seeder
{
    /** Urutan + ukuran ini membentuk grid 3 kolom × 2 baris yang rapat di website. */
    private const PHOTOS = [
        ['image' => 'pak-leo-mengawasi-kolam.jpg',     'caption' => 'Pak Leo mengawasi murid latihan di kolam', 'size' => 'big'],
        ['image' => 'murid-latihan-renang-cepat.jpg',  'caption' => 'Murid latihan renang cepat',               'size' => 'small'],
        ['image' => 'pak-leo-memantau-murid.jpg',      'caption' => 'Pak Leo memantau murid dari tepi kolam',   'size' => 'tall'],
        ['image' => 'pak-leo-memberi-aba-aba.jpg',     'caption' => 'Pak Leo memberi aba-aba sebelum latihan',  'size' => 'small'],
    ];

    public function run(): void
    {
        // Kotak warna bawaan (belum ada foto) dipakai dulu, supaya tidak ada kotak kosong tersisa.
        $placeholders = GalleryItem::whereNull('image')->orderBy('sort_order')->orderBy('id')->get();

        foreach (self::PHOTOS as $photo) {
            if (GalleryItem::where('image', $photo['image'])->exists()) {
                continue;
            }

            $item = $placeholders->shift() ?? new GalleryItem(['sort_order' => (int) GalleryItem::max('sort_order') + 1]);

            $item->fill([
                'caption'   => $photo['caption'],
                'size'      => $photo['size'],
                'image'     => $photo['image'],
                'is_active' => true,
            ])->save();
        }

        // Kotak warna yang tidak terpakai disembunyikan (bukan dihapus):
        // nanti bisa diisi foto lewat tombol "Ganti" di admin.
        foreach ($placeholders as $left) {
            $left->update(['is_active' => false]);
        }
    }
}
