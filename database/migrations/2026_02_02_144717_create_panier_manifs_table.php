<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('panier_manifs', function (Blueprint $table) {
            $table->bigIncrements('id'); // clé technique
            $table->unsignedBigInteger('idpanier');
            $table->unsignedBigInteger('idmanifestation');
            $table->integer('nbplaces')->default(1);
            $table->timestamps();

            $table->foreign('idpanier')
                ->references('idpanier')->on('paniers')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('idmanifestation')
                ->references('idmanifestation')->on('manifestations')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->unique(['idpanier', 'idmanifestation']);
            $table->index('idmanifestation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panier_manifs');
    }
};
