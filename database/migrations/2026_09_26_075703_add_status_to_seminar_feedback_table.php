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
        Schema::table('seminar_feedback', function (Blueprint $table) {
            $table->string('status')->default('published')->after('email'); // published, draft, archived
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seminar_feedback', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropIndex(['status']);
        });
    }
};
