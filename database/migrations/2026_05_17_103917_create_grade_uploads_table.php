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
        Schema::create('grade_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('term');                   // prelims | midterms | finals
            $table->string('file_path');
            $table->string('original_filename');
            $table->longText('grades_json')->nullable();
            $table->string('status')->default('uploaded'); // uploaded | submitted | approved
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_uploads');
    }
};
