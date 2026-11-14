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
        if (Schema::hasTable('enrollments')) {
            Schema::table('enrollments', function (Blueprint $table) {
                if (!Schema::hasColumn('enrollments', 'program_days')) {
                    $table->string('program_days')->nullable()->after('status');
                }
                if (!Schema::hasColumn('enrollments', 'program_price')) {
                    $table->decimal('program_price', 10, 2)->nullable()->after('program_days');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('enrollments')) {
            Schema::table('enrollments', function (Blueprint $table) {
                if (Schema::hasColumn('enrollments', 'program_days')) {
                    $table->dropColumn('program_days');
                }
                if (Schema::hasColumn('enrollments', 'program_price')) {
                    $table->dropColumn('program_price');
                }
            });
        }
    }
};
