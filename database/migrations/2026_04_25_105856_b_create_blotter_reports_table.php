<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blotter_reports', function (Blueprint $table) {
            $table->id();
            $table->string('blotter_number')->unique();
            $table->foreignId('complainant_id')->constrained('residents')->cascadeOnDelete();
            $table->string('respondent_name');
            $table->string('respondent_address')->nullable();
            $table->text('incident_description');
            $table->string('incident_location');
            $table->datetime('incident_datetime');
            $table->enum('status', ['filed', 'under_mediation', 'settled', 'escalated', 'closed'])->default('filed');
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blotter_reports');
    }
};
