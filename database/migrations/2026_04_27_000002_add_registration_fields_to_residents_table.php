<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->string('status')->default('active')->after('photo'); // pending|active|rejected
            $table->string('password')->nullable()->after('status');
            $table->string('avatar')->nullable()->after('password');
            $table->string('father_name')->nullable()->after('avatar');
            $table->string('mother_name')->nullable()->after('father_name');
            $table->json('siblings')->nullable()->after('mother_name');
            $table->string('valid_id_path')->nullable()->after('siblings');
            $table->string('psa_path')->nullable()->after('valid_id_path');
        });
    }

    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn(['status','password','avatar','father_name','mother_name','siblings','valid_id_path','psa_path']);
        });
    }
};
