const fs = require('fs');

let ctrl = fs.readFileSync('app/Http/Controllers/AdminBlogController.php', 'utf8');

const codeToAdd = `
    public function bulkDelete(Request $request)
    {
        try {
            if ($request->has('delete_all') && $request->delete_all == 1) {
                DB::transaction(function () {
                    BlogSection::truncate();
                    if (Schema::hasTable('blog_tag')) { DB::table('blog_tag')->truncate(); }
                    Blog::truncate();
                });
                try { BlogBackupService::createBackup('auto_delete', 'All Blogs Wiped'); } catch (\Throwable $e) {}
                return redirect('/admin/dashboard')->with('success', 'All blogs have been successfully deleted.');
            }

            $ids = $request->input('ids');
            if (!empty($ids) && is_array($ids)) {
                DB::transaction(function () use ($ids) {
                    BlogSection::whereIn('blog_id', $ids)->delete();
                    if (Schema::hasTable('blog_tag')) { DB::table('blog_tag')->whereIn('blog_id', $ids)->delete(); }
                    Blog::whereIn('id', $ids)->delete();
                });
                try { BlogBackupService::createBackup('auto_delete', 'Bulk Blogs Deleted'); } catch (\Throwable $e) {}
                return redirect('/admin/dashboard')->with('success', count($ids) . ' blogs successfully deleted.');
            }

            return redirect('/admin/dashboard')->with('error', 'No blogs were selected for deletion.');
        } catch (\Throwable $e) {
            return redirect('/admin/dashboard')->with('error', 'Error during bulk deletion: ' . $e->getMessage());
        }
    }
`;

if (!ctrl.includes('function bulkDelete')) {
    ctrl = ctrl.replace('    public function destroySection($id)', codeToAdd + '    public function destroySection($id)');
    fs.writeFileSync('app/Http/Controllers/AdminBlogController.php', ctrl, 'utf8');
    console.log('Added bulkDelete method');
} else {
    console.log('bulkDelete already exists');
}
