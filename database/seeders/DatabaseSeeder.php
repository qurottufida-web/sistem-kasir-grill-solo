<?php
namespace Database\Seeders;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
// Aman dijalankan ulang (php artisan db:seed): tidak menimpa password, harga, atau pengaturan yang sudah diubah.
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::firstOrCreate(['email' => 'owner@ikikgrill.test'], ['name' => 'Owner', 'password' => 'ganti-password', 'role' => 'owner', 'is_active' => true]);
        User::firstOrCreate(['email' => 'staff@ikikgrill.test'], ['name' => 'Staff Kasir', 'password' => 'ganti-password', 'role' => 'staff', 'is_active' => true]);

        foreach (['store_name' => 'Ikik Grill Solo', 'store_address' => 'Solo, Jawa Tengah', 'store_phone' => '0813-9057-0975',
                  'receipt_footer' => 'Terima kasih! Selamat menikmati', 'qris_path' => 'images/qris.png',
                  'wa_template' => Transaction::DEFAULT_WA] as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        $P = 'Peralatan'; $G = 'Paket Grill Rumahan'; $B = 'Beef Slice'; $S = 'Bumbu-bumbu';
        $rows = [
            [$P, 'Kompor', 15000, 'flame', null, 'images/menu/kompor.jpg', true],
            [$P, 'Pan Grill', 15000, 'pan', null, 'images/menu/pan.jpg', true],
            [$P, 'Gas Portable', 10000, 'gas', null, null, true],
            [$P, 'Capitan', 5000, 'tongs', null, 'images/menu/capitan.jpg', true],
            [$P, '1 Set Alat Grill', 40000, 'tools', null, 'images/menu/set.jpg', true],
            [$G, 'Paket Standar', 110000, 'pkg', '1 set alat grill, daging 500 gram, margarin, selada, bombay, dan saus BBQ', 'images/menu/paket.jpg', true],
            [$G, 'Paket Premium', 190000, 'star', '1 set grill, daging 1000 gram, margarin, selada, bombay, dan saus BBQ', 'images/menu/paket.jpg', true],
            [$G, 'Paket Royal', 270000, 'crown', '1 set grill, daging 1500 gram, margarin, selada, bombay, dan saus BBQ', 'images/menu/paket.jpg', true],
            [$B, 'Beef Slice 250 gr', 40000, 'slices', null, 'images/menu/beef.jpg', false],
            [$B, 'Beef Slice 500 gr', 80000, 'slices', null, 'images/menu/beef.jpg', false],
            [$B, 'Beef Slice 750 gr', 120000, 'slices', null, 'images/menu/beef.jpg', false],
            [$B, 'Beef Slice 1000 gr', 155000, 'slices', null, 'images/menu/beef.jpg', false],
            [$S, 'Saos Delmonte BBQ 250 gr', 13500, 'sauce', 'Saos Delmonte BBQ 250 gram', 'images/menu/saus.jpg', false],
        ];
        foreach ($rows as [$c, $n, $pr, $ic, $d, $img, $rent]) {
            $p = Product::firstOrNew(['name' => $n]);
            if (! $p->exists) {
                $p->fill(['category' => $c, 'price' => $pr, 'icon' => $ic, 'description' => $d, 'image' => $img, 'is_rental' => $rent, 'is_active' => true])->save();
                continue;
            }
            if (! $p->image && $img) $p->image = $img;
            if ($d && $p->description && str_starts_with($p->description, '1 set')) $p->description = $d;
            $p->save();
        }
    }
}
