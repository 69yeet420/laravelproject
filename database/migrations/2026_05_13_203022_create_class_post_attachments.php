<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('class_post_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_post_id')->constrained('class_posts')->cascadeOnDelete();
            $table->string('name');       // original filename
            $table->string('path');       // storage path
            $table->string('mime_type');  // for preview logic
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_post_attachments');
    }
};
