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
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('name')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('category');
            $table->text('message');
            $table->string('status')->default('new');
            $table->text('admin_response')->nullable();
            $table->string('edit_token', 64);
            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
