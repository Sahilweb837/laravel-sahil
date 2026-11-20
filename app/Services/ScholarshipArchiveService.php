<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ScholarshipArchiveService
{
    /**
     * Primary archive file path in database/seeders (committed to Git, persists across server resets).
     */
    public static function getPrimaryArchivePath(): string
    {
        try {
            return database_path('seeders/scholarship_archive.json');
        } catch (\Throwable $e) {
            return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'seeders' . DIRECTORY_SEPARATOR . 'scholarship_archive.json';
        }
    }

    /**
     * Fallback archive path in storage/app/backups/scholarship.
     */
    public static function getStorageArchivePath(): string
    {
        try {
            $dir = storage_path('app/backups/scholarship');
        } catch (\Throwable $e) {
            $dir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR . 'scholarship';
        }
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        return $dir . DIRECTORY_SEPARATOR . 'scholarship_attempts_archive.json';
    }

    /**
     * Synchronize all current scholarship test attempts & training leads to permanent JSON archives.
     * Prevents accidental erasure if DB has 0 rows by auto-restoring instead.
     */
    public static function syncArchive(): array
    {
        try {
            $attempts = [];
            $attemptsArchive = [];
            $applications = [];

            if (Schema::hasTable('scholarship_test_attempts')) {
                $attempts = DB::table('scholarship_test_attempts')
                    ->orderBy('id', 'asc')
                    ->get()
                    ->map(fn($r) => (array)$r)
                    ->toArray();
            }

            if (Schema::hasTable('scholarship_attempts_archive')) {
                $attemptsArchive = DB::table('scholarship_attempts_archive')
                    ->orderBy('id', 'asc')
                    ->get()
                    ->map(fn($r) => (array)$r)
                    ->toArray();
            }

            if (Schema::hasTable('training_applications')) {
                $applications = DB::table('training_applications')
                    ->orderBy('id', 'asc')
                    ->get()
                    ->map(fn($r) => (array)$r)
                    ->toArray();
            }

            $attemptCount = count($attempts);
            $archiveCount = count($attemptsArchive);
            $appCount = count($applications);

            // Safety check: if DB has 0 attempts and 0 applications, do not overwrite archive file; try restoring instead
            if ($attemptCount === 0 && $archiveCount === 0 && $appCount === 0) {
                return self::restoreArchive();
            }

            $archivePayload = [
                '_comment' => 'Permanent Netcoder Scholarship Test & Training Applications Archive. Automatically managed. Do NOT delete.',
                'last_synced' => now()->toIso8601String(),
                'total_attempts' => $attemptCount,
                'total_archived' => $archiveCount,
                'total_applications' => $appCount,
                'scholarship_test_attempts' => $attempts,
                'scholarship_attempts_archive' => $attemptsArchive,
                'training_applications' => $applications,
            ];

            $jsonData = json_encode($archivePayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // Write to database/seeders
            File::put(self::getPrimaryArchivePath(), $jsonData);

            // Write to storage/app/backups/scholarship
            File::put(self::getStorageArchivePath(), $jsonData);

            return [
                'success' => true,
                'attempts_count' => $attemptCount,
                'applications_count' => $appCount,
                'message' => "Successfully archived {$attemptCount} scholarship attempts and {$appCount} candidate applications.",
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Scholarship archive sync error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Restore scholarship attempts & applications from permanent archive into the database table.
     */
    public static function restoreArchive(): array
    {
        try {
            $path = File::exists(self::getPrimaryArchivePath())
                ? self::getPrimaryArchivePath()
                : (File::exists(self::getStorageArchivePath()) ? self::getStorageArchivePath() : null);

            if (!$path) {
                return [
                    'success' => false,
                    'message' => 'No scholarship archive file found to restore from.',
                ];
            }

            $content = File::get($path);
            $payload = json_decode($content, true);

            if (!is_array($payload)) {
                return [
                    'success' => false,
                    'message' => 'Archive file content is invalid JSON.',
                ];
            }

            $restoredAttempts = 0;
            $restoredApps = 0;

            if (Schema::hasTable('scholarship_test_attempts') && !empty($payload['scholarship_test_attempts'])) {
                foreach ($payload['scholarship_test_attempts'] as $row) {
                    $rowArr = (array)$row;
                    $id = $rowArr['id'] ?? null;
                    if ($id) {
                        unset($rowArr['id']);
                        DB::table('scholarship_test_attempts')->updateOrInsert(['id' => $id], $rowArr);
                        $restoredAttempts++;
                    }
                }
            }

            if (Schema::hasTable('scholarship_attempts_archive') && !empty($payload['scholarship_attempts_archive'])) {
                foreach ($payload['scholarship_attempts_archive'] as $row) {
                    $rowArr = (array)$row;
                    $id = $rowArr['id'] ?? null;
                    if ($id) {
                        unset($rowArr['id']);
                        DB::table('scholarship_attempts_archive')->updateOrInsert(['id' => $id], $rowArr);
                    }
                }
            }

            if (Schema::hasTable('training_applications') && !empty($payload['training_applications'])) {
                foreach ($payload['training_applications'] as $row) {
                    $rowArr = (array)$row;
                    $id = $rowArr['id'] ?? null;
                    if ($id) {
                        unset($rowArr['id']);
                        DB::table('training_applications')->updateOrInsert(['id' => $id], $rowArr);
                        $restoredApps++;
                    }
                }
            }

            return [
                'success' => true,
                'restored_attempts' => $restoredAttempts,
                'restored_applications' => $restoredApps,
                'message' => "Successfully restored {$restoredAttempts} scholarship attempts and {$restoredApps} applications from archive snapshot.",
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Scholarship restore error: ' . $e->getMessage(),
            ];
        }
    }
}
