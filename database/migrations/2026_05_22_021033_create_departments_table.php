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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            // Menghubungkan departemen ke perusahaan spesifik (1 perusahaan bisa punya banyak departemen)
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Contoh: IT, Finance, GA, Logistik
            $table->string('code'); // Contoh: IT, FIN, GA, LOG
            $table->timestamps();

            // Memastikan tidak ada nama departemen kembar di dalam satu perusahaan yang sama
            $table->unique(['company_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
