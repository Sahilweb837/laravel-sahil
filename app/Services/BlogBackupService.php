<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\BlogSection;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BlogBackupService
{
    /**
     * Directory path where blog backups are stored
     */
    public static function getBackupDirectory(): string
    {
        $dir = storage_path('app/backups/blogs');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Create an automated or manual SQL and JSON backup of all blog tables
     *
     * @param string $trigger 'auto_publish'|'auto_update'|'auto_delete'|'daily_auto'|'manual'
     * @param string|null $note Custom note or blog title
     * @return array
     */
    public static function createBackup(string $trigger = 'manual', ?string $note = null): array
    {
        try {
            $dir = self::getBackupDirectory();
            $timestamp = now()->format('Y-m-d_H-i-s');
            $cleanTrigger = Str::slug($trigger);
            $baseName = "blog_backup_{$timestamp}_{$cleanTrigger}";
            $sqlFilename = "{$baseName}.sql";
            $jsonFilename = "{$baseName}.json";

            $sqlPath = $dir . DIRECTORY_SEPARATOR . $sqlFilename;
            $jsonPath = $dir . DIRECTORY_SEPARATOR . $jsonFilename;

            // 1. Gather all blog data
            $categories   = Schema::hasTable('categories')    ? DB::table('categories')->get()->map(fn($r) => (array)$r)->toArray()    : [];
            $tags         = Schema::hasTable('tags')          ? DB::table('tags')->get()->map(fn($r) => (array)$r)->toArray()          : [];
            $blogs        = Schema::hasTable('blogs')         ? DB::table('blogs')->get()->map(fn($r) => (array)$r)->toArray()         : [];
            $blogSections = Schema::hasTable('blog_sections') ? DB::table('blog_sections')->get()->map(fn($r) => (array)$r)->toArray() : [];
            $blogTags     = Schema::hasTable('blog_tag')      ? DB::table('blog_tag')->get()->map(fn($r) => (array)$r)->toArray()      : [];
            $feedbacks    = Schema::hasTable('seminar_feedback') ? DB::table('seminar_feedback')->get()->map(fn($r) => (array)$r)->toArray() : [];

            $totalBlogs = count($blogs);
            $totalSections = count($blogSections);

            // 2. Generate JSON Snapshot
            $backupData = [
                'metadata' => [
                    'version'          => '2.0',
                    'timestamp'        => now()->toIso8601String(),
                    'formatted_date'   => now()->format('M d, Y h:i A'),
                    'trigger'          => $trigger,
                    'note'             => $note,
                    'total_blogs'      => $totalBlogs,
                    'total_sections'   => $totalSections,
                    'total_categories' => count($categories),
                    'total_tags'       => count($tags),
                    'total_feedbacks'  => count($feedbacks),
                    'php_version'      => PHP_VERSION,
                    'db_driver'        => DB::connection()->getDriverName(),
                ],
                'data' => [
                    'categories'       => $categories,
                    'tags'             => $tags,
                    'blogs'            => $blogs,
                    'blog_sections'    => $blogSections,
                    'blog_tag'         => $blogTags,
                    'seminar_feedback' => $feedbacks,
                ]
            ];

            File::put($jsonPath, json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // 3. Generate SQL Dump File
            $sqlContent = "-- ========================================================\n";
            $sqlContent .= "-- NETCODER BLOG SYSTEM SQL BACKUP\n";
            $sqlContent .= "-- Generated at: " . now()->format('Y-m-d H:i:s') . "\n";
            $sqlContent .= "-- Trigger: {$trigger}\n";
            if ($note) {
                $sqlContent .= "-- Note: " . str_replace("\n", " ", $note) . "\n";
            }
            $sqlContent .= "-- Total Blogs: {$totalBlogs} | Sections: {$totalSections}\n";
            $sqlContent .= "-- ========================================================\n\n";

            // Helper to build SQL insert statements
            $sqlContent .= self::buildTableSql('categories',       $categories);
            $sqlContent .= self::buildTableSql('tags',              $tags);
            $sqlContent .= self::buildTableSql('blogs',             $blogs);
            $sqlContent .= self::buildTableSql('blog_sections',     $blogSections);
            $sqlContent .= self::buildTableSql('blog_tag',          $blogTags);
            $sqlContent .= self::buildTableSql('seminar_feedback',  $feedbacks);

            File::put($sqlPath, $sqlContent);

            return [
                'success'        => true,
                'sql_filename'   => $sqlFilename,
                'json_filename'  => $jsonFilename,
                'total_blogs'    => $totalBlogs,
                'total_sections' => $totalSections,
                'total_feedbacks'=> count($feedbacks),
                'file_size'      => self::formatBytes(filesize($sqlPath)),
                'created_at'     => now()->format('M d, Y h:i A'),
                'message'        => "Backup created! {$totalBlogs} blogs, {$totalSections} sections, " . count($feedbacks) . " feedback records saved."
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Error creating backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if today's automated daily backup exists; if not, create it
     */
    public static function ensureDailyBackup(): void
    {
        try {
            $dir = self::getBackupDirectory();
            $todayPrefix = "blog_backup_" . now()->format('Y-m-d');
            $files = File::files($dir);

            $alreadyDoneToday = false;
            foreach ($files as $file) {
                if (Str::startsWith($file->getFilename(), $todayPrefix)) {
                    $alreadyDoneToday = true;
                    break;
                }
            }

            if (!$alreadyDoneToday && Schema::hasTable('blogs') && DB::table('blogs')->count() > 0) {
                self::createBackup('daily_auto', 'Automated Daily System Backup');
            }
        } catch (\Throwable $e) {}
    }

    /**
     * Restore blogs, sections, categories, and tags from a backup file (SQL or JSON)
     *
     * @param string $filename
     * @return array
     */
    public static function restoreBackup(string $filename): array
    {
        try {
            $dir = self::getBackupDirectory();
            $cleanName = basename($filename);

            // If passed without extension (or base_name), find matching file (prefer JSON, fallback to SQL)
            if (!str_ends_with($cleanName, '.json') && !str_ends_with($cleanName, '.sql')) {
                if (File::exists($dir . DIRECTORY_SEPARATOR . $cleanName . '.json')) {
                    $cleanName .= '.json';
                } elseif (File::exists($dir . DIRECTORY_SEPARATOR . $cleanName . '.sql')) {
                    $cleanName .= '.sql';
                }
            }

            $filePath = $dir . DIRECTORY_SEPARATOR . $cleanName;

            if (!File::exists($filePath)) {
                return ['success' => false, 'message' => "Backup file '{$filename}' not found."];
            }

            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

            if ($extension === 'json') {
                return self::restoreFromJson($filePath);
            } elseif ($extension === 'sql') {
                return self::restoreFromSql($filePath);
            } else {
                return ['success' => false, 'message' => 'Unsupported backup format. Please select a .sql or .json backup file.'];
            }
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Restore failed: ' . $e->getMessage()];
        }
    }

    /**
     * One-click master recovery: Recovers all 6 blogs from the permanent master archive
     * or the latest healthy backup snapshot, guaranteeing blogs are always recoverable.
     */
    public static function recoverAllBlogs(): array
    {
        try {
            $archivePath = database_path('seeders/blogs_archive.json');
            if (File::exists($archivePath)) {
                $content = File::get($archivePath);
                $json = json_decode($content, true);
                if (is_array($json) && !empty($json['blogs'])) {
                    $res = self::restoreFromJsonData($json);
                    if ($res['success']) {
                        try {
                            self::createBackup('recovery', 'One-click full recovery from master archive');
                        } catch (\Throwable $e) {}
                        return [
                            'success' => true,
                            'total_blogs' => $res['total_blogs'],
                            'message' => "Successfully recovered all {$res['total_blogs']} blog articles and sections into the SQL database!"
                        ];
                    }
                }
            }

            // Fallback: search backups for the latest backup with >= 4 blogs
            $backups = self::listBackups();
            foreach ($backups as $b) {
                if (isset($b['total_blogs']) && is_numeric($b['total_blogs']) && (int)$b['total_blogs'] >= 4) {
                    $res = self::restoreBackup($b['filename']);
                    if ($res['success']) {
                        return [
                            'success' => true,
                            'total_blogs' => $res['total_blogs'] ?? (int)$b['total_blogs'],
                            'message' => "Successfully recovered {$res['total_blogs']} blog articles from snapshot '{$b['base_name']}'!"
                        ];
                    }
                }
            }

            return ['success' => false, 'message' => 'No healthy backup archive found to recover blogs.'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Recovery failed: ' . $e->getMessage()];
        }
    }

    /**
     * Get absolute path for a backup file by name or base name
     */
    public static function getBackupFilePath(string $filename): ?string
    {
        $dir = self::getBackupDirectory();
        $clean = basename($filename);
        if (!str_ends_with($clean, '.json') && !str_ends_with($clean, '.sql')) {
            if (File::exists($dir . DIRECTORY_SEPARATOR . $clean . '.sql')) {
                return $dir . DIRECTORY_SEPARATOR . $clean . '.sql';
            } elseif (File::exists($dir . DIRECTORY_SEPARATOR . $clean . '.json')) {
                return $dir . DIRECTORY_SEPARATOR . $clean . '.json';
            }
        }
        $path = $dir . DIRECTORY_SEPARATOR . $clean;
        return File::exists($path) ? $path : null;
    }

    /**
     * Restore from JSON file safely inside a database transaction
     */
    public static function restoreFromJson(string $filePath): array
    {
        $content = File::get($filePath);
        $json = json_decode($content, true);

        if (!is_array($json)) {
            return ['success' => false, 'message' => 'Invalid JSON backup format.'];
        }

        return self::restoreFromJsonData($json);
    }

    /**
     * Restore from decoded JSON data array safely inside a database transaction with column filtering
     */
    public static function restoreFromJsonData(array $json): array
    {
        $data = $json['data'] ?? $json;
        $categories   = $data['categories']    ?? [];
        $tags         = $data['tags']          ?? [];
        $blogs        = $data['blogs']         ?? [];
        $blogSections = $data['blog_sections'] ?? [];
        $blogTag      = $data['blog_tag']      ?? [];
        $feedbacks    = $data['seminar_feedback'] ?? [];

        $catCols  = Schema::hasTable('categories')       ? Schema::getColumnListing('categories')       : [];
        $tagCols  = Schema::hasTable('tags')             ? Schema::getColumnListing('tags')             : [];
        $blogCols = Schema::hasTable('blogs')            ? Schema::getColumnListing('blogs')            : [];
        $secCols  = Schema::hasTable('blog_sections')    ? Schema::getColumnListing('blog_sections')    : [];
        $btCols   = Schema::hasTable('blog_tag')         ? Schema::getColumnListing('blog_tag')         : [];
        $fbCols   = Schema::hasTable('seminar_feedback') ? Schema::getColumnListing('seminar_feedback') : [];

        DB::beginTransaction();
        try {
            self::disableForeignKeys();

            // Clear ONLY blog tables safely without TRUNCATE foreign-key failures — NEVER wipe feedback
            if (Schema::hasTable('blog_sections')) DB::table('blog_sections')->delete();
            if (Schema::hasTable('blog_tag'))      DB::table('blog_tag')->delete();
            if (Schema::hasTable('blogs'))         DB::table('blogs')->delete();

            // Restore Categories (upsert)
            if (!empty($catCols) && !empty($categories)) {
                foreach ($categories as $cat) {
                    $catArr = array_intersect_key((array)$cat, array_flip($catCols));
                    if (isset($catArr['id'])) {
                        DB::table('categories')->updateOrInsert(['id' => $catArr['id']], $catArr);
                    }
                }
            }

            // Restore Tags (upsert)
            if (!empty($tagCols) && !empty($tags)) {
                foreach ($tags as $t) {
                    $tArr = array_intersect_key((array)$t, array_flip($tagCols));
                    if (isset($tArr['id'])) {
                        DB::table('tags')->updateOrInsert(['id' => $tArr['id']], $tArr);
                    }
                }
            }

            // Restore Blogs
            if (!empty($blogCols) && !empty($blogs)) {
                foreach ($blogs as $b) {
                    $bArr = array_intersect_key((array)$b, array_flip($blogCols));
                    DB::table('blogs')->insert($bArr);
                }
            }

            // Restore Blog Sections
            if (!empty($secCols) && !empty($blogSections)) {
                foreach ($blogSections as $sec) {
                    $secArr = array_intersect_key((array)$sec, array_flip($secCols));
                    DB::table('blog_sections')->insert($secArr);
                }
            }

            // Restore Blog Tags Pivot
            if (!empty($btCols) && !empty($blogTag)) {
                foreach ($blogTag as $bt) {
                    $btArr = array_intersect_key((array)$bt, array_flip($btCols));
                    DB::table('blog_tag')->insert($btArr);
                }
            }

            // Restore Feedback — upsert so existing records are never duplicated
            if (!empty($fbCols) && !empty($feedbacks)) {
                foreach ($feedbacks as $fb) {
                    $fbArr = array_intersect_key((array)$fb, array_flip($fbCols));
                    if (isset($fbArr['id'])) {
                        DB::table('seminar_feedback')->updateOrInsert(['id' => $fbArr['id']], $fbArr);
                    }
                }
            }

            self::enableForeignKeys();
            DB::commit();

            // Guarantee feedback is intact even if an old backup (without feedback) was restored
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();
            \App\Services\FeedbackArchiveService::syncArchive();

            $fbCount = Schema::hasTable('seminar_feedback') ? DB::table('seminar_feedback')->count() : 0;

            return [
                'success'        => true,
                'total_blogs'    => count($blogs),
                'total_sections' => count($blogSections),
                'total_feedbacks'=> $fbCount,
                'message'        => "Restored " . count($blogs) . " blogs, " . count($blogSections) . " sections. {$fbCount} feedback records safely preserved!"
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            self::enableForeignKeys();
            return ['success' => false, 'message' => 'Restore failed during DB transaction: ' . $e->getMessage()];
        }
    }

    /**
     * Restore from raw SQL file
     */
    public static function restoreFromSql(string $filePath): array
    {
        $sql = File::get($filePath);
        if (empty(trim($sql))) {
            return ['success' => false, 'message' => 'SQL backup file is empty.'];
        }

        DB::beginTransaction();
        try {
            self::disableForeignKeys();

            // Clear ONLY blog tables safely without TRUNCATE foreign-key failures — feedback is preserved
            if (Schema::hasTable('blog_sections')) DB::table('blog_sections')->delete();
            if (Schema::hasTable('blog_tag'))      DB::table('blog_tag')->delete();
            if (Schema::hasTable('blogs'))         DB::table('blogs')->delete();

            // Parse SQL statements safely handling multiline quotes and comments
            $statements = self::splitSqlStatements($sql);
            $driver = DB::connection()->getDriverName();

            foreach ($statements as $stmt) {
                if (empty($stmt)) continue;

                $stmtFixed = $stmt;
                if ($driver === 'sqlite') {
                    // Fix legacy addslashes escaping (\' -> '')
                    $stmtFixed = preg_replace("/(?<!\\\\)\\\\'/", "''", $stmtFixed);
                    $stmtFixed = str_replace(['\"', "\\\\"], ['"', "\\"], $stmtFixed);
                    if (preg_match('/ON DUPLICATE KEY UPDATE/i', $stmtFixed)) {
                        $stmtFixed = preg_replace('/ON DUPLICATE KEY UPDATE.*$/is', '', $stmtFixed);
                        $stmtFixed = preg_replace('/^INSERT INTO/i', 'INSERT OR REPLACE INTO', $stmtFixed);
                    }
                } elseif ($driver === 'mysql') {
                    if (preg_match('/^INSERT OR REPLACE INTO/i', $stmtFixed)) {
                        $stmtFixed = preg_replace('/^INSERT OR REPLACE INTO/i', 'REPLACE INTO', $stmtFixed);
                    }
                }

                DB::unprepared($stmtFixed);
            }

            self::enableForeignKeys();
            DB::commit();

            // Guarantee feedback is intact
            \App\Services\FeedbackArchiveService::autoRecoverIfEmpty();
            \App\Services\FeedbackArchiveService::syncArchive();

            $restoredCount = DB::table('blogs')->count();
            $fbCount = Schema::hasTable('seminar_feedback') ? DB::table('seminar_feedback')->count() : 0;
            return [
                'success' => true,
                'total_blogs' => $restoredCount,
                'total_feedbacks' => $fbCount,
                'message' => "Successfully restored {$restoredCount} blogs from SQL backup! {$fbCount} feedback records preserved."
            ];
        } catch (\Throwable $e) {
            DB::rollBack();
            self::enableForeignKeys();
            return ['success' => false, 'message' => 'SQL execution error: ' . $e->getMessage()];
        }
    }

    /**
     * Get list of all available backups
     */
    public static function listBackups(): array
    {
        $dir = self::getBackupDirectory();
        $files = File::files($dir);
        $backups = [];

        // Group by base name so SQL and JSON represent one backup entry
        $grouped = [];
        foreach ($files as $file) {
            $name = $file->getFilename();
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['sql', 'json'])) continue;

            $base = preg_replace('/\.(sql|json)$/i', '', $name);
            if (!isset($grouped[$base])) {
                $grouped[$base] = [
                    'base_name' => $base,
                    'sql_file' => null,
                    'json_file' => null,
                    'size_bytes' => 0,
                    'mtime' => $file->getMTime(),
                ];
            }
            if ($ext === 'sql') {
                $grouped[$base]['sql_file'] = $name;
                $grouped[$base]['size_bytes'] += $file->getSize();
            } elseif ($ext === 'json') {
                $grouped[$base]['json_file'] = $name;
                $grouped[$base]['size_bytes'] += $file->getSize();
            }
        }

        // Sort latest first
        uasort($grouped, fn($a, $b) => $b['mtime'] <=> $a['mtime']);

        foreach ($grouped as $b) {
            $primaryFilename = $b['json_file'] ?: $b['sql_file'];
            $meta = self::extractBackupMetadata($dir, $b);

            $backups[] = [
                'base_name' => $b['base_name'],
                'filename' => $primaryFilename,
                'sql_file' => $b['sql_file'],
                'json_file' => $b['json_file'],
                'file_size' => self::formatBytes($b['size_bytes']),
                'mtime' => $b['mtime'],
                'formatted_date' => date('M d, Y h:i A', $b['mtime']),
                'trigger' => $meta['trigger'] ?? 'manual',
                'trigger_label' => self::formatTriggerLabel($meta['trigger'] ?? 'manual'),
                'total_blogs' => $meta['total_blogs'] ?? 'N/A',
                'total_sections' => $meta['total_sections'] ?? 'N/A',
                'note' => $meta['note'] ?? null,
            ];
        }

        return $backups;
    }

    /**
     * Delete backup file(s)
     */
    public static function deleteBackup(string $filename): bool
    {
        $dir = self::getBackupDirectory();
        $base = preg_replace('/\.(sql|json)$/i', '', basename($filename));

        $sqlPath = $dir . DIRECTORY_SEPARATOR . $base . '.sql';
        $jsonPath = $dir . DIRECTORY_SEPARATOR . $base . '.json';

        $deleted = false;
        if (File::exists($sqlPath)) {
            File::delete($sqlPath);
            $deleted = true;
        }
        if (File::exists($jsonPath)) {
            File::delete($jsonPath);
            $deleted = true;
        }

        return $deleted;
    }

    /**
     * Helper: Disable DB foreign keys
     */
    private static function disableForeignKeys(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }
    }

    /**
     * Helper: Enable DB foreign keys
     */
    private static function enableForeignKeys(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }

    /**
     * Helper: Build table INSERT statements in SQL format
     */
    private static function buildTableSql(string $tableName, array $rows): string
    {
        if (empty($rows)) {
            return "-- Table {$tableName}: (0 rows)\n\n";
        }

        $sql = "-- Table: {$tableName} (" . count($rows) . " rows)\n";
        $driver = DB::connection()->getDriverName();

        foreach ($rows as $row) {
            $cols = array_keys($row);
            $escapedCols = array_map(fn($c) => "`{$c}`", $cols);
            $escapedVals = array_map(function ($val) {
                if (is_null($val)) return 'NULL';
                if (is_numeric($val) && !is_string($val)) return $val;
                // Standard ANSI SQL quote escaping (doubling single quotes) is universal across SQLite, MySQL, and PostgreSQL
                return "'" . str_replace("'", "''", (string)$val) . "'";
            }, array_values($row));

            if ($driver === 'mysql') {
                $updates = array_map(fn($c) => "`{$c}`=VALUES(`{$c}`)", $cols);
                $sql .= "INSERT INTO `{$tableName}` (" . implode(', ', $escapedCols) . ") VALUES (" . implode(', ', $escapedVals) . ") ON DUPLICATE KEY UPDATE " . implode(', ', $updates) . ";\n";
            } elseif ($driver === 'sqlite') {
                $sql .= "INSERT OR REPLACE INTO `{$tableName}` (" . implode(', ', $escapedCols) . ") VALUES (" . implode(', ', $escapedVals) . ");\n";
            } else {
                $sql .= "INSERT INTO `{$tableName}` (" . implode(', ', $escapedCols) . ") VALUES (" . implode(', ', $escapedVals) . ");\n";
            }
        }
        $sql .= "\n";
        return $sql;
    }

    /**
     * Helper: Parse SQL into individual statements safely handling multiline strings and quotes
     */
    public static function splitSqlStatements(string $sql): array
    {
        $statements = [];
        $current = '';
        $len = strlen($sql);
        $inString = false;
        $stringChar = '';
        $escaped = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];

            if ($inString) {
                $current .= $ch;
                if ($escaped) {
                    $escaped = false;
                } elseif ($ch === '\\') {
                    $escaped = true;
                } elseif ($ch === $stringChar) {
                    // Check for double quote escape ('' or "")
                    if ($i + 1 < $len && $sql[$i + 1] === $stringChar) {
                        $current .= $sql[$i + 1];
                        $i++;
                    } else {
                        $inString = false;
                    }
                }
            } else {
                // Line comment
                if ($ch === '-' && $i + 1 < $len && $sql[$i + 1] === '-') {
                    while ($i < $len && $sql[$i] !== "\n") {
                        $i++;
                    }
                    continue;
                }
                if ($ch === "'" || $ch === '"') {
                    $inString = true;
                    $stringChar = $ch;
                    $current .= $ch;
                } elseif ($ch === ';') {
                    $trimmed = trim($current);
                    if (!empty($trimmed)) {
                        $statements[] = $trimmed;
                    }
                    $current = '';
                } else {
                    $current .= $ch;
                }
            }
        }

        $trimmed = trim($current);
        if (!empty($trimmed)) {
            $statements[] = $trimmed;
        }

        return $statements;
    }

    /**
     * Helper: Extract metadata from JSON partner file if available
     */
    private static function extractBackupMetadata(string $dir, array $group): array
    {
        if (!empty($group['json_file'])) {
            $jsonPath = $dir . DIRECTORY_SEPARATOR . $group['json_file'];
            if (File::exists($jsonPath)) {
                try {
                    $json = json_decode(File::get($jsonPath), true);
                    return $json['metadata'] ?? [];
                } catch (\Throwable $e) {}
            }
        }

        // Infer from base name
        $parts = explode('_', $group['base_name']);
        $trigger = end($parts) ?: 'manual';
        return [
            'trigger' => $trigger,
            'total_blogs' => '?',
            'total_sections' => '?'
        ];
    }

    /**
     * Helper: Friendly Trigger Label
     */
    public static function formatTriggerLabel(string $trigger): string
    {
        return match ($trigger) {
            'auto_publish' => 'Auto (Blog Publish)',
            'auto_update'  => 'Auto (Blog Edit)',
            'auto_delete'  => 'Auto (Blog Delete)',
            'daily_auto'   => 'Daily Auto Backup',
            'manual'       => 'Manual Snapshot',
            default        => ucwords(str_replace('_', ' ', $trigger))
        };
    }

    /**
     * Helper: Format bytes to human readable size
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
