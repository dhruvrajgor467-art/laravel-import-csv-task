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
        Schema::create('import_reports', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->integer('total_rows');
            $table->integer('imported')->default(0);
            $table->integer('duplicates')->default(0);
            $table->integer('failed')->default(0);
            $table->json('failed_rows')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_reports');
    }
};
