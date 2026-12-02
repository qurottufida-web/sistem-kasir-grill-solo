<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('invoice_no', 30)->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // kasir yang input
            $t->string('customer_name', 80)->nullable();
            $t->enum('payment_method', ['tunai', 'qris']);
            $t->string('status', 10)->default('selesai')->index(); // selesai | batal
            $t->unsignedBigInteger('subtotal');
            $t->unsignedBigInteger('discount')->default(0);
            $t->unsignedBigInteger('total');
            $t->unsignedBigInteger('paid');
            $t->bigInteger('change_amount')->default(0);
            $t->string('void_reason', 200)->nullable();
            $t->timestamp('voided_at')->nullable();
            $t->timestamps();
            $t->index('created_at');
        });
        Schema::create('transaction_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name', 100);
            $t->unsignedInteger('price');
            $t->unsignedSmallInteger('qty');
            $t->unsignedBigInteger('line_total');
        });
    }
    public function down(): void { Schema::dropIfExists('transaction_items'); Schema::dropIfExists('transactions'); }
};
