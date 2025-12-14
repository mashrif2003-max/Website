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
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('creator_id')->nullable(); // instructor/admin who created it
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->string('cover_image')->nullable();
        $table->boolean('published')->default(false);
        $table->timestamps();

        $table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');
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
