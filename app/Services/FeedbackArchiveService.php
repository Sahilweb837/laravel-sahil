<?php

namespace App\Services;

use App\Models\Feedback;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class FeedbackArchiveService
{
    /**
     * Primary and fallback archive file paths.
     * Primary is in database/seeders so it can be committed to Git and persists across server resets.
     * Fallback is in storage/app/backups/feedback.
     */
    public static function getPrimaryArchivePath(): string
    {
        return database_path('seeders/feedback_archive.json');
    }

    public static function getStorageArchivePath(): string
    {
        $dir = storage_path('app/backups/feedback');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        return $dir . DIRECTORY_SEPARATOR . 'seminar_feedback_archive.json';
    }

    /**
     * Synchronize all current database feedback rows to the permanent JSON archives.
     * Will NOT wipe existing archive if DB has 0 rows (prevents accidental erase).
     */
    public static function syncArchive(): array
    {
        try {
            if (!Schema::hasTable('seminar_feedback')) {
                return ['success' => false, 'message' => 'Table seminar_feedback does not exist.'];
            }

            $rows = DB::table('seminar_feedback')->orderBy('id', 'asc')->get()->map(function ($r) {
                $arr = (array)$r;
                // Normalize interested_courses to array or json string
                return $arr;
            })->toArray();

            $count = count($rows);

            // Safety check: if DB is empty, do NOT overwrite a non-empty archive file
            if ($count === 0) {
                // Instead, attempt auto-restore
                return self::restoreArchive();
            }

            $jsonData = json_encode([
                '_comment'     => 'Permanent Netcoder Seminar Feedback Archive. Automatically managed. Do NOT delete.',
                'last_synced'  => now()->toIso8601String(),
                'total_rows'   => $count,
                'data'         => $rows,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // Write to database/seeders
            File::put(self::getPrimaryArchivePath(), $jsonData);

            // Write to storage/app
            File::put(self::getStorageArchivePath(), $jsonData);

            return ['success' => true, 'count' => $count, 'message' => "Synced {$count} feedback records to permanent archive."];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Sync error: ' . $e->getMessage()];
        }
    }

    /**
     * Restore feedback records from the permanent archive into the database table.
     */
    public static function restoreArchive(): array
    {
        try {
            self::ensureTableExists();

            $filePath = null;
            if (File::exists(self::getPrimaryArchivePath())) {
                $filePath = self::getPrimaryArchivePath();
            } elseif (File::exists(self::getStorageArchivePath())) {
                $filePath = self::getStorageArchivePath();
            }

            if (!$filePath) {
                return ['success' => false, 'message' => 'No feedback archive file found.'];
            }

            $raw = File::get($filePath);
            $json = json_decode($raw, true);

            $rows = $json['data'] ?? (is_array($json) ? $json : []);

            if (empty($rows)) {
                return ['success' => false, 'message' => 'Archive file is empty.'];
            }

            $restoredCount = 0;
            foreach ($rows as $row) {
                $row = (array)$row;
                if (!isset($row['id'])) continue;

                // Ensure dates exist
                $row['created_at'] = $row['created_at'] ?? now()->toDateTimeString();
                $row['updated_at'] = $row['updated_at'] ?? now()->toDateTimeString();

                // If interested_courses is array, encode to JSON
                if (isset($row['interested_courses']) && is_array($row['interested_courses'])) {
                    $row['interested_courses'] = json_encode($row['interested_courses']);
                }

                DB::table('seminar_feedback')->updateOrInsert(['id' => $row['id']], $row);
                $restoredCount++;
            }

            // Sync back to ensure consistency
            self::syncArchive();

            return [
                'success' => true,
                'count'   => $restoredCount,
                'message' => "Successfully restored {$restoredCount} feedback records from permanent archive!"
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Restore error: ' . $e->getMessage()];
        }
    }

    /**
     * Ensure table exists before doing operations
     */
    public static function ensureTableExists(): void
    {
        if (!Schema::hasTable('seminar_feedback')) {
            Schema::create('seminar_feedback', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('student_name');
                $table->string('contact_number', 20);
                $table->string('email')->nullable();
                $table->string('course');
                $table->string('semester', 50);
                $table->string('heard_about', 100);
                $table->string('overall_assessment', 100);
                $table->string('seminar_length', 100);
                $table->string('recommend', 100);
                $table->string('team_experience', 100);
                $table->string('session_interest', 100);
                $table->text('suggestions')->nullable();
                $table->json('interested_courses')->nullable();
                $table->string('status', 50)->default('published');
                $table->timestamps();

                $table->index('overall_assessment');
                $table->index('course');
                $table->index('created_at');
            });
        } else {
            if (!Schema::hasColumn('seminar_feedback', 'status')) {
                Schema::table('seminar_feedback', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->string('status', 50)->default('published');
                });
            }
        }
    }

    /**
     * Auto-check: if table is empty or missing, restore automatically!
     */
    public static function autoRecoverIfEmpty(): void
    {
        try {
            self::ensureTableExists();
            $count = DB::table('seminar_feedback')->count();
            if ($count === 0) {
                self::restoreArchive();
            } else {
                // Periodically ensure archive matches DB
                self::syncArchive();
            }
        } catch (\Throwable $e) {}
    }
}
