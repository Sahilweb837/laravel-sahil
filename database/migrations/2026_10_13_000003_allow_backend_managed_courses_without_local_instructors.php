<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('instructor_id')->nullable()->change();
            $table->string('source_instructor_name')->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('courses')->whereNull('instructor_id')->exists()) {
            $fallbackInstructorId = DB::table('users')
                ->whereIn('role', ['admin', 'instructor'])
                ->value('id');

            if (!$fallbackInstructorId) {
                throw new RuntimeException('Cannot roll back nullable course instructors while backend-managed courses have no local instructor.');
            }

            DB::table('courses')->whereNull('instructor_id')->update(['instructor_id' => $fallbackInstructorId]);
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('source_instructor_name');
            $table->foreignId('instructor_id')->nullable(false)->change();
        });
    }
};
