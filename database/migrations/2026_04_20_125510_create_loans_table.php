<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('projector_id')->constrained()->onDelete('cascade');
            $table->integer('quantity'); // Jumlah yang dipinjam
            $table->date('loan_date');
            $table->date('return_date'); // Tanggal seharusnya dikembalikan
            $table->date('actual_return_date')->nullable(); // Tanggal pengembalian aktual
            $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};