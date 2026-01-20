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
        Schema::create('demandes_profile', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iduser');
            $table->string('type_profil', 20);
            $table->text('motivation');
            $table->text('experience')->nullable();
            $table->string('statut', 20)->default('en_attente');
            $table->text('admin_commentaire')->nullable();
            $table->timestamp('date_demande')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->foreign('iduser')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            $table->index('iduser');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes_profile');
    }
};
