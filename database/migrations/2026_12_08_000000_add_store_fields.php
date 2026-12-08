<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->string('brand')->nullable();
            $t->string('fits')->nullable(); // tipe motor, pisahkan dengan koma
            $t->string('quality')->nullable();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->string('delivery_method')->default('kirim');
        });
        DB::table('products')->where('sku', 'REM001')->update(['fits' => 'Honda Beat']);
        DB::table('products')->where('sku', 'RAN001')->update(['fits' => 'Honda Supra']);
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['brand', 'fits', 'quality']));
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['phone', 'delivery_method']));
    }
};
