<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama_menu' => 'Croissant Butter',
                'kategori' => 'Pastry',
                'harga' => 22000,
                'deskripsi' => 'Croissant renyah berlapis dengan aroma butter yang harum dan tekstur lembut di bagian dalam. Cocok untuk menemani waktu santai.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'French Fries',
                'kategori' => 'Snack',
                'harga' => 18000,
                'deskripsi' => 'Kentang goreng renyah dengan taburan bumbu gurih, disajikan hangat sebagai camilan favorit untuk menemani kopi.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Chicken Popcorn',
                'kategori' => 'Snack',
                'harga' => 25000,
                'deskripsi' => 'Potongan ayam pilihan berbalut tepung crispy dengan tekstur renyah di luar dan juicy di dalam.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Spicy Chicken Wings',
                'kategori' => 'Main Course',
                'harga' => 32000,
                'deskripsi' => 'Sayap ayam goreng crispy dengan balutan saus pedas gurih yang menggugah selera. Cocok untuk pecinta makanan berbumbu.',
                'level_pedas' => 'Level 3',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Chicken Katsu Rice',
                'kategori' => 'Main Course',
                'harga' => 35000,
                'deskripsi' => 'Nasi hangat dengan chicken katsu renyah, disajikan bersama saus khas dan pelengkap sayuran segar.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Beef Teriyaki Rice',
                'kategori' => 'Main Course',
                'harga' => 38000,
                'deskripsi' => 'Irisan daging sapi dengan saus teriyaki manis gurih, disajikan bersama nasi hangat untuk hidangan yang mengenyangkan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Creamy Mushroom Pasta',
                'kategori' => 'Pasta',
                'harga' => 35000,
                'deskripsi' => 'Pasta dengan saus creamy yang lembut, perpaduan jamur pilihan dan aroma rempah yang menghadirkan rasa gurih di setiap suapan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Spicy Aglio Olio',
                'kategori' => 'Pasta',
                'harga' => 33000,
                'deskripsi' => 'Pasta dengan racikan bawang putih, olive oil, dan cabai yang menghasilkan cita rasa gurih dengan sentuhan pedas.',
                'level_pedas' => 'Level 2',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Singgah Signature Latte',
                'kategori' => 'Coffee',
                'harga' => 28000,
                'deskripsi' => 'Perpaduan espresso pilihan dan susu creamy dengan karakter rasa kopi yang seimbang. Racikan spesial untuk menemani waktu singgah.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Americano',
                'kategori' => 'Coffee',
                'harga' => 22000,
                'deskripsi' => 'Espresso pilihan yang dipadukan dengan air untuk menghasilkan kopi hitam dengan karakter rasa bold dan aroma yang khas.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Caramel Macchiato',
                'kategori' => 'Coffee',
                'harga' => 30000,
                'deskripsi' => 'Espresso dengan susu lembut dan sentuhan saus karamel yang memberikan perpaduan rasa manis, creamy, dan aroma kopi.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Spanish Latte',
                'kategori' => 'Coffee',
                'harga' => 29000,
                'deskripsi' => 'Perpaduan espresso, susu segar, dan susu kental manis yang menghasilkan tekstur creamy dengan cita rasa manis khas.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Cafe Mocha',
                'kategori' => 'Coffee',
                'harga' => 30000,
                'deskripsi' => 'Kombinasi espresso, susu, dan cokelat dengan rasa yang kaya, lembut, serta aroma kopi yang menggoda.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Matcha Latte',
                'kategori' => 'Non Coffee',
                'harga' => 28000,
                'deskripsi' => 'Matcha pilihan dengan susu creamy yang menghasilkan rasa earthy, lembut, dan menyegarkan bagi pecinta teh hijau.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Chocolate Cream',
                'kategori' => 'Non Coffee',
                'harga' => 27000,
                'deskripsi' => 'Minuman cokelat dengan perpaduan susu creamy dan rasa cokelat yang kaya. Pilihan tepat untuk pencinta minuman manis.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Red Velvet Latte',
                'kategori' => 'Non Coffee',
                'harga' => 28000,
                'deskripsi' => 'Minuman red velvet dengan campuran susu lembut yang menghasilkan rasa manis, creamy, dan tampilan yang menarik.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Taro Milk',
                'kategori' => 'Non Coffee',
                'harga' => 25000,
                'deskripsi' => 'Minuman taro dengan perpaduan susu segar yang lembut, menghadirkan cita rasa manis khas dan tekstur creamy.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Lychee Tea',
                'kategori' => 'Tea',
                'harga' => 22000,
                'deskripsi' => 'Teh segar dengan aroma dan rasa manis buah leci, disajikan dingin untuk memberikan sensasi menyegarkan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Lemon Tea',
                'kategori' => 'Tea',
                'harga' => 18000,
                'deskripsi' => 'Teh pilihan dengan perpaduan lemon segar yang menghasilkan rasa asam manis dan menyegarkan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Strawberry Yakult',
                'kategori' => 'Refreshing',
                'harga' => 25000,
                'deskripsi' => 'Perpaduan rasa strawberry dan Yakult dengan sensasi asam manis yang segar, cocok dinikmati kapan saja.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Mango Smoothies',
                'kategori' => 'Refreshing',
                'harga' => 28000,
                'deskripsi' => 'Smoothies mangga dengan tekstur lembut dan rasa buah tropis yang manis serta menyegarkan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Classic Brownies',
                'kategori' => 'Dessert',
                'harga' => 22000,
                'deskripsi' => 'Brownies cokelat dengan tekstur moist dan rasa cokelat yang kaya. Nikmat disantap sebagai teman minum kopi.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Cinnamon Roll',
                'kategori' => 'Pastry',
                'harga' => 25000,
                'deskripsi' => 'Roti gulung lembut dengan aroma kayu manis khas dan lapisan glaze manis yang melengkapi setiap gigitan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Waffle Ice Cream',
                'kategori' => 'Dessert',
                'harga' => 30000,
                'deskripsi' => 'Waffle hangat dengan tekstur renyah di luar dan lembut di dalam, disajikan bersama es krim pilihan.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Almond Croissant',
                'kategori' => 'Pastry',
                'harga' => 28000,
                'deskripsi' => 'Croissant berlapis renyah dengan isian almond cream dan taburan irisan almond panggang yang harum.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Chocolate Croissant',
                'kategori' => 'Pastry',
                'harga' => 26000,
                'deskripsi' => 'Pastry berlapis dengan isian cokelat yang lumer, menghadirkan perpaduan tekstur renyah dan rasa manis.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Pain Au Chocolat',
                'kategori' => 'Pastry',
                'harga' => 27000,
                'deskripsi' => 'Pastry khas Prancis dengan lapisan butter renyah dan isian batang cokelat premium di bagian dalam.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Cream Cheese Danish',
                'kategori' => 'Pastry',
                'harga' => 28000,
                'deskripsi' => 'Danish pastry dengan lapisan renyah dan isian cream cheese lembut yang memberikan perpaduan rasa gurih dan manis.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 2',
            ],
            [
                'nama_menu' => 'Apple Pie',
                'kategori' => 'Pastry',
                'harga' => 25000,
                'deskripsi' => 'Pastry renyah berisi potongan apel dengan sentuhan kayu manis yang menghadirkan aroma hangat dan rasa manis alami.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Blueberry Danish',
                'kategori' => 'Pastry',
                'harga' => 27000,
                'deskripsi' => 'Danish pastry lembut dan renyah dengan topping blueberry serta isian krim yang manis dan sedikit asam.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Cinnamon Puff',
                'kategori' => 'Pastry',
                'harga' => 22000,
                'deskripsi' => 'Pastry puff berlapis dengan taburan gula dan kayu manis yang memberikan aroma khas serta tekstur renyah.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Garlic Cheese Croissant',
                'kategori' => 'Pastry',
                'harga' => 29000,
                'deskripsi' => 'Croissant gurih dengan olesan garlic butter dan keju yang meleleh, cocok sebagai teman minum kopi.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Tidak Manis',
            ],
            [
                'nama_menu' => 'Banana Chocolate Puff',
                'kategori' => 'Pastry',
                'harga' => 24000,
                'deskripsi' => 'Puff pastry renyah dengan kombinasi pisang manis dan cokelat yang lembut di bagian dalam.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
            [
                'nama_menu' => 'Strawberry Cream Danish',
                'kategori' => 'Pastry',
                'harga' => 28000,
                'deskripsi' => 'Danish pastry dengan krim lembut dan topping strawberry yang memberikan perpaduan rasa manis dan segar.',
                'level_pedas' => 'Tidak Pedas',
                'level_manis' => 'Level 3',
            ],
        ];

        $bestSellers = [
            'Singgah Signature Latte',
            'Chicken Katsu Rice',
            'Matcha Latte',
            'Waffle Ice Cream',
        ];

        
    foreach ($menus as $menu) {
        $existingMenu = Menu::where(
            'nama_menu',
            $menu['nama_menu']
        )->first();

        $data = array_merge($menu, [
            'status' => 'Tersedia',
            'is_best_seller' => in_array(
                $menu['nama_menu'],
                $bestSellers
            ),
        ]);

            if ($existingMenu) {
                // Update data tanpa mengubah gambar lama
                $existingMenu->update($data);
            } else {
                // Gambar default hanya untuk menu baru
                $data['gambar'] = 'menus/default.png';

                Menu::create($data);
            }
        }

    }
}
