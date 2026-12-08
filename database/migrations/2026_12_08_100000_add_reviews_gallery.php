<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->string('comment', 500)->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });
        Schema::table('products', fn (Blueprint $t) => $t->json('gallery')->nullable());
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('gallery'));
    }
};
