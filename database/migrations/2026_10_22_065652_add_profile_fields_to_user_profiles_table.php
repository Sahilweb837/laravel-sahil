<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'dob')) {
                $table->date('dob')->nullable()->after('qualification');
            }
            if (!Schema::hasColumn('user_profiles', 'gender')) {
                $table->string('gender', 20)->nullable()->after('dob');
            }
            if (!Schema::hasColumn('user_profiles', 'location')) {
                $table->string('location', 255)->nullable()->after('gender');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('user_profiles', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('user_profiles', 'gender')) {
                $table->dropColumn('gender');
            }
            if (Schema::hasColumn('user_profiles', 'dob')) {
                $table->dropColumn('dob');
            }
        });
    }
};
