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
        Schema::create('feature_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feature_id');

            $table->foreignId('end_user_id');
            $table->string('end_user_name')->nullable(); // Optional: The name of user
            $table->string('end_user_page')->nullable(); // The page vote was submitted on

            $table->tinyInteger('vote')->nullable(); // In case user hasn't tried : nullable
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->foreign('feature_id')->references('id')->on('app_features')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_votes');
    }
};
