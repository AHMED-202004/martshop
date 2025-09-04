<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void   // انتبه: ليست static
    {
        // (اختياري) أنشئ مستخدم تجريبي مرة واحدة
        DB::table('users')->insertOrIgnore([
            'name'       => 'Test User',
            'email'      => 'test@example.com',
            'password'   => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
  $this->call([
        BrandSeeder::class,              // أولاً
        // ... seeders أخرى للمنتجات إن وجِدت
        KidsAndNewArrivalsSeeder::class, // بعده
        NewProductsFlagSeeder::class,    // لو بدك
        MoreBrandsSeeder::class,

    ]);

        // ضع كل الـ seeders هنا.. داخل run()
        $this->call([
            BrandSeeder::class,
            ProductDemoSeeder::class,
        ]);
    }
}
