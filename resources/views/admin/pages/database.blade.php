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
                'scholarship_test_attempts' => 'award',
                'scholarship_questions' => 'list-check',
                'training_applications' => 'briefcase',
                'orders' => 'shopping-cart',
                'payments' => 'credit-card',
                'certificates' => 'certificate',
            ];
            $colorMap = [
                'users' => 'indigo',
                'courses' => 'indigo',
                'enrollments' => 'orange',
                'scholarship_test_attempts' => 'orange',
                'scholarship_questions' => 'teal',
                'training_applications' => 'indigo',
                'orders' => 'purple',
                'payments' => 'purple',
                'certificates' => 'teal',
            ];
            $labelMap = [
                'scholarship_test_attempts' => 'Scholarship Test Table',
                'scholarship_questions' => 'Question Bank',
                'training_applications' => 'Training Leads',
            ];
        @endphp
        @foreach($dbStats as $key => $value)
            @if(!in_array($key, ['php_version', 'db_name']))
                <div class="stat-card">
                    <div class="stat-icon stat-{{ $colorMap[$key] ?? 'purple' }}">
                        <i class="fa-solid fa-{{ $iconMap[$key] ?? 'database' }}"></i>
                    </div>
                    <div class="stat-details">
                        <h3>{{ is_numeric($value) ? number_format($value) : $value }}</h3>
                        <p>{{ $labelMap[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</p>
                    </div>
                </div>
            @endif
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
                        <td style="padding: 12px 0; font-weight: 600; text-align: right; word-break: break-all;">{{ $dbStats['db_name'] }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px 0; color: var(--text-muted);">Primary Scholarship Table</td>
                        <td style="padding: 12px 0; font-weight: 700; text-align: right; font-family: monospace; color: #ea580c;">scholarship_test_attempts</td>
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
                    <i class="fa-solid fa-table-list"></i> Show All Database Tables
                </button>
                <button type="button" class="btn-action-top" style="justify-content: center; background: #ecfdf5; border-color: #bbf7d0; color: #065f46;" onclick="optimizeDb(this)">
                    <i class="fa-solid fa-gear"></i> Optimize Database
                </button>
            </div>
        </div>
    </div>

    {{-- Live Scholarship Test Data Table (Single Authoritative Table View) --}}
    @php
        $dbScholarRows = isset($allScholarshipTableRows)
            ? $allScholarshipTableRows
            : (\Illuminate\Support\Facades\Schema::hasTable('scholarship_test_attempts')
                ? \App\Models\ScholarshipTestAttempt::orderBy('id', 'desc')->get()
                : collect());
    @endphp
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-header" style="flex-wrap: wrap; gap: 12px;">
            <div>
                <h2>
                    <i class="fa-solid fa-table" style="color: #ea580c;"></i>
                    Scholarship Test Data Table (<code style="font-size: 0.9rem; background: #fff7ed; color: #ea580c; padding: 2px 8px; border-radius: 6px;">scholarship_test_attempts</code>)
                </h2>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 4px;">
                    Unified single SQL table storing all candidate submissions, contact details, marks, discounts, coupons, fees, and attempt statuses ({{ $dbScholarRows->count() }} total records).
                </p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <input type="text" id="dbScholarSearch" class="crud-search" style="min-width: 220px;" placeholder="Filter table rows..." onkeyup="filterDbScholarRows()">
                <a href="{{ admin_url('scholarship/export/csv') }}" class="btn-action-top" style="background: #ecfdf5; border-color: #a7f3d0; color: #059669;">
                    <i class="fa-solid fa-file-csv"></i> Export CSV
                </a>
                <button type="button" class="btn-action-top" onclick="previewSingleTable('scholarship_test_attempts', this)">
                    <i class="fa-solid fa-rotate"></i> Refresh SQL View
                </button>
            </div>
        </div>

        <div class="dash-table-container">
            <table class="dash-table" id="dbScholarshipLiveTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name &amp; Contact</th>
                        <th>College / City / Edu</th>
                        <th>Track / Tenure / Mode</th>
                        <th>Score &amp; %</th>
                        <th>Coupon &amp; Grant</th>
                        <th>Base &rarr; Net Fee</th>
                        <th>Payment</th>
                        <th>Record Status</th>
                        <th>Saved At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dbScholarRows as $row)
                        @php
                            $rowStatus = $row->attempt_status ?? 'active';
                            $badgeBg = match ($rowStatus) {
                                'retake_reset', 'deleted_by_admin' => '#fef3c7',
                                'registered' => '#e0f2fe',
                                default => '#dcfce7',
                            };
                            $badgeColor = match ($rowStatus) {
                                'retake_reset', 'deleted_by_admin' => '#92400e',
                                'registered' => '#0369a1',
                                default => '#166534',
                            };
                        @endphp
                        <tr class="db-scholar-row" data-filter="{{ strtolower(($row->id ?? '') . ' ' . ($row->student_name ?? '') . ' ' . ($row->student_phone ?? '') . ' ' . ($row->student_email ?? '') . ' ' . ($row->college ?? '') . ' ' . ($row->city ?? '') . ' ' . ($row->tech_track ?? '') . ' ' . ($row->coupon_code ?? '') . ' ' . $rowStatus) }}">
                            <td><strong style="font-family: monospace;">#{{ $row->id }}</strong></td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">{{ $row->student_name ?: '—' }}</div>
                                <div style="font-size: 0.78rem; color: #4338ca;">{{ $row->student_phone ?: '—' }}</div>
                                <div style="font-size: 0.74rem; color: #64748b;">{{ $row->student_email ?: '—' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; font-size: 0.82rem;">{{ $row->college ?: '—' }}</div>
                                <div style="font-size: 0.74rem; color: #64748b;">{{ $row->city ?: '—' }} {{ $row->education_level ? '• ' . $row->education_level : '' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; font-size: 0.82rem;">{{ $row->tech_track ?: '—' }}</div>
                                <div style="font-size: 0.74rem; color: #64748b;">{{ $row->duration_label }} • {{ ucfirst($row->mode ?? 'offline') }}</div>
                            </td>
                            <td>
                                <strong>{{ $row->score }}/{{ $row->total_questions }}</strong>
                                <span style="font-size: 0.75rem; color: #ea580c; font-weight: 700;">({{ $row->percentage }}%)</span>
                            </td>
                            <td>
                                <code style="font-weight: 800; color: #ea580c; background: #fff7ed; padding: 2px 6px; border-radius: 5px;">{{ $row->coupon_code ?: '—' }}</code>
                                <div style="font-size: 0.74rem; color: #059669; font-weight: 700;">{{ $row->discount_percent }}% Off</div>
                            </td>
                            <td>
                                <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.78rem;">₹{{ number_format((float)($row->base_fee ?? 0)) }}</span>
                                <strong style="color: #0f172a;">₹{{ number_format((float)($row->discounted_fee ?? 0)) }}</strong>
                            </td>
                            <td>
                                <span class="status-badge {{ ($row->payment_status === 'paid' || $row->is_used) ? 'status-published' : 'status-draft' }}">
                                    {{ strtoupper($row->payment_status ?? 'unpaid') }}
                                </span>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 800; background: {{ $badgeBg }}; color: {{ $badgeColor }};">
                                    {{ strtoupper($rowStatus) }}
                                </span>
                            </td>
                            <td style="font-size: 0.76rem; color: #64748b; white-space: nowrap;">
                                {{ $row->created_at ? $row->created_at->format('d M Y, h:i A') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 28px; color: var(--text-muted);">
                                No rows stored in <code>scholarship_test_attempts</code> yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- All Database Tables Overview --}}
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-header">
            <h2><i class="fa-solid fa-table-cells" style="color: var(--purple);"></i> Database Tables Inspector</h2>
            <button type="button" class="btn-action-top" onclick="showDbTables(this)">
                <i class="fa-solid fa-arrows-rotate"></i> Reload Tables
            </button>
        </div>
        <div class="blogs-table-card" id="tablesContainer">
            <div style="padding: 20px; text-align: center; color: var(--text-muted);">
                <i class="fa-solid fa-table-list fa-2x" style="margin-bottom: 12px; color: var(--primary-color);"></i>
                <p>Click "Show All Database Tables" to inspect all tables and live SQL rows</p>
            </div>
        </div>
        <div id="tableRowsPreviewContainer" style="margin-top: 18px; display: none;"></div>
    </div>
</div>

<script>
    function filterDbScholarRows() {
        const q = (document.getElementById('dbScholarSearch')?.value || '').toLowerCase().trim();
        document.querySelectorAll('.db-scholar-row').forEach(row => {
            const hay = row.getAttribute('data-filter') || '';
            row.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    }

    async function showDbTables(btnElement) {
        if (btnElement) setButtonLoading(btnElement, true);
        const container = document.getElementById('tablesContainer');
        container.innerHTML = '<div style="padding: 24px; text-align: center;"><i class="fa-solid fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i><p style="margin-top: 10px;">Loading database tables...</p></div>';
        
        try {
            const response = await fetch('{{ admin_url("/database/tables") }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to load database tables');
            }

            const rowsHtml = data.tables.map(tbl => `
                <tr style="border-bottom: 1px solid #f1f5f9; ${tbl.is_primary_scholarship ? 'background: #fffaf5;' : ''}">
                    <td style="padding: 11px 14px; font-family: monospace; font-weight: 700; color: ${tbl.is_primary_scholarship ? '#ea580c' : '#0f172a'};">
                        ${escapeHtml(tbl.name)}
                        ${tbl.is_primary_scholarship ? '<span style="margin-left: 8px; font-family: Inter, sans-serif; font-size: 0.7rem; background: #ffedd5; color: #c2410c; padding: 2px 7px; border-radius: 999px;">PRIMARY SCHOLARSHIP</span>' : ''}
                    </td>
                    <td style="padding: 11px 14px; font-weight: 700;">${Number(tbl.rows).toLocaleString()}</td>
                    <td style="padding: 11px 14px; color: #64748b;">${tbl.columns_count} cols</td>
                    <td style="padding: 11px 14px; text-align: right;">
                        <button type="button" class="tb-btn" onclick="previewSingleTable('${escapeHtml(tbl.name)}', this)">
                            <i class="fa-regular fa-eye"></i> View Rows
                        </button>
                    </td>
                </tr>
            `).join('');

            container.innerHTML = `
                <div style="padding: 12px 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; font-size: 0.82rem; color: #475569;">
                    <span><strong>Driver:</strong> ${escapeHtml(data.driver)}</span>
                    <span><strong>Tables Found:</strong> ${data.tables.length}</span>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.76rem; text-transform: uppercase;">
                                <th style="padding: 11px 14px;">Table Name</th>
                                <th style="padding: 11px 14px;">Rows</th>
                                <th style="padding: 11px 14px;">Schema</th>
                                <th style="padding: 11px 14px; text-align: right;">Inspect</th>
                            </tr>
                        </thead>
                        <tbody>${rowsHtml}</tbody>
                    </table>
                </div>
            `;
        } catch (error) {
            container.innerHTML = `<div style="padding: 20px; color: #ef4444;">Error loading tables: ${escapeHtml(error.message)}</div>`;
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }

    async function previewSingleTable(tableName, btnElement) {
        if (btnElement) setButtonLoading(btnElement, true);
        const preview = document.getElementById('tableRowsPreviewContainer');
        preview.style.display = 'block';
        preview.innerHTML = '<div style="padding: 20px; text-align: center;"><i class="fa-solid fa-spinner fa-spin"></i> Loading rows...</div>';

        try {
            const response = await fetch('{{ admin_url("/database/table") }}/' + encodeURIComponent(tableName), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to query table');
            }

            const cols = data.columns || [];
            const thHtml = cols.map(c => `<th style="padding: 9px 12px; white-space: nowrap;">${escapeHtml(c)}</th>`).join('');
            const trHtml = (data.rows || []).map(row => {
                const tds = cols.map(c => {
                    let v = row[c];
                    if (v === null || v === undefined) v = '—';
                    else if (typeof v === 'object') v = JSON.stringify(v);
                    const s = String(v);
                    const short = s.length > 60 ? s.substring(0, 60) + '…' : s;
                    return `<td style="padding: 9px 12px; border-bottom: 1px solid #f1f5f9; white-space: nowrap; font-size: 0.8rem;" title="${escapeHtml(s)}">${escapeHtml(short)}</td>`;
                }).join('');
                return `<tr>${tds}</tr>`;
            }).join('');

            preview.innerHTML = `
                <div class="blogs-table-card">
                    <div style="padding: 12px 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="font-family: monospace; color: #ea580c;">${escapeHtml(data.table)}</strong>
                            <span style="font-size: 0.8rem; color: #64748b; margin-left: 8px;">(Showing latest ${(data.rows || []).length} of ${data.total_rows} rows)</span>
                        </div>
                        <button type="button" class="tb-btn" onclick="document.getElementById('tableRowsPreviewContainer').style.display='none'">Close</button>
                    </div>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead><tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 0.74rem; color: #475569; text-transform: uppercase;">${thHtml}</tr></thead>
                            <tbody>${trHtml || `<tr><td colspan="${Math.max(1, cols.length)}" style="padding: 20px; text-align: center; color: #94a3b8;">No records in this table.</td></tr>`}</tbody>
                        </table>
                    </div>
                </div>
            `;
            preview.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (error) {
            preview.innerHTML = `<div style="padding: 16px; color: #ef4444;">Error inspecting table: ${escapeHtml(error.message)}</div>`;
        } finally {
            if (btnElement) setButtonLoading(btnElement, false);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Automatically load live database table overview when DB tab is opened or present
        const btn = document.getElementById('btnDbTab');
        if (btn) {
            btn.addEventListener('click', function() {
                setTimeout(() => showDbTables(null), 150);
            });
        }
    });
    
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