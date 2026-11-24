<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Work;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            UserSeeder::class,
        ]);

        // Sample works to match mockup
        $raffa = User::where('username', 'raffa')->first();
        $categories = Category::all()->keyBy('slug');

        if ($raffa && $categories->count() > 0) {
            $sampleWorks = [
                [
                    'judul' => 'Reinterpretasi Budaya Nusantara dalam Modernitas',
                    'deskripsi' => 'Karya poster ini mengeksplorasi perpaduan antara motif ornamen batik klasik tradisional dari Jawa dan Sumatera dengan gaya artistik modern minimalis. Menggunakan palet warna neon yang berani untuk merepresentasikan perkembangan zaman digital, namun tetap menjaga proporsi ornamen asli demi melestarikan nilai adiluhung akar budaya nusantara.',
                    'slug' => 'poster',
                    'tag' => 'Nusantara, Modern, Batik',
                    'likes' => 245,
                    'views' => 1420,
                    'downloads' => 84,
                ],
                [
                    'judul' => 'Identitas Visual Kopi Senja & Filosofinya',
                    'deskripsi' => 'Branding dan desain logo lengkap beserta stationeries kit untuk kedai kopi artisan bertema senja di dataran tinggi.',
                    'slug' => 'logo-design',
                    'tag' => 'Branding, Coffee, Minimalist',
                    'likes' => 189,
                    'views' => 980,
                    'downloads' => 45,
                ],
                [
                    'judul' => 'Metamorfosis Digital: Antara Jiwa dan Mesin',
                    'deskripsi' => 'Ilustrasi konsep surrealis fusi antara fauna alam dengan sirkuit mikro masa depan.',
                    'slug' => 'ilustrasi',
                    'tag' => 'Cyberpunk, Surreal, Butterfly',
                    'likes' => 312,
                    'views' => 2150,
                    'downloads' => 120,
                ],
                [
                    'judul' => 'Sudut Senyap Kota Tua',
                    'deskripsi' => 'Eksplorasi fotografi arsitektur jalanan menangkap pantulan cahaya pagi di lorong kota tua.',
                    'slug' => 'fotografi',
                    'tag' => 'Street, Vintage, Architecture',
                    'likes' => 156,
                    'views' => 890,
                    'downloads' => 38,
                ],
                [
                    'judul' => 'Kemasan Teh Herbal Organik Herbalia',
                    'deskripsi' => 'Desain packaging premium ramah lingkungan dengan teknik ilustrasi botani tangan.',
                    'slug' => 'branding',
                    'tag' => 'Packaging, Organic, Botanical',
                    'likes' => 204,
                    'views' => 1120,
                    'downloads' => 62,
                ],
                [
                    'judul' => 'FunLearn - Aplikasi Edukasi Anak Kreatif',
                    'deskripsi' => 'Desain antarmuka aplikasi interaktif mobile dengan pendekatan gamifikasi ceria untuk anak usia dini.',
                    'slug' => 'ui-ux-design',
                    'tag' => 'MobileApp, EdTech, Gamification',
                    'likes' => 278,
                    'views' => 1650,
                    'downloads' => 95,
                ],
            ];

            foreach ($sampleWorks as $item) {
                $category = $categories->get($item['slug']) ?? $categories->first();
                $work = Work::firstOrCreate(
                    [
                        'judul' => $item['judul'],
                        'user_id' => $raffa->id,
                    ],
                    [
                        'category_id' => $category->id,
                        'deskripsi' => $item['deskripsi'],
                        'thumbnail' => 'sample_' . $item['slug'] . '.jpg',
                        'file_karya' => 'sample_' . $item['slug'] . '.jpg',
                        'status' => 'published',
                        'is_featured' => true,
                        'likes_count' => $item['likes'],
                        'views_count' => $item['views'],
                        'downloads_count' => $item['downloads'],
                    ]
                );

                $tags = explode(',', $item['tag']);
                $tagIds = [];
                foreach ($tags as $t) {
                    $tName = trim($t);
                    $tagObj = Tag::firstOrCreate(['nama_tag' => $tName]);
                    $tagIds[] = $tagObj->id;
                }
                $work->tags()->sync($tagIds);
            }
        }
    }
}
