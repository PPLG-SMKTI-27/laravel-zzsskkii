<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Pastikan baris ini ADA
        $table->string('name')->nullable();
        $table->text('description'); 
        $table->string('image')->nullable();
        $table->string('category')->nullable();
        $table->json('technologies')->nullable();
        $table->enum('status', ['Active', 'In Development', 'Completed'])->default('Active');
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
