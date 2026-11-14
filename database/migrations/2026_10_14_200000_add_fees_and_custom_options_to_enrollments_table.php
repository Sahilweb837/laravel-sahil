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
                if (!Schema::hasColumn('enrollments', 'fee_total')) {
                    $table->decimal('fee_total', 10, 2)->nullable()->after('program_price');
                }
                if (!Schema::hasColumn('enrollments', 'fee_paid')) {
                    $table->decimal('fee_paid', 10, 2)->default(0.00)->after('fee_total');
                }
                if (!Schema::hasColumn('enrollments', 'fee_due')) {
                    $table->decimal('fee_due', 10, 2)->default(0.00)->after('fee_paid');
                }
                if (!Schema::hasColumn('enrollments', 'fee_status')) {
                    $table->string('fee_status', 50)->default('paid')->after('fee_due');
                }
                if (!Schema::hasColumn('enrollments', 'payment_method')) {
                    $table->string('payment_method', 100)->nullable()->default('Cash')->after('fee_status');
                }
                if (!Schema::hasColumn('enrollments', 'payment_notes')) {
                    $table->text('payment_notes')->nullable()->after('payment_method');
                }
                if (!Schema::hasColumn('enrollments', 'due_date')) {
                    $table->date('due_date')->nullable()->after('payment_notes');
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
                $columns = ['fee_total', 'fee_paid', 'fee_due', 'fee_status', 'payment_method', 'payment_notes', 'due_date'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('enrollments', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
