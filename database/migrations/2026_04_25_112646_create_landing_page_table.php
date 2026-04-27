<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('landing_page', function (Blueprint $table) {
            $table->id();

            // Barangay Identity
            $table->string('barangay_name')->default('Barangay Sample');
            $table->string('municipality')->default('Municipality of Sample');
            $table->string('province')->default('Province of Sample');
            $table->string('region')->default('Region I');
            $table->string('tagline')->default('Serving Our Community with Excellence');
            $table->text('about')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('address')->nullable();
            $table->string('facebook_url')->nullable();

            // Hero Section
            $table->string('hero_title')->default('Your Barangay, Now Digital');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_bg_color')->default('#0f2d5e');
            $table->string('hero_image')->nullable();

            // Stats
            $table->integer('stat_residents')->default(0);
            $table->integer('stat_households')->default(0);
            $table->integer('stat_years')->default(0);
            $table->integer('stat_officials')->default(0);

            // Highlights (JSON array of {icon, title, description})
            $table->json('highlights')->nullable();

            // Officials (JSON array of {name, position, photo})
            $table->json('officials')->nullable();

            // Gallery (JSON array of {image, caption})
            $table->json('gallery')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_page');
    }
};
