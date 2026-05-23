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
        Schema::table('dana_requests', function (Blueprint $table) {
            // Kolom untuk mencatat atas nama siapa dana ini diajukan
            $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('set null');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dana_requests', function (Blueprint $table) {
            //
        });
    }
};
