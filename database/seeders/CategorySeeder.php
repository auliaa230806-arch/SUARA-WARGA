<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(
            ['nama_kategori' => 'Infrastruktur Jalan'],
            ['deskripsi' => 'Kerusakan jalan dan trotoar']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Lampu Penerangan'],
            ['deskripsi' => 'Kerusakan lampu jalan']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Drainase'],
            ['deskripsi' => 'Saluran air tersumbat atau rusak']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Kebersihan'],
            ['deskripsi' => 'Permasalahan kebersihan fasilitas umum']
        );

        Category::updateOrCreate(
            ['nama_kategori' => 'Fasilitas Umum'],
            ['deskripsi' => 'Kerusakan fasilitas umum lainnya']
        );
    }
}
