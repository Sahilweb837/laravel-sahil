<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                if (!Schema::hasColumn('scholarship_test_attempts', 'coupon_unique_id')) {
                    $table->string('coupon_unique_id', 64)->nullable()->index();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'is_used')) {
                    $table->boolean('is_used')->default(false)->index();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'used_at')) {
                    $table->timestamp('used_at')->nullable();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'used_by_phone')) {
                    $table->string('used_by_phone', 50)->nullable()->index();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'used_by_email')) {
                    $table->string('used_by_email', 255)->nullable()->index();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'order_id')) {
                    $table->string('order_id', 100)->nullable();
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'max_uses')) {
                    $table->integer('max_uses')->default(1);
                }
                if (!Schema::hasColumn('scholarship_test_attempts', 'times_used')) {
                    $table->integer('times_used')->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('scholarship_test_attempts')) {
            Schema::table('scholarship_test_attempts', function (Blueprint $table) {
                $columns = ['coupon_unique_id', 'is_used', 'used_at', 'used_by_phone', 'used_by_email', 'order_id', 'max_uses', 'times_used'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('scholarship_test_attempts', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

