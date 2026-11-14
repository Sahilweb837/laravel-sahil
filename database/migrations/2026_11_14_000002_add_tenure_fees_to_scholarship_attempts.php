<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to add tenure, mode, base_fee, and discounted_fee.
     */
    public function up(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                if (!Schema::hasColumn('scholarship_test_attempts', 'duration')) {
                    $table->string('duration', 50)->default('45_days')->after('course_slug');
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'mode')) {
                    $table->string('mode', 30)->default('online')->after('duration');
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'base_fee')) {
                    $table->decimal('base_fee', 10, 2)->default(4500.00)->after('mode');
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'discounted_fee')) {
                    $table->decimal('discounted_fee', 10, 2)->default(3150.00)->after('base_fee');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                $columns = ['duration', 'mode', 'base_fee', 'discounted_fee'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('scholarship_test_attempts', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

