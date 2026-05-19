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
        Schema::table('classes', function (Blueprint $table) {
            $table->enum('semester', ['1st', '2nd', 'summer'])->default('1st');
            $table->string('room', 50)->default('TBA');
            $table->integer('max_students')->default(40);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn('semester');
            $table->dropColumn('room');
            $table->dropColumn('max_students');
        });
    }
};
