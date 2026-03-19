<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Photo;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Landscape', 'slug' => 'landscape', 'order' => 1],
            ['name' => 'Portrait', 'slug' => 'portrait', 'order' => 2],
            ['name' => 'Street', 'slug' => 'street', 'order' => 3],
            ['name' => 'Nature', 'slug' => 'nature', 'order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create default settings
        $settings = [
            'site_name' => 'John Doe Photography',
            'tagline' => 'Beautiful Moments',
            'bio' => 'Saya adalah seorang fotografer profesional yang passionate dalam menangkap keindahan dunia melalui lensa kamera. Dengan pengalaman bertahun-tahun, saya mengkhususkan diri dalam fotografi landscape, portrait, dan street photography.',
            'email' => 'hello@johndoe.com',
            'instagram' => 'https://instagram.com/johndoe',
            'github' => 'https://github.com/johndoe',
            'linkedin' => 'https://linkedin.com/in/johndoe',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
