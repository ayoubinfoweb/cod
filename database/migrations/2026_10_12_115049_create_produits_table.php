<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id('idp');
            $table->foreignId('idc')->constrained('categories', 'idc');
            $table->string('nomp');
            $table->text('description');
            $table->decimal('prix', 8, 2);
            $table->enum('genre', ['Homme', 'Femme', 'Enfant']);
            $table->integer('stock');
            $table->string('image', 255);
            $table->string('image1', 255);
            $table->string('image2', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
