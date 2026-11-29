<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\MenuItem;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder: akun admin, pengaturan, menu, testimoni, dan FAQ awal.
     */
    public function run(): void
    {
        // ===== 1. Akun Admin =====
        User::updateOrCreate(
            ['email' => 'admin@pempekmade.test'],
            [
                'name' => 'Admin Pempek MADE',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // ===== 2. Pengaturan Website =====
        $settings = [
            'site_name' => 'Pempek MADE',
            'hero_tagline' => 'Asli Pempek dari Talang Belido',
            'wa_number' => '6285311451127',
            'phone_display' => '0853-1145-1127',
            'address' => 'Sungai Gelam, Desa Talang Belido, Jambi',
            'hours' => 'Setiap Hari, 08.00 - 20.00 WIB',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Pempek+MADE+Talang+Belido+Jambi',
            'promo_title' => 'Gratis Ongkir untuk Pesanan di Sekitar Talang Belido',
            'promo_text' => 'Plus, beli 5 pcs Pempek Sambal gratis 1 pcs. Berlaku untuk semua pesanan via WhatsApp selama bulan ini.',
            'instagram_url' => 'https://instagram.com/pempekmade',
            'facebook_url' => 'https://facebook.com/pempekmade',
            'tiktok_url' => 'https://tiktok.com/@pempekmade',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // ===== 3. Menu Awal (gambar dari CDN, bisa diganti upload di admin) =====
        $menu = [
            [
                'name' => 'Pempek Selam',
                'description' => 'Pempek tanpa isi, tekstur kenyal sempurna dengan rasa ikan yang sangat kuat. Disajikan dengan cuko khas MADE.',
                'price' => 10000,
                'unit' => 'porsi',
                'category' => 'Rebus',
                'badge' => 'Best Seller',
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/d421141970d8.jpg',
                'sort_order' => 1,
            ],
            [
                'name' => 'Pempek Lenggang',
                'description' => 'Pempek bulat goreng renyah dengan bumbu bawang putih dan santan pilihan. Gigitan pertama langsung terasa beda.',
                'price' => 10000,
                'old_price' => 12000,
                'unit' => 'porsi',
                'category' => 'Goreng',
                'badge' => 'Promo',
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a5aface770da.jpeg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pempek Sambal',
                'description' => 'Menghadirkan perpaduan unik antara pempek gurih dengan sambal pilihan yang kaya rasa. Cocok jadi teman ngopi sore.',
                'price' => 1000,
                'unit' => 'pcs',
                'category' => 'Rebus',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/299e584b4bb2.jpeg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pempek Kapal Selam',
                'description' => 'Pempek tebal berisi telur utuh, padat dan kenyal. Menu paling mengenyangkan untuk makan siang atau makan malam.',
                'price' => 15000,
                'old_price' => 18000,
                'unit' => 'porsi',
                'category' => 'Rebus',
                'badge' => 'Promo',
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/2acdef2d1ceb.jpeg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Pempek Adaan',
                'description' => 'Adaan bulat berbumbu, digoreng garing di luar dan lembut di dalam. Aroma bumbunya bikin nagih sejak gigitan pertama.',
                'price' => 8000,
                'unit' => '5 pcs',
                'category' => 'Goreng',
                'badge' => 'Baru',
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/9143a144f93b.jpg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Pempek Kulit',
                'description' => 'Terbuat dari kulit ikan asli, tekstur paling kenyal di antara semua varian. Favorit para pecinta pempek sejati.',
                'price' => 5000,
                'unit' => '5 pcs',
                'category' => 'Goreng',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/2eff22aefadb.jpeg',
                'sort_order' => 6,
            ],
            [
                'name' => 'Pempek Model',
                'description' => 'Pempek berisi isian ikan giling, digoreng setengah matang lalu direbus. Sensasi dua tekstur dalam satu suapan.',
                'price' => 10000,
                'unit' => 'porsi',
                'category' => 'Rebus',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/503572e25514.jpg',
                'sort_order' => 7,
            ],
            [
                'name' => 'Tekwan',
                'description' => 'Sup bening berisi bakso ikan kecil, jamur, soun, dan jicama. Kaldu ikan segar yang menghangatkan perut.',
                'price' => 15000,
                'unit' => 'porsi',
                'category' => 'Rebus',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/73499c41bbfe.jpg',
                'sort_order' => 8,
            ],
            [
                'name' => 'Sambal Cuko Extra',
                'description' => 'Cuko (kuah cuka) pedas asam khas Pempek MADE, dibuat dari gula aren dan bawang. Cadangan wajib di rumah!',
                'price' => 2000,
                'unit' => 'pcs',
                'category' => 'Pelengkap',
                'badge' => null,
                'image' => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/c34789e0e4eb.jpg',
                'sort_order' => 9,
            ],
        ];

        foreach ($menu as $item) {
            MenuItem::create($item);
        }

        // ===== 4. Testimoni Awal =====
        $testimonials = [
            ['name' => 'Sari Wulandari', 'place' => 'Talang Belido', 'rating' => 5, 'text' => 'Pempek Selam-nya paling juara! Kenyal dan cuko-nya pas antara asam dan pedas. Setiap minggu pasti pesan lewat WhatsApp, datangnya cepat.'],
            ['name' => 'Pak Joko', 'place' => 'Sungai Gelam', 'rating' => 5, 'text' => 'Sudah jadi langganan keluarga sejak buka. Anak-anak suka adaan, saya suka kulitnya. Harga bersahabat, rasa tetap konsisten.'],
            ['name' => 'Dewi Anggraini', 'place' => 'Jambi Kota', 'rating' => 4, 'text' => 'Pesan kapal selam buat arisan, semua tamu nanyain belinya di mana. Porsinya besar dan cuko-nya terpisah jadi tetap enak sampai di rumah.'],
            ['name' => 'Rian Saputra', 'place' => 'Talang Belido', 'rating' => 5, 'text' => 'Tekwan-nya juara, kaldunya fresh banget. Sering jadi menu sarapan sebelum kerja. Recommended untuk yang pengen cita rasa asli.'],
            ['name' => 'Bu Mega', 'place' => 'Sungai Gelam', 'rating' => 4, 'text' => 'Pempek lenggangnya renyah, bumbu santannya wangi. Kadang habis kalau sore, jadi sebaiknya pesan pagi biar dapat.'],
            ['name' => 'Andi Pratama', 'place' => 'Jambi Kota', 'rating' => 5, 'text' => 'Order 50 pcs pempek sambal untuk acara kantor, semua porsi rapi dan tepat waktu. Pelayanan via WhatsApp juga ramah dan cepat.'],
        ];

        foreach ($testimonials as $t) {
            Testimonial::create($t);
        }

        // ===== 5. FAQ Awal =====
        $faqs = [
            ['question' => 'Bagaimana cara memesan pempek dari Pempek MADE?', 'answer' => 'Paling mudah lewat website ini: pilih menu, klik tombol keranjang, atur jumlah pesanan, lalu klik "Checkout via WhatsApp". Pesanan beserta totalnya otomatis tersusun, kamu tinggal kirim ke nomor kami. Bisa juga langsung chat ke 0853-1145-1127.', 'sort_order' => 1],
            ['question' => 'Apakah tersedia layanan pesan antar?', 'answer' => 'Ya, layanan pesan antar tersedia untuk area Talang Belido, Sungai Gelam, dan sekitarnya. Pesanan diproses dan diantar maksimal 30 menit. Untuk luar area, bisa menggunakan ojek online dengan catatan diambil di alamat kami.', 'sort_order' => 2],
            ['question' => 'Apakah ada minimum pembelian?', 'answer' => 'Tidak ada minimum pembelian untuk pesanan reguler. Untuk pesanan acara seperti arisan, rapat kantor, atau hajatan dengan jumlah besar, sebaiknya konfirmasi via WhatsApp minimal sehari sebelumnya agar porsi dan waktu antar bisa diatur.', 'sort_order' => 3],
            ['question' => 'Bagaimana cara menyimpan pempek agar tetap awet?', 'answer' => 'Pempek mentah bisa disimpan di freezer hingga 1 minggu. Kuah cuko sebaiknya disimpan terpisah dalam wadah tertutup dan disuhukan kembali sebelum disajikan agar rasa asam-pedasnya tetap maksimal.', 'sort_order' => 4],
            ['question' => 'Apakah bisa pesan untuk acara atau porsi besar?', 'answer' => 'Bisa. Kami rutin melayani pesanan catering untuk arisan, syukuran, dan acara kantor di sekitar Jambi. Hubungi kami via WhatsApp untuk penawaran harga porsi besar dan paket khusus acara.', 'sort_order' => 5],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
