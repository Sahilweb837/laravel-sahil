{{-- ============================================================
     NETCODER RICH BLOG & TABLE EDITOR STUDIO
     Supports full semantic HTML (tables, cells, callouts, CTAs, code, media),
     interactive in-cell table editing, manual table builder, & dummy templates.
     ============================================================ --}}
<style>
    .nc-editor-shell {
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        overflow: visible;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .nc-editor-shell:focus-within {
        border-color: var(--primary-color, #ea580c);
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.1);
    }
    .nc-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
        padding: 8px 10px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 11px 11px 0 0;
    }
    .nc-tb-group {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding-right: 6px;
        margin-right: 4px;
        border-right: 1px solid #e2e8f0;
    }
    .nc-tb-group:last-child {
        border-right: none;
        padding-right: 0;
        margin-right: 0;
    }
    .nc-tb-btn {
        background: transparent;
        border: 1px solid transparent;
        color: #334155;
        height: 30px;
        min-width: 30px;
        padding: 0 7px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .nc-tb-btn:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        color: var(--primary-color, #ea580c);
    }
    .nc-tb-btn.is-active {
        background: #fff7ed;
        border-color: #fdba74;
        color: #ea580c;
    }
    .nc-tb-select {
        height: 30px;
        padding: 0 8px;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        outline: none;
    }
    .nc-tb-color-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .nc-tb-color-input {
        width: 26px;
        height: 26px;
        padding: 0;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        cursor: pointer;
    }
    .nc-table-ctxbar {
        display: none;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
        padding: 7px 10px;
        background: #fff7ed;
        border-bottom: 1px solid #fed7aa;
        font-size: 0.76rem;
    }
    .nc-table-ctxbar.visible {
        display: flex;
    }
    .nc-table-ctxbar .nc-ctx-label {
        font-weight: 700;
        color: #9a3412;
        margin-right: 4px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .nc-ctx-btn {
        background: #ffffff;
        border: 1px solid #fdba74;
        color: #9a3412;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.15s ease;
    }
    .nc-ctx-btn:hover {
        background: #ea580c;
        border-color: #ea580c;
        color: #ffffff;
    }
    .nc-ctx-btn.danger {
        border-color: #fca5a5;
        color: #dc2626;
    }
    .nc-ctx-btn.danger:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .nc-surface {
        min-height: 240px;
        padding: 18px 20px;
        overflow-y: auto;
        outline: none;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        font-size: 0.98rem;
        line-height: 1.75;
        color: #1e293b;
        background: #ffffff;
        border-radius: 0 0 11px 11px;
    }
    .nc-surface:empty::before {
        content: attr(data-placeholder);
        color: #94a3b8;
        pointer-events: none;
        display: block;
    }
    .nc-surface h1, .nc-surface h2, .nc-surface h3, .nc-surface h4 {
        font-family: 'Outfit', system-ui, sans-serif;
        color: #0f172a;
        font-weight: 700;
        margin: 18px 0 10px;
        line-height: 1.3;
    }
    .nc-surface h1 { font-size: 1.75rem; }
    .nc-surface h2 { font-size: 1.4rem; border-left: 4px solid #ea580c; padding-left: 10px; }
    .nc-surface h3 { font-size: 1.18rem; }
    .nc-surface h4 { font-size: 1.04rem; }
    .nc-surface p { margin: 0 0 12px; }
    .nc-surface ul, .nc-surface ol { margin: 10px 0 14px 24px; }
    .nc-surface li { margin-bottom: 5px; }
    .nc-surface blockquote {
        background: #fff7f5;
        border-left: 4px solid #ea580c;
        padding: 12px 16px;
        border-radius: 0 10px 10px 0;
        margin: 14px 0;
        color: #1e293b;
    }
    .nc-surface pre {
        background: #0f172a;
        color: #f8fafc;
        padding: 14px 16px;
        border-radius: 10px;
        overflow-x: auto;
        font-family: Consolas, Monaco, monospace;
        font-size: 0.88rem;
        margin: 14px 0;
    }
    .nc-surface img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 12px 0;
        border: 1px solid #e2e8f0;
    }
    .nc-surface .blog-table-wrap,
    .nc-surface table {
        margin: 16px 0;
    }
    .nc-surface .blog-table-wrap {
        overflow-x: auto;
        border: 1.5px solid #94a3b8;
        border-radius: 10px;
        background: #ffffff;
    }
    .nc-surface .blog-table-wrap table {
        margin: 0;
    }
    .nc-surface table {
        width: 100%;
        border-collapse: collapse;
        min-width: 420px;
    }
    .nc-surface table caption {
        caption-side: top;
        text-align: left;
        font-weight: 700;
        font-size: 0.9rem;
        color: #0f172a;
        padding: 10px 14px 8px;
        background: #f8fafc;
        border-bottom: 1.5px solid #cbd5e1;
    }
    .nc-surface th, .nc-surface td {
        border: 1.5px solid #cbd5e1;
        padding: 10px 12px;
        text-align: left;
        vertical-align: top;
        min-width: 85px;
    }
    .nc-surface th {
        background: #f1f5f9;
        font-weight: 700;
        color: #0f172a;
    }
    .nc-surface td:focus, .nc-surface th:focus,
    .nc-surface .nc-active-cell {
        outline: 2px solid #ea580c;
        outline-offset: -2px;
        background: #fffaf5 !important;
    }
    .nc-surface table.blog-table-grid thead th {
        background: #f1f5f9;
        color: #0f172a;
        border: 1.5px solid #94a3b8;
    }
    .nc-surface table.blog-table-grid tbody td {
        border: 1.5px solid #cbd5e1;
    }
    .nc-surface table.blog-table-branded thead th {
        background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.35);
    }
    .nc-surface table.blog-table-dark thead th {
        background: #0f172a;
        color: #ffffff;
        border: 1.5px solid #334155;
    }
    .nc-surface table.blog-table-striped tbody tr:nth-child(even) td {
        background: #f8fafc;
    }
    .nc-source-textarea {
        display: none;
        width: 100%;
        min-height: 260px;
        padding: 14px 16px;
        border: none;
        outline: none;
        resize: vertical;
        background: #0f172a;
        color: #e2e8f0;
        font-family: Consolas, Monaco, monospace;
        font-size: 0.86rem;
        line-height: 1.55;
        border-radius: 0 0 11px 11px;
    }

    /* Table Builder Modal */
    .nc-grid-picker {
        display: grid;
        grid-template-columns: repeat(8, 22px);
        gap: 4px;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        width: max-content;
    }
    .nc-grid-cell {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.1s ease;
    }
    .nc-grid-cell.active {
        background: #ea580c;
        border-color: #c2410c;
    }
    .nc-preset-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.18s ease;
        text-align: left;
    }
    .nc-preset-card:hover {
        border-color: #ea580c;
        background: #fff7ed;
        transform: translateY(-1px);
    }
    .nc-mini-preview-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
    }
    .nc-mini-preview-table th, .nc-mini-preview-table td {
        border: 1px solid #cbd5e1;
        padding: 6px 8px;
    }
    .nc-mini-preview-table th {
        background: #f1f5f9;
        font-weight: 700;
    }
    .nc-mini-preview-table input {
        width: 100%;
        border: none;
        background: transparent;
        font-size: 0.78rem;
        outline: none;
        color: #0f172a;
    }
    .nc-mini-preview-table input:focus {
        background: #fff7ed;
    }
</style>

{{-- Table Builder & Dummy Presets Modal --}}
<div class="admin-modal-overlay" id="ncTableBuilderModal" style="z-index: 100000;">
    <div class="admin-modal-box admin-modal-box-wide" style="max-width: 780px;">
        <div class="modal-head">
            <h3><i class="fa-solid fa-table" style="color: var(--primary-color);"></i> Manual &amp; Dummy Table Builder</h3>
            <button type="button" class="modal-close" onclick="closeNcTableModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <div style="display: flex; gap: 8px; margin-bottom: 18px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
                <button type="button" class="preview-tab-btn active" id="ncTabManualTableBtn" onclick="switchNcTableTab('manual')" style="padding: 8px 16px; font-size: 0.86rem;">
                    <i class="fa-solid fa-sliders"></i> Manual Create Table
                </button>
                <button type="button" class="preview-tab-btn" id="ncTabDummyTableBtn" onclick="switchNcTableTab('dummy')" style="padding: 8px 16px; font-size: 0.86rem;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Dummy Table Templates
                </button>
            </div>

            {{-- Tab 1: Manual Table Builder --}}
            <div id="ncManualTablePane">
                <div style="display: grid; grid-template-columns: auto 1fr; gap: 20px; align-items: start; flex-wrap: wrap;">
                    <div>
                        <label style="font-size: 0.78rem; font-weight: 700; color: #475569; margin-bottom: 6px; display: block;">
                            Pick Size: <span id="ncGridSizeLabel" style="color: #ea580c;">3 Cols × 4 Rows</span>
                        </label>
                        <div class="nc-grid-picker" id="ncGridPicker"></div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>How Many Columns? (1–12)</label>
                            <input type="number" id="ncTableCols" class="form-control" min="1" max="12" value="3" oninput="refreshNcManualTablePreview()">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>How Many Rows? (1–50)</label>
                            <input type="number" id="ncTableRows" class="form-control" min="1" max="50" value="4" oninput="refreshNcManualTablePreview()">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Data Grid Style</label>
                            <select id="ncTableStyle" class="form-control" onchange="refreshNcManualTablePreview()">
                                <option value="blog-table-grid" selected>Data Grid (Full Border Lines)</option>
                                <option value="blog-table-branded">Netcoder Orange Header Grid</option>
                                <option value="blog-table-striped">Striped Zebra Data Grid</option>
                                <option value="blog-table-dark">Dark Modern Header Grid</option>
                                <option value="blog-table-clean">Clean Bordered Table</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Table Caption / Heading (Optional)</label>
                            <input type="text" id="ncTableCaption" class="form-control" placeholder="e.g. Fee Breakdown / Feature Comparison">
                        </div>
                        <div style="grid-column: 1 / -1; display: flex; gap: 16px; flex-wrap: wrap; align-items: center; padding-top: 4px;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.84rem; margin: 0;">
                                <input type="checkbox" id="ncTableHasHeader" checked onchange="refreshNcManualTablePreview()" style="accent-color: #ea580c;">
                                Header Row (&lt;th&gt;)
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.84rem; margin: 0;">
                                <input type="checkbox" id="ncTableSerialCol" onchange="refreshNcManualTablePreview()" style="accent-color: #ea580c;">
                                Add Row No. (#) Column
                            </label>
                            <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; font-size: 0.84rem; margin: 0;">
                                <input type="checkbox" id="ncTableFillDummy" checked onchange="refreshNcManualTablePreview()" style="accent-color: #ea580c;">
                                Pre-fill Sample Text
                            </label>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; margin-bottom: 6px;">
                        <span style="font-size: 0.8rem; font-weight: 700; color: #334155;">
                            <i class="fa-solid fa-table-cells" style="color: #ea580c;"></i> Editable Bordered Data Grid Preview (type right into any cell):
                        </span>
                        <div style="display: inline-flex; gap: 6px;">
                            <button type="button" class="nc-ctx-btn" onclick="adjustNcGridDim('rows', 1)"><i class="fa-solid fa-plus"></i> Row</button>
                            <button type="button" class="nc-ctx-btn" onclick="adjustNcGridDim('cols', 1)"><i class="fa-solid fa-plus"></i> Col</button>
                        </div>
                    </div>
                    <div id="ncManualTablePreviewWrap" style="max-height: 240px; overflow: auto; border: 1.5px solid #94a3b8; border-radius: 10px; background: #fff;"></div>
                </div>

                <div class="modal-foot" style="margin-top: 18px; padding-top: 14px; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn-action-top" onclick="closeNcTableModal()">Cancel</button>
                    <button type="button" class="btn-publish" onclick="insertManualNcTable()"><i class="fa-solid fa-table"></i> Insert Data Grid Table</button>
                </div>
            </div>

            {{-- Tab 2: Dummy Table Presets --}}
            <div id="ncDummyTablePane" style="display: none;">
                <p style="font-size: 0.85rem; color: #475569; margin-bottom: 14px;">
                    Click any ready-made table template to insert it directly into your article — click any cell afterward to edit text, add rows, or add columns.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <button type="button" class="nc-preset-card" onclick="insertDummyTablePreset('comparison')">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;"><i class="fa-solid fa-scale-balanced" style="color: #ea580c;"></i> Course &amp; Feature Comparison</div>
                        <div style="font-size: 0.78rem; color: #64748b;">Feature vs Self-Study vs Netcoder Live Training (4 rows)</div>
                    </button>
                    <button type="button" class="nc-preset-card" onclick="insertDummyTablePreset('fees')">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;"><i class="fa-solid fa-indian-rupee-sign" style="color: #059669;"></i> Training Fee &amp; Duration Table</div>
                        <div style="font-size: 0.78rem; color: #64748b;">4 Weeks / 6 Weeks / 3 Months / 6 Months offline &amp; online fees</div>
                    </button>
                    <button type="button" class="nc-preset-card" onclick="insertDummyTablePreset('roadmap')">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;"><i class="fa-solid fa-route" style="color: #4f46e5;"></i> Weekly Learning Roadmap</div>
                        <div style="font-size: 0.78rem; color: #64748b;">Module | Key Topics | Hands-On Project | Outcome</div>
                    </button>
                    <button type="button" class="nc-preset-card" onclick="insertDummyTablePreset('proscons')">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px;"><i class="fa-solid fa-list-check" style="color: #0d9488;"></i> Pros, Cons &amp; Best Use Case</div>
                        <div style="font-size: 0.78rem; color: #64748b;">Technology Comparison matrix for developer guides</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Dummy Blog Starter Templates Modal --}}
<div class="admin-modal-overlay" id="ncDummyBlogModal" style="z-index: 100000;">
    <div class="admin-modal-box" style="max-width: 620px;">
        <div class="modal-head">
            <h3><i class="fa-solid fa-file-lines" style="color: var(--primary-color);"></i> Load Editable Dummy Blog Template</h3>
            <button type="button" class="modal-close" onclick="closeNcDummyBlogModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <p style="font-size: 0.85rem; color: #475569; margin-bottom: 14px;">
                Choose a professionally structured starter article with headings, callout boxes, code block, and editable comparison tables. Every field and table cell remains fully editable.
            </p>
            <div style="display: grid; gap: 12px;">
                <button type="button" class="nc-preset-card" onclick="applyDummyBlogTemplate('guide')">
                    <div style="font-weight: 700; color: #0f172a;"><i class="fa-solid fa-laptop-code" style="color: #ea580c;"></i> Full-Stack Tech Guide (With Comparison Table &amp; Code)</div>
                    <div style="font-size: 0.78rem; color: #64748b; margin-top: 3px;">Pre-fills SEO title, excerpt, Key Takeaways, editable 4×5 comparison table, code snippet, and CTA.</div>
                </button>
                <button type="button" class="nc-preset-card" onclick="applyDummyBlogTemplate('training')">
                    <div style="font-weight: 700; color: #0f172a;"><i class="fa-solid fa-graduation-cap" style="color: #4f46e5;"></i> Industrial Training &amp; Fee Breakdown Article</div>
                    <div style="font-size: 0.78rem; color: #64748b; margin-top: 3px;">Pre-fills 4-Week &amp; 6-Week offline/online program table, syllabus roadmap, and Pro Tip callout.</div>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    window.ncEditors = window.ncEditors || {};
    let activeTableTargetKey = null;

    function execCmd(editorObj, command, value = null) {
        editorObj.surface.focus();
        document.execCommand(command, false, value);
        editorObj.notifyChange();
    }

    function normalizeTables(rootEl) {
        if (!rootEl) return;
        rootEl.querySelectorAll('table').forEach(tbl => {
            if (!tbl.closest('.blog-table-wrap')) {
                const wrap = document.createElement('div');
                wrap.className = 'blog-table-wrap';
                tbl.parentNode.insertBefore(wrap, tbl);
                wrap.appendChild(tbl);
            }
        });
    }

    function stripOuterTableWrappersForCleanHtml(rawHtml) {
        return rawHtml || '';
    }

    class NetcoderRichEditor {
        constructor(containerSelector, opts = {}) {
            this.key = opts.key || containerSelector.replace('#', '');
            this.container = document.querySelector(containerSelector);
            if (!this.container) return null;

            const existingHeight = this.container.style.height || (opts.compact ? '220px' : '420px');
            this.container.style.height = 'auto';
            this.container.innerHTML = '';
            this.placeholder = opts.placeholder || 'Write your article content here...';
            this.listeners = [];
            this.activeCell = null;
            this.isSourceMode = false;

            this.shell = document.createElement('div');
            this.shell.className = 'nc-editor-shell';

            this.toolbar = this.buildToolbar(opts.compact);
            this.ctxBar = this.buildTableCtxBar();

            this.surface = document.createElement('div');
            this.surface.className = 'nc-surface';
            this.surface.contentEditable = 'true';
            this.surface.style.minHeight = existingHeight;
            if (!opts.compact) {
                this.surface.style.maxHeight = '620px';
            }
            this.surface.setAttribute('data-placeholder', this.placeholder);

            this.sourceArea = document.createElement('textarea');
            this.sourceArea.className = 'nc-source-textarea';
            this.sourceArea.style.minHeight = existingHeight;

            this.shell.appendChild(this.toolbar);
            this.shell.appendChild(this.ctxBar);
            this.shell.appendChild(this.surface);
            this.shell.appendChild(this.sourceArea);
            this.container.appendChild(this.shell);

            this.bindEvents();
            window.ncEditors[this.key] = this;

            // Quill-compatible facade properties for seamless interoperability
            const self = this;
            this.root = {
                get innerHTML() {
                    return self.getHtml();
                },
                set innerHTML(val) {
                    self.setHtml(val);
                }
            };
            this.clipboard = {
                dangerouslyPasteHTML: function(indexOrHtml, maybeHtml) {
                    const html = (typeof maybeHtml === 'string') ? maybeHtml : String(indexOrHtml || '');
                    if (typeof indexOrHtml === 'number' && typeof maybeHtml === 'string') {
                        self.insertHtml(html);
                    } else {
                        self.setHtml(html);
                    }
                }
            };
        }

        buildToolbar(compact) {
            const bar = document.createElement('div');
            bar.className = 'nc-toolbar';

            // Heading dropdown
            const grpBlock = document.createElement('div');
            grpBlock.className = 'nc-tb-group';
            const sel = document.createElement('select');
            sel.className = 'nc-tb-select';
            sel.title = 'Text Format';
            sel.innerHTML = '<option value="P">Paragraph</option><option value="H1">Heading 1</option><option value="H2">Heading 2</option><option value="H3">Heading 3</option><option value="H4">Heading 4</option>';
            sel.addEventListener('change', () => {
                execCmd(this, 'formatBlock', sel.value);
            });
            grpBlock.appendChild(sel);
            bar.appendChild(grpBlock);

            // Text styling
            const grpStyle = document.createElement('div');
            grpStyle.className = 'nc-tb-group';
            [
                ['bold', 'fa-bold', 'Bold'],
                ['italic', 'fa-italic', 'Italic'],
                ['underline', 'fa-underline', 'Underline'],
                ['strikeThrough', 'fa-strikethrough', 'Strikethrough']
            ].forEach(([cmd, icon, title]) => {
                grpStyle.appendChild(this.makeBtn(`<i class="fa-solid ${icon}"></i>`, title, () => execCmd(this, cmd)));
            });
            const colorInput = document.createElement('input');
            colorInput.type = 'color';
            colorInput.value = '#0f172a';
            colorInput.title = 'Text Color';
            colorInput.className = 'nc-tb-color-input';
            colorInput.addEventListener('input', () => execCmd(this, 'foreColor', colorInput.value));
            grpStyle.appendChild(colorInput);
            bar.appendChild(grpStyle);

            // Lists & Alignment
            const grpList = document.createElement('div');
            grpList.className = 'nc-tb-group';
            grpList.appendChild(this.makeBtn('<i class="fa-solid fa-list-ul"></i>', 'Bullet List', () => execCmd(this, 'insertUnorderedList')));
            grpList.appendChild(this.makeBtn('<i class="fa-solid fa-list-ol"></i>', 'Numbered List', () => execCmd(this, 'insertOrderedList')));
            if (!compact) {
                grpList.appendChild(this.makeBtn('<i class="fa-solid fa-align-left"></i>', 'Align Left', () => execCmd(this, 'justifyLeft')));
                grpList.appendChild(this.makeBtn('<i class="fa-solid fa-align-center"></i>', 'Align Center', () => execCmd(this, 'justifyCenter')));
            }
            bar.appendChild(grpList);

            // Inserts & Table Builder
            const grpIns = document.createElement('div');
            grpIns.className = 'nc-tb-group';
            grpIns.appendChild(this.makeBtn('<i class="fa-solid fa-link"></i>', 'Insert Link', () => {
                const url = prompt('Enter URL (https://... or /courses):');
                if (url) execCmd(this, 'createLink', url);
            }));
            grpIns.appendChild(this.makeBtn('<i class="fa-regular fa-image"></i>', 'Insert Image URL', () => {
                const url = prompt('Enter Image URL (https://... or /images/...):');
                if (url) {
                    const safeUrl = url.replace(/"/g, '&quot;');
                    this.insertHtml(`<p><img src="${safeUrl}" alt="Article visual" style="max-width:100%; border-radius:10px;"></p>`);
                }
            }));
            grpIns.appendChild(this.makeBtn('<i class="fa-solid fa-quote-left"></i>', 'Blockquote', () => {
                this.insertHtml('<blockquote><strong>Highlight:</strong> Write your key insight here...</blockquote><p><br></p>');
            }));
            grpIns.appendChild(this.makeBtn('<i class="fa-solid fa-code"></i>', 'Code Block', () => {
                this.insertHtml('<pre><code>// Code snippet\nconsole.log("Netcoder Technology");</code></pre><p><br></p>');
            }));
            grpIns.appendChild(this.makeBtn('<i class="fa-solid fa-table"></i> <span>Table</span>', 'Manual & Dummy Table Builder', () => {
                openNcTableModal(this.key);
            }));
            bar.appendChild(grpIns);

            // Utilities & Source toggle
            const grpUtil = document.createElement('div');
            grpUtil.className = 'nc-tb-group';
            grpUtil.appendChild(this.makeBtn('<i class="fa-solid fa-eraser"></i>', 'Clear Formatting', () => execCmd(this, 'removeFormat')));
            const srcBtn = this.makeBtn('<i class="fa-solid fa-code"></i> HTML', 'Toggle Raw HTML Source', () => this.toggleSourceMode(srcBtn));
            grpUtil.appendChild(srcBtn);
            bar.appendChild(grpUtil);

            return bar;
        }

        makeBtn(html, title, onClick) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'nc-tb-btn';
            b.title = title;
            b.innerHTML = html;
            b.addEventListener('mousedown', (e) => {
                // Preserve cursor selection inside contenteditable when clicking toolbar buttons
                e.preventDefault();
            });
            b.addEventListener('click', onClick);
            return b;
        }

        buildTableCtxBar() {
            const bar = document.createElement('div');
            bar.className = 'nc-table-ctxbar';
            bar.innerHTML = `
                <span class="nc-ctx-label"><i class="fa-solid fa-table-cells"></i> Table Cell Active:</span>
                <button type="button" class="nc-ctx-btn" data-act="addRowBelow"><i class="fa-solid fa-plus"></i> Row Below</button>
                <button type="button" class="nc-ctx-btn" data-act="addRowAbove"><i class="fa-solid fa-arrow-up"></i> Row Above</button>
                <button type="button" class="nc-ctx-btn" data-act="addColRight"><i class="fa-solid fa-plus"></i> Col Right</button>
                <button type="button" class="nc-ctx-btn" data-act="delRow"><i class="fa-solid fa-minus"></i> Del Row</button>
                <button type="button" class="nc-ctx-btn" data-act="delCol"><i class="fa-solid fa-minus"></i> Del Col</button>
                <button type="button" class="nc-ctx-btn" data-act="toggleHeader"><i class="fa-solid fa-heading"></i> Header Row</button>
                <button type="button" class="nc-ctx-btn" data-act="cycleStyle"><i class="fa-solid fa-palette"></i> Style</button>
                <button type="button" class="nc-ctx-btn danger" data-act="delTable"><i class="fa-solid fa-trash"></i> Delete Table</button>
            `;
            bar.addEventListener('mousedown', (e) => e.preventDefault());
            bar.querySelectorAll('[data-act]').forEach(btn => {
                btn.addEventListener('click', () => this.handleTableAction(btn.dataset.act));
            });
            return bar;
        }

        bindEvents() {
            this.surface.addEventListener('input', () => {
                this.notifyChange();
            });

            this.sourceArea.addEventListener('input', () => {
                this.surface.innerHTML = this.sourceArea.value;
                normalizeTables(this.surface);
                this.notifyChange(true);
            });

            const trackCell = (e) => {
                const cell = e.target?.closest ? e.target.closest('td, th') : null;
                this.setActiveCell(cell && this.surface.contains(cell) ? cell : null);
            };
            this.surface.addEventListener('click', trackCell);
            this.surface.addEventListener('keyup', trackCell);
            this.surface.addEventListener('focusin', trackCell);

            // Better Tab & Enter handling inside table cells
            this.surface.addEventListener('keydown', (e) => {
                const sel = window.getSelection();
                const anchor = sel?.anchorNode;
                const cell = anchor ? (anchor.nodeType === 1 ? anchor : anchor.parentElement)?.closest('td, th') : null;
                if (!cell || !this.surface.contains(cell)) return;

                if (e.key === 'Tab') {
                    e.preventDefault();
                    const table = cell.closest('table');
                    const cells = Array.from(table.querySelectorAll('th, td'));
                    const idx = cells.indexOf(cell);
                    let targetCell = e.shiftKey ? cells[idx - 1] : cells[idx + 1];
                    if (!targetCell && !e.shiftKey) {
                        this.setActiveCell(cell);
                        this.handleTableAction('addRowBelow');
                        const updated = Array.from(table.querySelectorAll('th, td'));
                        targetCell = updated[idx + 1];
                    }
                    if (targetCell) {
                        this.focusCell(targetCell);
                    }
                }
            });
        }

        setActiveCell(cell) {
            if (this.activeCell && this.activeCell !== cell) {
                this.activeCell.classList.remove('nc-active-cell');
            }
            this.activeCell = cell;
            if (cell) {
                cell.classList.add('nc-active-cell');
                this.ctxBar.classList.add('visible');
            } else {
                this.ctxBar.classList.remove('visible');
            }
        }

        focusCell(cell) {
            this.setActiveCell(cell);
            const range = document.createRange();
            range.selectNodeContents(cell);
            range.collapse(false);
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
        }

        handleTableAction(action) {
            const cell = this.activeCell;
            if (!cell || !this.surface.contains(cell)) return;
            const tr = cell.closest('tr');
            const table = cell.closest('table');
            if (!tr || !table) return;

            const colIdx = Array.from(tr.children).indexOf(cell);

            if (action === 'addRowBelow' || action === 'addRowAbove') {
                const newTr = document.createElement('tr');
                const colCount = tr.children.length;
                for (let c = 0; c < colCount; c++) {
                    const td = document.createElement('td');
                    td.innerHTML = 'New cell';
                    newTr.appendChild(td);
                }
                if (action === 'addRowAbove' && tr.parentElement?.tagName !== 'THEAD') {
                    tr.parentNode.insertBefore(newTr, tr);
                } else {
                    const tbody = table.querySelector('tbody') || table;
                    if (tr.parentElement?.tagName === 'THEAD') {
                        tbody.insertBefore(newTr, tbody.firstChild);
                    } else {
                        tr.parentNode.insertBefore(newTr, tr.nextSibling);
                    }
                }
                this.focusCell(newTr.children[0]);
            } else if (action === 'addColRight') {
                table.querySelectorAll('tr').forEach(row => {
                    const isHead = row.parentElement?.tagName === 'THEAD' || row.children[0]?.tagName === 'TH';
                    const newCell = document.createElement(isHead ? 'th' : 'td');
                    newCell.innerHTML = isHead ? 'New Header' : 'Data';
                    const ref = row.children[colIdx];
                    if (ref && ref.nextSibling) {
                        row.insertBefore(newCell, ref.nextSibling);
                    } else {
                        row.appendChild(newCell);
                    }
                });
                const nextCell = tr.children[colIdx + 1];
                if (nextCell) this.focusCell(nextCell);
            } else if (action === 'delRow') {
                const allRows = table.querySelectorAll('tr');
                if (allRows.length <= 1) {
                    this.handleTableAction('delTable');
                    return;
                }
                const nextRow = tr.nextElementSibling || tr.previousElementSibling;
                tr.remove();
                this.setActiveCell(nextRow?.children[0] || null);
            } else if (action === 'delCol') {
                if (tr.children.length <= 1) {
                    this.handleTableAction('delTable');
                    return;
                }
                table.querySelectorAll('tr').forEach(row => {
                    if (row.children[colIdx]) row.children[colIdx].remove();
                });
                const fallback = tr.children[Math.max(0, colIdx - 1)];
                this.setActiveCell(fallback || null);
            } else if (action === 'toggleHeader') {
                let thead = table.querySelector('thead');
                if (thead) {
                    const tbody = table.querySelector('tbody') || table.appendChild(document.createElement('tbody'));
                    const headRow = thead.querySelector('tr');
                    if (headRow) {
                        const conv = document.createElement('tr');
                        Array.from(headRow.children).forEach(th => {
                            const td = document.createElement('td');
                            td.innerHTML = th.innerHTML;
                            conv.appendChild(td);
                        });
                        tbody.insertBefore(conv, tbody.firstChild);
                    }
                    thead.remove();
                } else {
                    const firstRow = table.querySelector('tr');
                    if (firstRow) {
                        thead = document.createElement('thead');
                        const hRow = document.createElement('tr');
                        Array.from(firstRow.children).forEach(td => {
                            const th = document.createElement('th');
                            th.innerHTML = td.innerHTML;
                            hRow.appendChild(th);
                        });
                        thead.appendChild(hRow);
                        firstRow.remove();
                        table.insertBefore(thead, table.firstChild);
                    }
                }
            } else if (action === 'cycleStyle') {
                const styles = ['blog-table-grid', 'blog-table-branded', 'blog-table-striped', 'blog-table-dark', 'blog-table-clean'];
                const current = styles.find(s => table.classList.contains(s)) || 'blog-table-grid';
                const next = styles[(styles.indexOf(current) + 1) % styles.length];
                styles.forEach(s => table.classList.remove(s));
                table.classList.add(next);
            } else if (action === 'delTable') {
                const wrap = table.closest('.blog-table-wrap');
                if (wrap) wrap.remove();
                else table.remove();
                this.setActiveCell(null);
            }

            this.notifyChange();
        }

        toggleSourceMode(btn) {
            this.isSourceMode = !this.isSourceMode;
            btn.classList.toggle('is-active', this.isSourceMode);
            if (this.isSourceMode) {
                this.sourceArea.value = this.getHtml();
                this.surface.style.display = 'none';
                this.ctxBar.classList.remove('visible');
                this.sourceArea.style.display = 'block';
                this.sourceArea.focus();
            } else {
                this.surface.innerHTML = this.sourceArea.value;
                normalizeTables(this.surface);
                this.sourceArea.style.display = 'none';
                this.surface.style.display = 'block';
                this.notifyChange();
            }
        }

        insertHtml(html) {
            if (this.isSourceMode) {
                this.sourceArea.value += '\n' + html;
                this.surface.innerHTML = this.sourceArea.value;
                normalizeTables(this.surface);
                this.notifyChange();
                return;
            }
            this.surface.focus();
            const sel = window.getSelection();
            if (sel && sel.rangeCount > 0 && this.surface.contains(sel.anchorNode)) {
                const range = sel.getRangeAt(0);
                range.deleteContents();
                const frag = range.createContextualFragment(html);
                const lastNode = frag.lastChild;
                range.insertNode(frag);
                if (lastNode) {
                    range.setStartAfter(lastNode);
                    range.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(range);
                }
            } else {
                this.surface.insertAdjacentHTML('beforeend', html);
            }
            normalizeTables(this.surface);
            this.notifyChange();
        }

        setHtml(html) {
            const clean = html || '';
            this.surface.innerHTML = clean;
            normalizeTables(this.surface);
            if (this.isSourceMode) {
                this.sourceArea.value = this.getHtml();
            }
            this.notifyChange(true);
        }

        getHtml() {
            if (this.isSourceMode) {
                return this.sourceArea.value;
            }
            // Strip temporary focus outline class before serializing clean HTML
            const clone = this.surface.cloneNode(true);
            clone.querySelectorAll('.nc-active-cell').forEach(el => {
                el.classList.remove('nc-active-cell');
                if (el.classList.length === 0) el.removeAttribute('class');
            });
            return stripOuterTableWrappersForCleanHtml(clone.innerHTML);
        }

        getText() {
            return (this.surface.innerText || this.surface.textContent || '').trim();
        }

        getLength() {
            return this.getText().length;
        }

        getSelection() {
            return { index: this.getLength(), length: 0 };
        }

        setContents(arr) {
            if (Array.isArray(arr) && arr.length === 0) {
                this.setHtml('');
            }
        }

        on(event, handler) {
            if (event === 'text-change' && typeof handler === 'function') {
                this.listeners.push(handler);
            }
        }

        notifyChange(skipSourceSync = false) {
            if (this.isSourceMode && !skipSourceSync) {
                this.sourceArea.value = this.getHtml();
            }
            this.listeners.forEach(fn => {
                try { fn(); } catch (e) {}
            });
        }
    }

    window.NetcoderRichEditor = NetcoderRichEditor;

    // ------------------------------------------------------------
    // Manual & Dummy Table Builder Modal Logic
    // ------------------------------------------------------------
    function buildNcGridPicker() {
        const picker = document.getElementById('ncGridPicker');
        if (!picker || picker.dataset.built === '1') return;
        picker.dataset.built = '1';

        for (let r = 1; r <= 8; r++) {
            for (let c = 1; c <= 8; c++) {
                const cell = document.createElement('div');
                cell.className = 'nc-grid-cell';
                cell.dataset.r = String(r);
                cell.dataset.c = String(c);
                cell.addEventListener('mouseenter', () => {
                    highlightNcGrid(r, c);
                });
                cell.addEventListener('click', () => {
                    document.getElementById('ncTableRows').value = r;
                    document.getElementById('ncTableCols').value = c;
                    highlightNcGrid(r, c);
                    refreshNcManualTablePreview();
                });
                picker.appendChild(cell);
            }
        }
        highlightNcGrid(4, 3);
    }

    function highlightNcGrid(rows, cols) {
        const label = document.getElementById('ncGridSizeLabel');
        if (label) label.textContent = `${cols} Cols × ${rows} Rows`;
        document.querySelectorAll('#ncGridPicker .nc-grid-cell').forEach(cell => {
            const r = Number(cell.dataset.r);
            const c = Number(cell.dataset.c);
            cell.classList.toggle('active', r <= rows && c <= cols);
        });
    }

    window.openNcTableModal = function(editorKey) {
        activeTableTargetKey = editorKey || 'quillEditor';
        buildNcGridPicker();
        switchNcTableTab('manual');
        refreshNcManualTablePreview();
        const modal = document.getElementById('ncTableBuilderModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeNcTableModal = function() {
        const modal = document.getElementById('ncTableBuilderModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    };

    window.switchNcTableTab = function(tab) {
        document.getElementById('ncTabManualTableBtn')?.classList.toggle('active', tab === 'manual');
        document.getElementById('ncTabDummyTableBtn')?.classList.toggle('active', tab === 'dummy');
        document.getElementById('ncManualTablePane').style.display = tab === 'manual' ? 'block' : 'none';
        document.getElementById('ncDummyTablePane').style.display = tab === 'dummy' ? 'block' : 'none';
    };

    window.adjustNcGridDim = function(dim, delta) {
        const el = document.getElementById(dim === 'rows' ? 'ncTableRows' : 'ncTableCols');
        if (!el) return;
        const max = dim === 'rows' ? 50 : 12;
        el.value = Math.min(max, Math.max(1, parseInt(el.value || '1', 10) + delta));
        refreshNcManualTablePreview();
    };

    window.refreshNcManualTablePreview = function() {
        const rows = Math.min(50, Math.max(1, parseInt(document.getElementById('ncTableRows')?.value || '4', 10)));
        const cols = Math.min(12, Math.max(1, parseInt(document.getElementById('ncTableCols')?.value || '3', 10)));
        const hasHeader = !!document.getElementById('ncTableHasHeader')?.checked;
        const addSerial = !!document.getElementById('ncTableSerialCol')?.checked;
        const fillDummy = !!document.getElementById('ncTableFillDummy')?.checked;
        const styleClass = document.getElementById('ncTableStyle')?.value || 'blog-table-grid';
        highlightNcGrid(Math.min(8, rows), Math.min(8, cols));

        // Preserve already typed cell values when dimensions change
        const prevValues = {};
        document.querySelectorAll('#ncManualTablePreviewWrap input').forEach(inp => {
            prevValues[`${inp.dataset.r}_${inp.dataset.c}`] = inp.value;
        });

        const previewRows = Math.min(rows, 12);
        const headerStyle = styleClass === 'blog-table-branded'
            ? 'background:#ea580c; color:#fff; border:1.5px solid rgba(255,255,255,0.35);'
            : (styleClass === 'blog-table-dark' ? 'background:#0f172a; color:#fff; border:1.5px solid #334155;' : 'background:#f1f5f9; color:#0f172a; border:1.5px solid #94a3b8;');

        let html = `<table class="nc-mini-preview-table ${styleClass}">`;
        for (let r = 0; r < previewRows; r++) {
            const isHeader = hasHeader && r === 0;
            const stripeBg = (!isHeader && styleClass === 'blog-table-striped' && r % 2 === 0) ? 'background:#f8fafc;' : '';
            html += '<tr>';
            if (addSerial) {
                if (isHeader) {
                    html += `<th style="${headerStyle} width:48px; text-align:center;">#</th>`;
                } else {
                    const rowNum = hasHeader ? r : r + 1;
                    html += `<td style="border:1.5px solid #cbd5e1; width:48px; text-align:center; font-weight:700; color:#64748b; ${stripeBg}">${rowNum}</td>`;
                }
            }
            for (let c = 0; c < cols; c++) {
                const key = `${r}_${c}`;
                const fallbackVal = fillDummy
                    ? (isHeader ? `Column ${c + 1}` : `Row ${r + (hasHeader ? 0 : 1)} Data`)
                    : '';
                const cellVal = Object.prototype.hasOwnProperty.call(prevValues, key) ? prevValues[key] : fallbackVal;
                const tag = isHeader ? 'th' : 'td';
                const tdCss = isHeader
                    ? headerStyle
                    : `border:1.5px solid #cbd5e1; ${stripeBg}`;
                const inputColor = isHeader && (styleClass === 'blog-table-branded' || styleClass === 'blog-table-dark')
                    ? 'color:#ffffff; font-weight:700;'
                    : (isHeader ? 'color:#0f172a; font-weight:700;' : 'color:#0f172a;');
                html += `<${tag} style="${tdCss}"><input type="text" data-r="${r}" data-c="${c}" value="${String(cellVal).replace(/"/g, '&quot;')}" placeholder="${isHeader ? 'Header' : 'Text'}" style="${inputColor}"></${tag}>`;
            }
            html += '</tr>';
        }
        html += '</table>';
        if (rows > 12) {
            html += `<div style="padding:6px 10px; font-size:0.75rem; color:#64748b; background:#f8fafc; border-top:1px solid #cbd5e1;">+ ${rows - 12} more rows will be inserted into the editor data grid (all rows remain editable).</div>`;
        }
        const wrap = document.getElementById('ncManualTablePreviewWrap');
        if (wrap) wrap.innerHTML = html;
    };

    function escapeHtmlText(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    window.insertManualNcTable = function() {
        const rows = Math.min(50, Math.max(1, parseInt(document.getElementById('ncTableRows')?.value || '4', 10)));
        const cols = Math.min(12, Math.max(1, parseInt(document.getElementById('ncTableCols')?.value || '3', 10)));
        const hasHeader = !!document.getElementById('ncTableHasHeader')?.checked;
        const addSerial = !!document.getElementById('ncTableSerialCol')?.checked;
        const fillDummy = !!document.getElementById('ncTableFillDummy')?.checked;
        const styleClass = document.getElementById('ncTableStyle')?.value || 'blog-table-grid';
        const captionText = (document.getElementById('ncTableCaption')?.value || '').trim();

        const inputs = {};
        document.querySelectorAll('#ncManualTablePreviewWrap input').forEach(inp => {
            inputs[`${inp.dataset.r}_${inp.dataset.c}`] = inp.value;
        });

        let html = `<div class="blog-table-wrap"><table class="${escapeHtmlText(styleClass)}">`;
        if (captionText) {
            html += `<caption>${escapeHtmlText(captionText)}</caption>`;
        }

        let startBodyRow = 0;
        if (hasHeader) {
            html += '<thead><tr>';
            if (addSerial) {
                html += '<th>#</th>';
            }
            for (let c = 0; c < cols; c++) {
                const v = inputs[`0_${c}`] ?? (fillDummy ? `Column ${c + 1}` : 'Header');
                html += `<th>${escapeHtmlText(v || `Column ${c + 1}`)}</th>`;
            }
            html += '</tr></thead>';
            startBodyRow = 1;
        }

        html += '<tbody>';
        const bodyRowsTotal = (hasHeader && rows === 1) ? 1 : Math.max(1, rows - startBodyRow);
        for (let r = startBodyRow; r < startBodyRow + bodyRowsTotal; r++) {
            const displayRowNum = hasHeader ? r : (r + 1);
            html += '<tr>';
            if (addSerial) {
                html += `<td><strong>${displayRowNum}</strong></td>`;
            }
            for (let c = 0; c < cols; c++) {
                const v = inputs[`${r}_${c}`] ?? (fillDummy ? `Row ${displayRowNum} Data` : '');
                html += `<td>${v !== '' ? escapeHtmlText(v) : '<br>'}</td>`;
            }
            html += '</tr>';
        }
        html += '</tbody></table></div><p><br></p>';

        const editor = window.ncEditors[activeTableTargetKey] || window.quill;
        if (editor && typeof editor.insertHtml === 'function') {
            editor.insertHtml(html);
        }
        closeNcTableModal();
        if (typeof showToast === 'function') {
            showToast('success', 'Data Grid Inserted', 'Click any cell to edit text or use the table bar to add/remove rows & columns.');
        }
    };

    const DUMMY_TABLES = {
        comparison: `<div class="blog-table-wrap"><table class="blog-table-branded"><caption>Traditional Learning vs Netcoder Live Industrial Training</caption><thead><tr><th>Criteria</th><th>Self-Study / Recorded Videos</th><th>Netcoder Live Program</th></tr></thead><tbody><tr><td>Code Reviews</td><td>None — solo debugging</td><td><strong>Weekly 1-on-1 Mentor Reviews</strong></td></tr><tr><td>Live Projects</td><td>Basic toy clones</td><td><strong>3 Production Capstone Apps</strong></td></tr><tr><td>Doubt Resolution</td><td>Forum wait (2–5 days)</td><td><strong>Instant Live Lab Support</strong></td></tr><tr><td>Certification &amp; Hiring</td><td>Completion PDF only</td><td><strong>ISO Certified + Placement Mock Drives</strong></td></tr></tbody></table></div><p><br></p>`,
        fees: `<div class="blog-table-wrap"><table class="blog-table-striped"><caption>Training Program Duration &amp; Fee Structure (2026)</caption><thead><tr><th>Tenure</th><th>Focus Area</th><th>Offline (Dharamshala)</th><th>Live Online</th><th>Scholarship</th></tr></thead><tbody><tr><td>4 Weeks</td><td>Fast-Track Foundations &amp; Mini-Project</td><td>&#8377;2,500</td><td>&#8377;1,500</td><td>Up to 30% Off</td></tr><tr><td>6 Weeks</td><td>Industrial Training &amp; Major Project</td><td>&#8377;4,500</td><td>&#8377;5,500</td><td>Up to 30% Off</td></tr><tr><td>3 Months</td><td>Core Specialization &amp; 2 Capstones</td><td>&#8377;13,500</td><td>&#8377;10,500</td><td>Merit Grant</td></tr><tr><td>6 Months</td><td>Full-Stack Diploma &amp; Placement Track</td><td>&#8377;21,500</td><td>&#8377;16,500</td><td>Merit Grant</td></tr></tbody></table></div><p><br></p>`,
        roadmap: `<div class="blog-table-wrap"><table class="blog-table-dark"><caption>6-Week Industrial Training Execution Roadmap</caption><thead><tr><th>Week</th><th>Core Module</th><th>Hands-On Deliverable</th><th>Skill Outcome</th></tr></thead><tbody><tr><td>Week 1–2</td><td>Modern UI, Tailwind &amp; JS ES6+</td><td>Responsive SaaS Landing System</td><td>Component Architecture</td></tr><tr><td>Week 3–4</td><td>Backend APIs, Auth &amp; SQL Schema</td><td>RESTful E-Commerce Engine</td><td>Secure CRUD &amp; Auth</td></tr><tr><td>Week 5–6</td><td>Cloud Deployment, Testing &amp; Viva</td><td>Live Hosted Major Project</td><td>Production Readiness</td></tr></tbody></table></div><p><br></p>`,
        proscons: `<div class="blog-table-wrap"><table class="blog-table-clean"><caption>Architecture Decision Matrix</caption><thead><tr><th>Stack / Option</th><th>Key Advantages</th><th>Considerations</th><th>Best Fit For</th></tr></thead><tbody><tr><td>Laravel + Blade</td><td>Rapid full-stack velocity, built-in Auth/ORM</td><td>PHP server hosting required</td><td>CMS, Portals &amp; SaaS Dashboards</td></tr><tr><td>React + Node.js</td><td>Unified JS across client and API</td><td>Requires extra state &amp; SEO setup</td><td>Single-Page Interactive Web Apps</td></tr><tr><td>Python + FastAPI</td><td>Native AI/ML integration &amp; speed</td><td>Separate frontend bundle needed</td><td>AI Workflows &amp; Data Platforms</td></tr></tbody></table></div><p><br></p>`
    };

    window.insertDummyTablePreset = function(presetKey) {
        const html = DUMMY_TABLES[presetKey] || DUMMY_TABLES.comparison;
        const editor = window.ncEditors[activeTableTargetKey] || window.quill;
        if (editor && typeof editor.insertHtml === 'function') {
            editor.insertHtml(html);
        }
        closeNcTableModal();
        if (typeof showToast === 'function') {
            showToast('success', 'Dummy Table Added', 'Click inside any cell to edit text directly!');
        }
    };

    // ------------------------------------------------------------
    // Dummy Starter Blog Article Modal
    // ------------------------------------------------------------
    window.openNcDummyBlogModal = function() {
        const modal = document.getElementById('ncDummyBlogModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeNcDummyBlogModal = function() {
        const modal = document.getElementById('ncDummyBlogModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    };

    window.applyDummyBlogTemplate = function(templateKey) {
        const templates = {
            guide: {
                title: 'Full-Stack Web Development Roadmap & Comparison Guide (2026)',
                excerpt: 'Compare modern web development stacks, practical project milestones, and industrial training paths with structured comparison tables.',
                category: 'Web Development',
                tags: 'full stack, web development, laravel, roadmap',
                content: `<p>Choosing the right technology stack and learning workflow makes the difference between building toy tutorials and shipping real production web applications.</p>`
                    + `<blockquote class="blog-callout blog-callout-info"><strong>&#128204; Key Takeaways:</strong><ul><li>Master semantic HTML, CSS Grid, and database schema modeling before jumping into complex abstractions.</li><li>Build projects backed by real CRUD workflows and authentication.</li></ul></blockquote>`
                    + `<h2>Technology Stack Comparison</h2>`
                    + `<p>Use the interactive table below — click any cell inside the admin editor to add or edit metrics:</p>`
                    + DUMMY_TABLES.comparison
                    + `<h2>Clean API Validation Pattern</h2>`
                    + `<pre><code>public function store(Request $request)\n{\n    $validated = $request->validate([\n        'title' => 'required|string|max:255',\n    ]);\n    return response()->json(['success' => true]);\n}</code></pre>`
                    + `<blockquote class="blog-callout blog-callout-tip"><strong>&#128161; Pro Tip:</strong> Always test responsive table layouts on both mobile and desktop viewports before publishing.</blockquote>`
            },
            training: {
                title: '6 Weeks vs 4 Weeks Industrial Training: Syllabus & Fee Guide',
                excerpt: 'A complete side-by-side fee breakdown, weekly execution roadmap, and project comparison for engineering &amp; BCA/MCA students.',
                category: 'Industrial Training',
                tags: 'industrial training, dharamshala, scholarship, roadmap',
                content: `<p>Every semester, engineering and computer application students evaluate whether a 4-week bootcamp or 6-week industrial training program aligns best with college project requirements.</p>`
                    + `<h2>Program Tenure &amp; Fee Comparison</h2>`
                    + DUMMY_TABLES.fees
                    + `<h2>6-Week Execution Schedule</h2>`
                    + DUMMY_TABLES.roadmap
                    + `<div class="blog-cta-box"><h3>Apply for Up to 30% Tuition Scholarship</h3><p>Take our 15-question general aptitude assessment to unlock instant fee reduction across offline and online programs.</p><a href="/scholarshiptest">Take Scholarship Assessment &rarr;</a></div>`
            }
        };

        const tpl = templates[templateKey] || templates.guide;
        if (document.getElementById('blogTitle')) document.getElementById('blogTitle').value = tpl.title;
        if (document.getElementById('blogExcerpt')) document.getElementById('blogExcerpt').value = tpl.excerpt;
        if (document.getElementById('blogCategory')) document.getElementById('blogCategory').value = tpl.category;
        if (document.getElementById('blogTags')) document.getElementById('blogTags').value = tpl.tags;

        if (window.quill) {
            window.quill.setHtml(tpl.content);
            const hidden = document.getElementById('quillContent');
            if (hidden) hidden.value = tpl.content;
        }
        if (typeof onTitleChanged === 'function') onTitleChanged();
        if (typeof onExcerptChanged === 'function') onExcerptChanged();
        if (typeof updateWordAndReadingTime === 'function') updateWordAndReadingTime();
        if (typeof syncLivePreview === 'function') syncLivePreview();
        closeNcDummyBlogModal();
        if (typeof showToast === 'function') {
            showToast('success', 'Dummy Article Loaded', 'Edit any heading, paragraph, or table cell directly!');
        }
    };
})();
</script>
