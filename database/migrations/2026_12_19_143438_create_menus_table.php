<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu', 100);
            $table->enum('kategori', ['Seblak', 'Topping', 'Indomie', 'Cilor', 'Minuman', 'Lainnya']);
            $table->unsignedInteger('harga');
            $table->text('deskripsi')->nullable();
            $table->string('gambar_url', 255)->nullable();
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
