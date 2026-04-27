<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('landing_page', function (Blueprint $table) {
            $table->string('theme_primary')->default('#166534')->after('favicon');
            $table->string('theme_accent')->default('#ca8a04')->after('theme_primary');
        });
    }

    public function down(): void
    {
        Schema::table('landing_page', function (Blueprint $table) {
            $table->dropColumn(['theme_primary', 'theme_accent']);
        });
    }
};
