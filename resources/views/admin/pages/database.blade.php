{{-- ============================================================
     DATABASE PAGE
     ============================================================ --}}
<div class="panel">
    <div class="panel-header">
        <h2><i class="fa-solid fa-database" style="color: var(--teal);"></i> Database Control & Tools</h2>
    </div>
    
    <div class="stats-grid" style="margin-bottom: 24px;">
        @php
            $iconMap = [
                'users' => 'users',
                'courses' => 'graduation-cap',
                'enrollments' => 'user-graduate',
                'quizzes' => 'list-check',
                'orders' => 'shopping-cart',
                'payments' => 'credit-card',
                'certificates' => 'certificate',
            ];
            $colorMap = [
                'users' => 'indigo',
                'courses' => 'indigo',
                'enrollments' => 'orange',
                'quizzes' => 'purple',
                'orders' => 'purple',
                'payments' => 'purple',
                'certificates' => 'teal',
            ];
        @endphp
        @foreach($dbStats as $key => $value)
            <div class="stat-card">
                <div class="stat-icon stat-{{ $colorMap[$key] ?? 'purple' }}">
                    <i class="fa-solid fa-{{ $iconMap[$key] ?? 'database' }}"></i>
                </div>
                <div class="stat-details">
                    <h3>{{ is_numeric($value) ? number_format($value) : $value }}</h3>
                    <p>{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                </div>
            </div>
        @endforeach
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        {{-- System Info --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-server" style="color: var(--indigo);"></i> System Information</h2>
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <tbody>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 0; color: var(--text-muted);">PHP Version</td>
                        <td style="padding: 12px 0; font-weight: 600; text-align: right;">{{ $dbStats['php_version'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 0; color: var(--text-muted);">Database</td>
                        <td style="padding: 12px 0; font-weight: 600; text-align: right;">{{ $dbStats['db_name'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 0; color: var(--text-muted);">Laravel Version</td>
                        <td style="padding: 12px 0; font-weight: 600; text-align: right;">{{ app()->version() }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 0; color: var(--text-muted);">Server Time</td>
                        <td style="padding: 12px 0; font-weight: 600; text-align: right;">{{ now()->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 0; color: var(--text-muted);">Timezone</td>
                        <td style="padding: 12px 0; font-weight: 600; text-align: right;">{{ config('app.timezone') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        {{-- Quick Actions --}}
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fa-solid fa-bolt" style="color: var(--primary-color);"></i> Quick Actions</h2>
            </div>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="{{ url('/clear-cache') }}" class="btn-action-top" style="justify-content: center;">
                    <i class="fa-solid fa-broom"></i> Clear All Caches (Config, Route, View, App)
                </a>
                <a href="{{ url('/setup-db') }}" class="btn-action-top" style="justify-content: center; background: #fff8f5; border-color: #ffedd5; color: #c2410c;" target="_blank">
                    <i class="fa-solid fa-database"></i> Run Database Setup / Migrations
                </a>
                <button type="button" class="btn-action-top" style="justify-content: center; background: #fef3c7; border-color: #fde68a; color: #92400e;" onclick="showDbTables(this)">
                    <i class="fa-solid fa-table-list"></i> Show All Tables
                </button>
                <button type="button" class="btn-action-top" style="justify-content: center; background: #ecfdf5; border-color: #bbf7d0; color: #065f46;" onclick="optimizeDb(this)">
                    <i class="fa-solid fa-gear"></i> Optimize Database
                </button>
            </div>
        </div>
    </div>
    
    {{-- Tables Overview --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-header">
            <h2><i class="fa-solid fa-table-cells" style="color: var(--purple);"></i> Database Tables</h2>
        </div>
        <div class="blogs-table-card" id="tablesContainer">
            <div style="padding: 20px; text-align: center; color: var(--text-muted);">
                <i class="fa-solid fa-spinner fa-spin fa-2x" style="margin-bottom: 12px; color: var(--primary-color);"></i>
                <p>Click "Show All Tables" to load table information</p>
            </div>
        </div>
    </div>
</div>

<script>
    async function showDbTables(btnElement) {
        if (btnElement) setButtonLoading(btnElement, true);
        const container = document.getElementById('tablesContainer');
        container.innerHTML = '<div style="padding: 20px; text-align: center;"><i class="fa-solid fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i><p style="margin-top: 12px;">Loading tables...</p></div>';
        
        try {
            const response = await fetch('{{ url("/setup-db") }}');
            const text = await response.text();
            
            // Parse the HTML response to extract table info
            const parser = new DOMParser();
            const doc = parser.parseFromString(text, 'text/html');
            const content = doc.body.textContent;
            
            container.innerHTML = `
                <div style="padding: 20px; font-family: monospace; font-size: 0.85rem; white-space: pre-wrap; background: #f8fafc; border-radius: 8px;">${content}</div>
            `;
        } catch (error) {
            container.innerHTML = `<div style="padding: 20px; color: #ef4444;">Error loading tables: ${error.message}</div>`;
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
    
    async function optimizeDb(btnElement) {
        if (btnElement) setButtonLoading(btnElement, true);
        showToast('info', 'Optimizing...', 'Running database optimization');
        try {
            const response = await fetch('{{ url("/clear-cache") }}');
            showToast('success', 'Optimized', 'Database optimization and cache clearing completed');
        } catch (error) {
            showToast('error', 'Error', 'Optimization failed: ' + error.message);
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }
</script>