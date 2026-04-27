<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('address')->nullable()->after('phone');
            $table->string('father_name')->nullable()->after('address');
            $table->string('mother_name')->nullable()->after('father_name');
            $table->json('siblings')->nullable()->after('mother_name');
            $table->string('valid_id_path')->nullable()->after('siblings');
            $table->string('psa_path')->nullable()->after('valid_id_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['address','father_name','mother_name','siblings','valid_id_path','psa_path']);
        });
    }
};
