<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\SiteContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@beeagency.vn'],
            [
                'name' => 'Admin',
                'password' => Hash::make('BeeAdmin@2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            PageContentSeeder::class,
            CmsContentSeeder::class,
        ]);

        app(SiteContentService::class)->clearCache();
    }
}
