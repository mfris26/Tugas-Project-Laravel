<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::create([
            'name' => 'MUHAMMAD FARIS A',
            'title' => 'WELCOME',
            'description' => 'Yuk kenali saya lebih dekat melalui website pribadi ini.',
            'image' => 'image/fotofaris.jpeg',
            'tag' => 'Inovasi Profil 2025',
            'services' => [
                [
                    'icon' => 'fa-rocket',
                    'title' => 'Performa Cepat',
                    'description' => 'Optimasi kecepatan tingkat tinggi untuk pengalaman pengguna terbaik.',
                    'color' => 'amber'
                ],
                [
                    'icon' => 'fa-layer-group',
                    'title' => 'Desain Modern',
                    'description' => 'Visual yang bersih dan mengikuti tren desain industri terkini.',
                    'color' => 'orange'
                ],
                [
                    'icon' => 'fa-mobile-screen',
                    'title' => 'Fully Responsive',
                    'description' => 'Tampilan sempurna di perangkat apa pun, dari HP hingga Desktop.',
                    'color' => 'amber'
                ]
            ],
            'portfolios' => [
                [
                    'image' => 'image/gontor4.JPEG',
                    'category' => 'Pondok Pesantren',
                    'title' => 'Pondok Modern Darussalam Gontor',
                    'description' => 'Terletak di Ponorogo, Jawa Timur.',
                    'tags' => ['Tailwind', 'React'],
                    'color' => 'amber'
                ],
                [
                    'image' => 'image/fotokudang2.jpeg',
                    'category' => 'Pondok Pesantren',
                    'title' => 'Pondok Pesantren Al-Qur\'an Qiroatussab\'ah Kudang',
                    'description' => 'Terletak di Garut, Jawa Barat.',
                    'tags' => ['Flutter', 'Firebase'],
                    'color' => 'orange'
                ],
                [
                    'image' => 'image/unidafoto.jpeg',
                    'category' => 'Universitas',
                    'title' => 'Universitas Djuanda',
                    'description' => 'Terletak di Bogor, Jawa Barat.',
                    'tags' => ['Figma', 'Prototyping'],
                    'color' => 'amber'
                ]
            ],
            'contact' => [
                'email' => 'farisalif26.com',
                'whatsapp' => '+62 812 3456 7890',
                'location' => 'Bogor, Indonesia'
            ]
        ]);
    }
}