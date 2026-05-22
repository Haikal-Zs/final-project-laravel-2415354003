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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        // Menghubungkan tabel subscription ke tabel customers via id
        $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
        $table->string('package_name');
        $table->integer('price');
        $table->date('start_date');
        $table->date('end_date');
        $table->string('status')->default('active'); // active, inactive, expired
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
