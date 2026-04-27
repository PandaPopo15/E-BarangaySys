<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->string('household_number')->unique();
            $table->string('address');
            $table->string('purok')->nullable();
            $table->string('sitio')->nullable();
            $table->integer('member_count')->default(0);
            $table->enum('classification', ['A', 'B', 'C', 'D'])->default('D');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
