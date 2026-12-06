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
        Schema::create('farmer_applications', function (Blueprint $table) {
            $table->id();

            // Applicant information
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 30);

            // Farm information
            $table->string('farm_name');
            $table->text('farm_location');
            $table->unsignedSmallInteger('pond_count');
            $table->string('fish_species');

            // Selected package
            $table->string('package')->default('basic');

            // Email verification
            $table->timestamp('email_verified_at')->nullable();
            $table->string('email_verification_token')->nullable();
            $table->timestamp('email_verification_expires_at')->nullable();

            // Application review
            $table->string('status')->default('pending')->index();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmer_applications');
    }
};
