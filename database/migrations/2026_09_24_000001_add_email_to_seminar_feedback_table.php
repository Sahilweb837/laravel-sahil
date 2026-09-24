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
        if (Schema::hasTable('seminar_feedback')) {
            Schema::table('seminar_feedback', function (Blueprint $table) {
                if (!Schema::hasColumn('seminar_feedback', 'email')) {
                    $table->string('email')->nullable()->after('contact_number');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('seminar_feedback')) {
            Schema::table('seminar_feedback', function (Blueprint $table) {
                if (Schema::hasColumn('seminar_feedback', 'email')) {
                    $table->dropColumn('email');
                }
            });
        }
    }
};
