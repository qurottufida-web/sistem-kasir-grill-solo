<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 10)->default('staff')->after('email'); // owner | staff
            $t->boolean('is_active')->default(true)->after('role');
        });
    }
    public function down(): void { Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'is_active'])); }
};
