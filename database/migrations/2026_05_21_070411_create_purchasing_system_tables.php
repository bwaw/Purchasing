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
    // 1. Modifikasi Tabel Users (Tambah Role)
    if (!Schema::hasColumn('users', 'role')) {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Staff');
        });
    }

    // 2. Tabel Induk Permintaan Dana
    Schema::create('dana_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('doc_number')->nullable();
        $table->string('title');
        $table->text('description');
        $table->decimal('amount', 15, 2)->default(0);
        $table->string('urgency')->default('NORMAL');
        $table->string('status')->default('draft');
        $table->string('bank_name')->nullable();
        $table->string('bank_account_name')->nullable();
        $table->string('bank_account_number')->nullable();
        $table->text('gemini_analysis')->nullable();
        $table->timestamps();
    });

    // 3. Tabel Detail Item Barang (Anak dari dana_requests)
    Schema::create('dana_request_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('dana_request_id')->constrained('dana_requests')->onDelete('cascade');
        $table->string('item_name');
        $table->integer('quantity')->default(1);
        $table->string('unit')->default('Unit');
        $table->decimal('price', 15, 2);
        $table->decimal('total', 15, 2);
        $table->timestamps();
    });

    // 4. Tabel Alur Multi-Approval (Anak dari dana_requests)
    Schema::create('dana_request_approvals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('dana_request_id')->constrained('dana_requests')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->timestamp('action_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchasing_system_tables');
    }
};
