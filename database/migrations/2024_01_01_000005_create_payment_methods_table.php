<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['bank', 'ewallet'])->default('bank');
            $table->string('bank_name');                // mis: "Bank Mandiri", "Dana", "ShopeePay"
            $table->string('account_number');           // no rekening / no hp ewallet
            $table->string('account_holder');           // nama pemilik
            $table->string('logo')->nullable();         // optional: path logo bank
            $table->text('notes')->nullable();          // catatan tambahan
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);  // untuk urutan tampil
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
