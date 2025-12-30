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
        Schema::create('app_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id');

            $table->string('title');
            $table->text('description');
            $table->string('image_url')->nullable();
            $table->enum('vote_type', ['single', 'binary', 'star', 'decimal'])->default('star');
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active');

            $table->timestamp('campaign_starts_at')->nullable();
            $table->timestamp('campaign_ends_at')->nullable();

            // If the feature is suggested by an end user
            $table->string('end_user_id')->nullable(); // Feature submitter id
            $table->string('end_user_name')->nullable();// Feature submitter name

            $table->timestamps();

            $table->foreign('app_id')->references('id')->on('apps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_features');
    }
};
