<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Rendang', 'slug' => 'rendang', 'description' => 'Rendang autentik Minangkabau', 'order' => 1],
            ['name' => 'Ayam Pop', 'slug' => 'ayam-pop', 'description' => 'Ayam pop khas Padang', 'order' => 2],
            ['name' => 'Sate Padang', 'slug' => 'sate-padang', 'description' => 'Sate khas Padang', 'order' => 3],
            ['name' => 'Gulai', 'slug' => 'gulai', 'description' => 'Gulai segar dan kaya rempah', 'order' => 4],
            ['name' => 'Dendeng', 'slug' => 'dendeng', 'description' => 'Dendeng balado dan variasi', 'order' => 5],
            ['name' => 'Seafood', 'slug' => 'seafood', 'description' => 'Hidangan laut segar', 'order' => 6],
            ['name' => 'Sayuran', 'slug' => 'sayuran', 'description' => 'Sayur segar khas Minang', 'order' => 7],
            ['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Minuman segar tradisional', 'order' => 8],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $menus = [
            ['category_id' => 1, 'name' => 'Rendang Daging', 'slug' => 'rendang-daging', 'description' => 'Daging sapi dimasak perlahan dengan santan kental dan 15+ rempah pilihan selama 6 jam hingga empuk.', 'price' => 55000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => false, 'order' => 1],
            ['category_id' => 1, 'name' => 'Rendang Ayam', 'slug' => 'rendang-ayam', 'description' => 'Ayam kampung dimasak dengan bumbu rendang khas Minang.', 'price' => 45000, 'is_best_seller' => false, 'is_new' => true, 'is_spicy' => false, 'order' => 2],
            ['category_id' => 1, 'name' => 'Rendang Jeroan', 'slug' => 'rendang-jeroan', 'description' => 'Jeroan sapi dimasak rendang, tekstur kenyal dan bumbu meresap.', 'price' => 40000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 3],
            ['category_id' => 2, 'name' => 'Ayam Pop', 'slug' => 'ayam-pop', 'description' => 'Ayam kampung rebus bumbu khas Minang, digoreng sebentar. Renyah di luar, lembut di dalam.', 'price' => 40000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => false, 'order' => 1],
            ['category_id' => 2, 'name' => 'Ayam Bakar', 'slug' => 'ayam-bakar', 'description' => 'Ayam bakar dengan bumbu kecap khas Padang.', 'price' => 42000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 2],
            ['category_id' => 2, 'name' => 'Ayam Gulai', 'slug' => 'ayam-gulai', 'description' => 'Ayam dimasak dalam kuah gulai kuning kaya rempah.', 'price' => 42000, 'is_best_seller' => false, 'is_new' => true, 'is_spicy' => false, 'order' => 3],
            ['category_id' => 3, 'name' => 'Sate Padang', 'slug' => 'sate-padang', 'description' => 'Sate daging sapi panggang dengan potongan besar, disiram kuah kental khas Padang yang gurih dan berempah. Pedas dan menggugah selera.', 'price' => 35000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => true, 'order' => 1],
            ['category_id' => 4, 'name' => 'Gulai Tunjang', 'slug' => 'gulai-tunjang', 'description' => 'Kikil sapi dalam kuah gulai kuning kental. Tekstur kenyal yang nikmat.', 'price' => 42000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => false, 'order' => 1],
            ['category_id' => 4, 'name' => 'Gulai Nangka', 'slug' => 'gulai-nangka', 'description' => 'Nangka muda dimasak gulai, cocok untuk pendamping nasi hangat.', 'price' => 25000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 2],
            ['category_id' => 4, 'name' => 'Gulai Daun Singkong', 'slug' => 'gulai-daun-singkong', 'description' => 'Daun singkong dimasak dengan santan dan bumbu gulai.', 'price' => 20000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 3],
            ['category_id' => 5, 'name' => 'Dendeng Balado', 'slug' => 'dendeng-balado', 'description' => 'Irisan daging sapi tipis digoreng kering, ditumis sambal balado.', 'price' => 45000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => true, 'order' => 1],
            ['category_id' => 5, 'name' => 'Dendeng Batokok', 'slug' => 'dendeng-batokok', 'description' => 'Dendeng dipukul pipih, digoreng dan disajikan dengan sambal ijo.', 'price' => 48000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => true, 'order' => 2],
            ['category_id' => 6, 'name' => 'Gulai Kepala Ikan', 'slug' => 'gulai-kepala-ikan', 'description' => 'Kepala kakap segar dimasak gulai kuning kaya rempah.', 'price' => 65000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => false, 'order' => 1],
            ['category_id' => 6, 'name' => 'Ikan Bakar', 'slug' => 'ikan-bakar', 'description' => 'Ikan kakap bakar dengan sambal dan lalapan.', 'price' => 55000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 2],
            ['category_id' => 6, 'name' => 'Udang Balado', 'slug' => 'udang-balado', 'description' => 'Udang segar ditumis sambal balado merah.', 'price' => 50000, 'is_best_seller' => false, 'is_new' => true, 'is_spicy' => true, 'order' => 3],
            ['category_id' => 7, 'name' => 'Sambal Ijo', 'slug' => 'sambal-ijo', 'description' => 'Sambal khas Minang dari cabai hijau besar, bawang merah, dan tomat hijau.', 'price' => 15000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => true, 'order' => 1],
            ['category_id' => 7, 'name' => 'Sambal Balado', 'slug' => 'sambal-balado', 'description' => 'Sambal balado merah khas Padang, pedas dan aromatik.', 'price' => 15000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => true, 'order' => 2],
            ['category_id' => 7, 'name' => 'Sayur Pakis', 'slug' => 'sayur-pakis', 'description' => 'Pakis segar dimasak dengan santan gurih.', 'price' => 20000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 3],
            ['category_id' => 8, 'name' => 'Teh Talua', 'slug' => 'teh-talua', 'description' => 'Minuman khas Padang, teh hangat dikocok dengan kuning telur.', 'price' => 12000, 'is_best_seller' => true, 'is_new' => false, 'is_spicy' => false, 'order' => 1],
            ['category_id' => 8, 'name' => 'Es Kelapa Muda', 'slug' => 'es-kelapa-muda', 'description' => 'Kelapa muda segar dengan es batu.', 'price' => 15000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 2],
            ['category_id' => 8, 'name' => 'Es Teh Manis', 'slug' => 'es-teh-manis', 'description' => 'Teh manis dingin segar.', 'price' => 8000, 'is_best_seller' => false, 'is_new' => false, 'is_spicy' => false, 'order' => 3],
            ['category_id' => 8, 'name' => 'Kopi Sanger', 'slug' => 'kopi-sanger', 'description' => 'Kopi susu khas Padang.', 'price' => 15000, 'is_best_seller' => false, 'is_new' => true, 'is_spicy' => false, 'order' => 4],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
