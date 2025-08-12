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
        Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->enum('level', ['Beginner', 'Intermediate', 'Advanced']);
        $table->decimal('price', 8, 2)->default(0);
        $table->unsignedBigInteger('created_by'); // User ID
        $table->timestamps();

        // Foreign key for user who created the course
        $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
    });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
