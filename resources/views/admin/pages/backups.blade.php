{{-- ============================================================
     BACKUPS PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-color);"></i> Blog Backups & Restore</h2>
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <button type="button" class="btn-publish" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-color: #059669; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);" onclick="recoverAllBlogs(this)" title="Instantly restore all 6 articles from the master archive">
                <i class="fa-solid fa-wand-magic-sparkles"></i> One-Click Recover All Blogs
            </button>
            <button type="button" class="btn-action-top" onclick="openUploadBackupModal()"><i class="fa-solid fa-upload"></i> Upload Backup</button>
            <button type="button" class="btn-publish" onclick="openCreateBackupModal()"><i class="fa-solid fa-plus"></i> Create Backup</button>
        </div>
    </div>
    
    <div class="blogs-table-card">
        <div class="crud-toolbar">
            <div style="position: relative; flex: 1; min-width: 200px; max-width: 340px;">
                <i class="fa-solid fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #64748b; pointer-events: none;"></i>
                <input type="text" id="backupSearch" class="crud-search" placeholder="Search backups..." onkeyup="filterBackups()">
            </div>
        </div>
        
        <div id="backupsTableBody">
            @forelse($backups as $backup)
                <div class="blog-row-item" data-backup='@json($backup)'>
                    <div style="display: flex; align-items: center; gap: 12px; flex: 1; min-width: 300px;">
                        <div style="width: 50px; height: 50px; border-radius: 10px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1.2rem;">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 0.92rem; color: var(--text-main);">{{ $backup['base_name'] }}</div>
                            <div style="font-size: 0.78rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span><i class="fa-solid fa-calendar"></i> {{ $backup['formatted_date'] }}</span>
                                <span><i class="fa-solid fa-tag"></i> {{ $backup['trigger_label'] }}</span>
                                <span><i class="fa-solid fa-hdd"></i> {{ $backup['file_size'] }}</span>
                                @if($backup['note'])
                                    <span><i class="fa-solid fa-note-sticky"></i> {{ Str::limit($backup['note'], 30) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        @if($backup['total_blogs'] !== 'N/A' && (int)$backup['total_blogs'] === 6)
                            <span class="badge-views" style="background: #dcfce7; color: #166534; font-weight: 700;"><i class="fa-solid fa-check"></i> Complete (6 blogs)</span>
                        @elseif($backup['total_blogs'] !== 'N/A' && (int)$backup['total_blogs'] === 0)
                            <span class="badge-views" style="background: #fee2e2; color: #991b1b;"><i class="fa-solid fa-triangle-exclamation"></i> 0 blogs</span>
                        @elseif($backup['total_blogs'] !== 'N/A')
                            <span class="badge-views"><i class="fa-solid fa-square-rss"></i> {{ $backup['total_blogs'] }} blogs</span>
                        @endif
                        @if($backup['total_sections'] !== 'N/A')
                            <span class="badge-views" style="background: #e0e7ff; color: #3730a3;"><i class="fa-solid fa-layer-group"></i> {{ $backup['total_sections'] }} sections</span>
                        @endif
                        <span class="badge-views" style="background: #fef3c7; color: #92400e;"><i class="fa-solid fa-comment-dots"></i> {{ $backup['total_feedbacks'] ?? 0 }} feedbacks</span>
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ url('/admin/blog/backup/download') }}?file={{ urlencode($backup['filename']) }}" class="tb-btn" title="Download"><i class="fa-solid fa-download"></i></a>
                            <button type="button" class="tb-btn" onclick="restoreBackup('{{ $backup['filename'] }}', this, {{ is_numeric($backup['total_blogs']) ? $backup['total_blogs'] : -1 }})" title="Restore"><i class="fa-solid fa-rotate-left"></i></button>
                            <button type="button" class="tb-btn" onclick="deleteBackup('{{ $backup['filename'] }}', this)" title="Delete" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 60px 20px; text-align: center; color: var(--text-muted);">
                    <i class="fa-solid fa-clock-rotate-left fa-3x" style="margin-bottom: 16px; opacity: 0.3;"></i>
                    <p style="font-size: 1rem;">No backups available</p>
                    <p style="font-size: 0.85rem; margin-top: 8px;">Create your first backup or upload an existing one</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function filterBackups() {
        const search = document.getElementById('backupSearch').value.toLowerCase();
        const rows = document.querySelectorAll('#backupsTableBody .blog-row-item');
        
        rows.forEach(row => {
            const name = row.querySelector('div[style*="font-weight: 600"]')?.textContent?.toLowerCase() || '';
            const meta = row.querySelector('div[style*="font-size: 0.78rem"]')?.textContent?.toLowerCase() || '';
            const matches = name.includes(search) || meta.includes(search);
            row.style.display = matches ? 'flex' : 'none';
        });
    }
</script>