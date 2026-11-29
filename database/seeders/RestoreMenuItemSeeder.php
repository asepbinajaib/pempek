<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * Pemulih menu (idempotent).
 *
 * Beda dengan DatabaseSeeder yang memakai MenuItem::create(), seeder ini memakai
 * updateOrCreate() dengan kunci "name", sehingga:
 *   - aman dijalankan berulang kali (tidak menggandakan data),
 *   - menu yang hilang akan dibuat ulang,
 *   - menu yang sudah ada hanya diperbarui field-nya.
 *
 * Cara pakai:
 *   php artisan db:seed --class=RestoreMenuItemSeeder
 *
 * Mau memulihkan menu lain? Tambahkan barisnya ke array $items di bawah
 * (salin datanya dari database/seeders/DatabaseSeeder.php), lalu jalankan ulang.
 */
class RestoreMenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Sambal Cuko Extra',
                'description' => 'Cuko (kuah cuka) pedas asam khas Pempek MADE, dibuat dari gula aren dan bawang. Cadangan wajib di rumah!',
                'price' => 2000,
                'old_price' => null,
                'unit' => 'pcs',
                'category' => 'Pelengkap',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/c34789e0e4eb.jpg',
                'is_active' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($items as $item) {
            $menu = MenuItem::updateOrCreate(['name' => $item['name']], $item);

            $this->command->line(sprintf(
                '  %s  #%d %s (%s, Rp %s / %s)',
                $menu->wasRecentlyCreated ? 'DIBUAT   ' : 'DIPERBARUI',
                $menu->id,
                $menu->name,
                $menu->category,
                number_format($menu->price, 0, ',', '.'),
                $menu->unit
            ));
        }

        $this->command->info('Total menu di database sekarang: ' . MenuItem::count());
    }
}