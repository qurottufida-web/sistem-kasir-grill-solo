<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->string('image', 120)->nullable()->after('icon');
            $t->boolean('is_rental')->default(false)->after('is_active'); // barang pinjam: harus dikembalikan
        });
        Schema::table('transactions', function (Blueprint $t) {
            $t->string('customer_phone', 20)->nullable()->after('customer_name');
            $t->date('rental_start')->nullable();
            $t->date('rental_due')->nullable()->index();
            $t->timestamp('returned_at')->nullable();
            $t->timestamp('reminded_at')->nullable();
        });
        Schema::table('transaction_items', function (Blueprint $t) {
            $t->boolean('is_rental')->default(false);
        });
        // data lama: peralatan & paket grill dianggap barang pinjam (bisa diubah di Kelola Menu)
        DB::table('products')->whereIn('category', ['Peralatan', 'Paket Grill Rumahan'])->update(['is_rental' => true]);
    }
    public function down(): void {
        Schema::table('transaction_items', fn (Blueprint $t) => $t->dropColumn('is_rental'));
        Schema::table('transactions', fn (Blueprint $t) => $t->dropColumn(['customer_phone', 'rental_start', 'rental_due', 'returned_at', 'reminded_at']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['image', 'is_rental']));
    }
};
