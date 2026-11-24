<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Poster' => 'poster',
            'Logo Design' => 'logo-design',
            'Ilustrasi' => 'ilustrasi',
            'Fotografi' => 'fotografi',
            'Branding' => 'branding',
            'UI/UX Design' => 'ui-ux-design',
        ];

        foreach ($categories as $name => $slug) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['nama_category' => $name]
            );
        }
    }
}
