<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\BlogSection;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class BlogArchiveService
{
    /**
     * Primary Git-tracked archive path in database/seeders.
     * Persists across all deployments, server restarts, and database resets.
     */
    public static function getPrimaryArchivePath(): string
    {
        return database_path('seeders/blogs_archive.json');
    }

    /**
     * Secondary fallback archive in storage directory.
     */
    public static function getStorageArchivePath(): string
    {
        $dir = storage_path('app/backups/blogs');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        return $dir . DIRECTORY_SEPARATOR . 'blogs_master_archive.json';
    }

    /**
     * Synchronize all current database blog tables to the permanent Git-tracked archive.
     * Safety check: Never overwrites a populated archive if DB has 0 rows.
     */
    public static function syncArchive(): array
    {
        try {
            if (!Schema::hasTable('blogs')) {
                return ['success' => false, 'message' => 'Table blogs does not exist.'];
            }

            $blogs = DB::table('blogs')->orderBy('id', 'asc')->get()->map(fn($r) => (array)$r)->toArray();
            $blogCount = count($blogs);

            // Safety guard: if DB is empty, never erase an existing non-empty archive file
            if ($blogCount === 0) {
                return self::restoreArchive();
            }

            $categories   = Schema::hasTable('categories')    ? DB::table('categories')->orderBy('id', 'asc')->get()->map(fn($r) => (array)$r)->toArray()    : [];
            $tags         = Schema::hasTable('tags')          ? DB::table('tags')->orderBy('id', 'asc')->get()->map(fn($r) => (array)$r)->toArray()          : [];
            $blogSections = Schema::hasTable('blog_sections') ? DB::table('blog_sections')->orderBy('id', 'asc')->get()->map(fn($r) => (array)$r)->toArray() : [];
            $blogTags     = Schema::hasTable('blog_tag')      ? DB::table('blog_tag')->get()->map(fn($r) => (array)$r)->toArray()                              : [];

            $archiveData = [
                '_comment'       => 'Permanent Netcoder Blog Archive. Automatically managed. Do NOT delete.',
                'last_synced'    => now()->toIso8601String(),
                'total_blogs'    => $blogCount,
                'total_sections' => count($blogSections),
                'categories'     => $categories,
                'tags'           => $tags,
                'blogs'          => $blogs,
                'blog_sections'  => $blogSections,
                'blog_tag'       => $blogTags,
            ];

            $jsonData = json_encode($archiveData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

            // Write to database/seeders (Git-tracked)
            File::put(self::getPrimaryArchivePath(), $jsonData);

            // Write to storage/app (local backup)
            File::put(self::getStorageArchivePath(), $jsonData);

            // Keep public/sitemap.xml synchronized with published blogs
            if (class_exists(\App\Http\Controllers\SitemapController::class)) {
                \App\Http\Controllers\SitemapController::syncStaticFile();
            }

            return [
                'success' => true,
                'count'   => $blogCount,
                'message' => "Successfully synced {$blogCount} blogs to permanent Git archive."
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Blog sync error: ' . $e->getMessage()];
        }
    }

    /**
     * Restore blogs from the permanent archive into the database table.
     * Uses updateOrInsert on unique slugs so existing data is updated, not duplicated.
     */
    public static function restoreArchive(): array
    {
        try {
            self::ensureTablesExist();

            $filePath = null;
            if (File::exists(self::getPrimaryArchivePath())) {
                $filePath = self::getPrimaryArchivePath();
            } elseif (File::exists(self::getStorageArchivePath())) {
                $filePath = self::getStorageArchivePath();
            }

            if (!$filePath) {
                return ['success' => false, 'message' => 'No blog archive file found.'];
            }

            $raw = File::get($filePath);
            $json = json_decode($raw, true);

            $data = $json['data'] ?? $json;
            $blogs        = $data['blogs']         ?? [];
            $categories   = $data['categories']    ?? [];
            $tags         = $data['tags']          ?? [];
            $blogSections = $data['blog_sections'] ?? [];
            $blogTags     = $data['blog_tag']      ?? [];

            if (empty($blogs)) {
                return ['success' => false, 'message' => 'Blog archive contains no blogs.'];
            }

            $catCols  = Schema::hasTable('categories')    ? Schema::getColumnListing('categories')    : [];
            $tagCols  = Schema::hasTable('tags')          ? Schema::getColumnListing('tags')          : [];
            $blogCols = Schema::hasTable('blogs')         ? Schema::getColumnListing('blogs')         : [];
            $secCols  = Schema::hasTable('blog_sections') ? Schema::getColumnListing('blog_sections') : [];
            $btCols   = Schema::hasTable('blog_tag')      ? Schema::getColumnListing('blog_tag')      : [];

            self::disableForeignKeys();

            // 1. Restore Categories
            if (!empty($catCols) && !empty($categories)) {
                foreach ($categories as $cat) {
                    $catArr = array_intersect_key((array)$cat, array_flip($catCols));
                    if (!empty($catArr['slug'])) {
                        DB::table('categories')->updateOrInsert(['slug' => $catArr['slug']], $catArr);
                    }
                }
            }

            // 2. Restore Tags
            if (!empty($tagCols) && !empty($tags)) {
                foreach ($tags as $t) {
                    $tArr = array_intersect_key((array)$t, array_flip($tagCols));
                    if (!empty($tArr['slug'])) {
                        DB::table('tags')->updateOrInsert(['slug' => $tArr['slug']], $tArr);
                    }
                }
            }

            // 3. Restore Blogs (upsert by slug to avoid duplicates)
            $restoredCount = 0;
            if (!empty($blogCols) && !empty($blogs)) {
                foreach ($blogs as $b) {
                    $bArr = array_intersect_key((array)$b, array_flip($blogCols));
                    $slug = $bArr['slug'] ?? ('post-' . ($bArr['id'] ?? time()));
                    $bArr['slug'] = $slug;
                    $bArr['created_at'] = $bArr['created_at'] ?? now();
                    $bArr['updated_at'] = $bArr['updated_at'] ?? now();

                    if (!empty($bArr['id'])) {
                        DB::table('blogs')->updateOrInsert(['id' => $bArr['id']], $bArr);
                    } else {
                        DB::table('blogs')->updateOrInsert(['slug' => $slug], $bArr);
                    }
                    $restoredCount++;
                }
            }

            // 4. Restore Blog Sections
            if (!empty($secCols) && !empty($blogSections)) {
                foreach ($blogSections as $sec) {
                    $secArr = array_intersect_key((array)$sec, array_flip($secCols));
                    if (!empty($secArr['id'])) {
                        DB::table('blog_sections')->updateOrInsert(['id' => $secArr['id']], $secArr);
                    }
                }
            }

            // 5. Restore Blog Tags
            if (!empty($btCols) && !empty($blogTags)) {
                foreach ($blogTags as $bt) {
                    $btArr = array_intersect_key((array)$bt, array_flip($btCols));
                    if (!empty($btArr['blog_id']) && !empty($btArr['tag_id'])) {
                        DB::table('blog_tag')->updateOrInsert([
                            'blog_id' => $btArr['blog_id'],
                            'tag_id'  => $btArr['tag_id'],
                        ], $btArr);
                    }
                }
            }

            self::enableForeignKeys();

            return [
                'success' => true,
                'count'   => $restoredCount,
                'message' => "Successfully restored {$restoredCount} blogs from permanent archive!"
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Blog restore error: ' . $e->getMessage()];
        }
    }

    /**
     * Auto-recover: If the blogs table is empty or missing rows, restore automatically!
     * Called on application boot and admin dashboard access.
     */
    public static function autoRecoverIfEmpty(): void
    {
        try {
            self::ensureTablesExist();
            $count = DB::table('blogs')->count();
            if ($count === 0) {
                self::restoreArchive();
            } else {
                // If blogs exist but archive doesn't, ensure archive is written
                if (!File::exists(self::getPrimaryArchivePath())) {
                    self::syncArchive();
                }
            }
        } catch (\Throwable $e) {}
    }

    /**
     * Ensure blog database tables exist before operations.
     */
    public static function ensureTablesExist(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('status', 50)->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tags')) {
            Schema::create('tags', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('excerpt')->nullable();
                $table->longText('main_content')->nullable();
                $table->string('main_image')->nullable();
                $table->string('author')->default('Netcoder Team');
                $table->unsignedBigInteger('category_id')->nullable();
                $table->string('category')->nullable();
                $table->string('tags')->nullable();
                $table->string('status', 50)->default('published');
                $table->unsignedBigInteger('views')->default(0);
                $table->integer('reading_time')->default(5);
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('og_image')->nullable();
                $table->date('date_posted')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_sections')) {
            Schema::create('blog_sections', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->string('heading')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->string('image_caption')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_tag')) {
            Schema::create('blog_tag', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('blog_id');
                $table->unsignedBigInteger('tag_id');
                $table->timestamps();
            });
        }
    }

    /**
     * Disable foreign key constraints safely across drivers.
     */
    protected static function disableForeignKeys(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }
    }

    /**
     * Enable foreign key constraints safely across drivers.
     */
    protected static function enableForeignKeys(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }
    }
}
