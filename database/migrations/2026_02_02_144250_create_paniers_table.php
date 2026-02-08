<?php
// database/migrations/2026_02_02_000003_create_paniers_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paniers', function (Blueprint $table) {
            $table->bigIncrements('idpanier');
            $table->unsignedBigInteger('iduser');
            $table->unsignedBigInteger('idcodepromo')->nullable();
            $table->decimal('montanttotal', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('iduser')
                ->references('id')->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('idcodepromo')
                ->references('idcodepromo')->on('code_promo')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->index('iduser');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paniers');
    }
};
