<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@websitemu.co');
        $password = env('ADMIN_PASSWORD');
        if (! $password) {
            throw new RuntimeException('Isi ADMIN_PASSWORD di file .env sebelum menjalankan db:seed.');
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Admin websitemu.co', 'password' => Hash::make($password)],
        );

        if (Portfolio::exists()) {
            return; // jangan timpa portofolio yang sudah ada
        }

        $items = [
            ['katering', 'Katering Masakan Rumahan', 'Kuliner', 'Standar', 'Website katering dengan tampilan hangat: paket nasi box, info pengantaran, dan tombol pesan.'],
            ['klinik', 'Klinik Keluarga', 'Kesehatan', 'Standar', 'Website klinik dengan jadwal dokter hari ini, info antrian, dan tombol buat janji.'],
            ['properti', 'Perumahan Modern', 'Properti', 'Premium', 'Website perumahan dengan pilihan tipe unit, simulasi cicilan, dan jadwal survei.'],
            ['kebersihan', 'Jasa Kebersihan Rumah', 'Jasa', 'Basic', 'Website jasa kebersihan dengan daftar layanan, status pesanan, dan tombol pesan layanan.'],
            ['personal-brand', 'Speaker & Content Creator', 'Personal Brand', 'Premium', 'Website personal brand dengan statistik media sosial, liputan media, dan tombol ajak kolaborasi.'],
        ];

        File::ensureDirectoryExists(public_path('uploads/portfolio'));

        foreach ($items as $i => [$file, $title, $category, $package, $desc]) {
            $path = "portfolio/porto-{$file}.webp";
            File::copy(database_path("seeders/images/porto-{$file}.webp"), public_path("uploads/{$path}"));

            Portfolio::create([
                'title' => $title,
                'category' => $category,
                'package' => $package,
                'description' => $desc,
                'image_path' => $path,
                'sort_order' => $i + 1,
                'is_published' => true,
            ]);
        }
    }
}
