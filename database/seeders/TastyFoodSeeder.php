<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\berita;
use App\Models\Galeri;
use App\Models\Halaman;
use Illuminate\Support\Facades\Hash;

class TastyFoodSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bikin Akun Admin
        User::create([
            'name' => 'Admin Ryo',
            'email' => 'admin@tastyfood.com',
            'password' => Hash::make('rahasia123'),
        ]);

        // 2. Seeder Berita
        berita::create([
            'judul' => 'Apa Saja Makanan Khas Nusantara?',
            'isi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex.',
            'gambar' => 'berita1.jpg',
            'slug' => 'apa-saja-makanan-khas-nusantara',
            'status' => 'rilis',
        ]);

        berita::create([
            'judul' => 'Tips Memasak Sehat untuk Pemula',
            'isi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.',
            'gambar' => 'berita2.jpg',
            'slug' => 'tips-memasak-sehat-untuk-pemula',
            'status' => 'rilis',
        ]);

        // 3. Seeder Galeri (Makanan)
        Galeri::create([
            'judul' => 'Salad Buah Segar',
            'gambar' => 'makanan1.jpg',
        ]);

        Galeri::create([
            'judul' => 'Nasi Goreng Spesial',
            'gambar' => 'makanan2.jpg',
        ]);

        Galeri::create([
            'judul' => 'Sup Salmon Brokoli',
            'gambar' => 'makanan3.jpg',
        ]);

        // 4. Seeder Halaman
        Halaman::create([
            'tentang' => 'Tentang Kami',
            'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus.',
            'visi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus.',
            'misi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque magna aliquet cursus tempus.',
            'email' => 'tastyfood@gmail.com',
            'phone' => '+62 812 3456 7890',
            'lokasi' => 'Kota Bandung, Jawa Barat',
        ]);
    }
}