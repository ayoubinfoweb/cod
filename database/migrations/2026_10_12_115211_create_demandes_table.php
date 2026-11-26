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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id('idd');
            $table->string('nomc');
            $table->text('adresse');
            $table->string('tele', 20);
            $table->dateTime('dated')->useCurrent();
            $table->enum('statut', [
                'en_attente',
                'confirmee',
                'livree',
                'refuser'
            ])->default('en_attente');
            $table->decimal('mtotal', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
