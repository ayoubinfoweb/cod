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
        Schema::create('linges', function (Blueprint $table) {
            $table->id('idl');

            $table->foreignId('idd')->constrained('demandes', 'idd')
                ->cascadeOnDelete();

            $table->foreignId('idp')->constrained('produits', 'idp');
            $table->string('taille', 10);
            $table->decimal('prixu', 8, 2);
            $table->integer('quantite');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linges');
    }
};
