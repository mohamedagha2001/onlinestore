<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Season;
use App\Models\AgeGroup;
use App\Models\Color;
use App\Models\Gender;
use App\Models\Size;

class DatabaseSeeder extends Seeder
{
    public function run()
    {

        $this->call(
            [
                AdminSeeder::class,
                SiteSettingsSeeder::class,

            ]
        );

        // إنشاء الفئات
        $categories = ['قمصان', 'بناطيل', 'أحذية'];
        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category]);
        }

        // إنشاء الفصول
        $seasons = ['صيف', 'شتاء', 'ربيع', 'خريف'];
        foreach ($seasons as $season) {
            Season::updateOrCreate(['name' => $season]);
        }
        // إنشاء النوع
        $genders = ['Men', 'women', 'unisex'];
        foreach ($genders as $gender) {
            Gender::updateOrCreate(['name' => $gender]);
        }

        // إنشاء الفئات العمرية
        $ageGroups = ['رجال', 'نساء', 'أطفال'];
        foreach ($ageGroups as $ageGroup) {
            AgeGroup::updateOrCreate(['name' => $ageGroup]);
        }
    }
}
