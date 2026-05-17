<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =============================================
        // SPK TABLE
        // =============================================
        Schema::create('spk', function (Blueprint $table) {
            $table->id();
            $table->string('spk_number')->unique();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->date('spk_date');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('client_name');
            $table->string('client_nik')->nullable();
            $table->text('client_address')->nullable();
            $table->string('client_phone')->nullable();
            $table->string('project_name');
            $table->decimal('project_value', 15, 2)->default(0);
            $table->text('project_description')->nullable();
            $table->text('deliverables')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->text('payment_terms')->nullable();
            $table->string('company_signature')->nullable();
            $table->string('client_signature')->nullable();
            $table->string('signed_by_company')->nullable();
            $table->date('company_signed_date')->nullable();
            $table->date('client_signed_date')->nullable();
            $table->enum('status', ['draft', 'sent', 'signed', 'active', 'completed', 'cancelled'])->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // =============================================
        // NOTES TABLE
        // =============================================
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->string('color')->default('#3b82f6');
            $table->boolean('is_pinned')->default(false);
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // =============================================
        // ACTIVITIES TABLE
        // =============================================
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->timestamps();
        });

        // =============================================
        // CONTACT MESSAGES TABLE
        // =============================================
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('spk');
    }
};
