<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Achievement;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji', 'type' => 'income', 'icon' => 'wallet', 'color' => '#22C55E'],
            ['name' => 'Usaha', 'type' => 'income', 'icon' => 'briefcase', 'color' => '#3B82F6'],
            ['name' => 'Investasi', 'type' => 'income', 'icon' => 'trending-up', 'color' => '#A78BFA'],
            ['name' => 'Makanan', 'type' => 'expense', 'icon' => 'utensils', 'color' => '#F97316'],
            ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'car', 'color' => '#3B82F6'],
            ['name' => 'Belanja', 'type' => 'expense', 'icon' => 'shopping-bag', 'color' => '#EC4899'],
            ['name' => 'Tagihan', 'type' => 'expense', 'icon' => 'receipt', 'color' => '#EF4444'],
            ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'gamepad-2', 'color' => '#8B5CF6'],
            ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'heart-pulse', 'color' => '#14B8A6'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name'], 'type' => $category['type'], 'user_id' => null],
                [...$category, 'user_id' => null, 'is_default' => true]
            );
        }

        $achievements = [
            ['code'=>'first_saving','name'=>'First Saving','description'=>'Melakukan setoran tabungan pertama','icon'=>'sparkles','xp'=>10,'minimum_streak'=>1],
            ['code'=>'streak_3','name'=>'3 Days Streak','description'=>'Menabung konsisten selama 3 hari','icon'=>'flame','xp'=>30,'minimum_streak'=>3],
            ['code'=>'streak_7','name'=>'7 Days Streak','description'=>'Menabung konsisten selama 7 hari','icon'=>'flame','xp'=>70,'minimum_streak'=>7],
            ['code'=>'streak_30','name'=>'30 Days Streak','description'=>'Menabung konsisten selama 30 hari','icon'=>'trophy','xp'=>300,'minimum_streak'=>30],
        ];
        foreach ($achievements as $achievement) {
            Achievement::firstOrCreate(['code'=>$achievement['code']], $achievement);
        }
    }
}
