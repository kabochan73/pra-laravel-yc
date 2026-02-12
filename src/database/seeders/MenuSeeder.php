<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['name' => 'ボディケア 60分', 'description' => '全身の筋肉をほぐし、疲れを癒すスタンダードコース。肩こりや腰痛にお悩みの方におすすめです。', 'price' => 6000, 'duration' => 60, 'sort_order' => 1],
            ['name' => 'ボディケア 90分', 'description' => '60分コースをさらに充実させたロングコース。全身をじっくりとケアし、深いリラクゼーションを体感いただけます。', 'price' => 8500, 'duration' => 90, 'sort_order' => 2],
            ['name' => 'フットケア 40分', 'description' => '足裏からふくらはぎまでを集中的にケア。立ち仕事やむくみが気になる方に最適です。', 'price' => 4000, 'duration' => 40, 'sort_order' => 3],
            ['name' => 'ヘッドスパ 30分', 'description' => '頭皮と首周りを丁寧にほぐすコース。目の疲れや頭痛の緩和にも効果的です。', 'price' => 3500, 'duration' => 30, 'sort_order' => 4],
            ['name' => '全身アロマトリートメント 90分', 'description' => 'アロマオイルを使った全身トリートメント。心地よい香りとともに、心身ともにリフレッシュしていただけます。', 'price' => 12000, 'duration' => 90, 'sort_order' => 5],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
