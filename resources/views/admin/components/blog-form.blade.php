{{-- ============================================================
     BLOG FORM COMPONENT - Create/Edit Blog with Advanced CMS Tools
     ============================================================ --}}
<div class="panel">
    {{-- Local Draft Recovery Notice --}}
    <div id="draftRecoveryAlert" style="display: none; background: #fff7ed; border: 1.5px solid #fed7aa; border-radius: 12px; padding: 12px 18px; margin-bottom: 20px; align-items: center; justify-content: space-between; gap: 14px; box-shadow: 0 2px 10px rgba(234, 88, 12, 0.08);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-color); font-size: 1.2rem;"></i>
            <span style="font-size: 0.88rem; color: #9a3412;">
                We found an unsaved local draft from <strong id="draftSaveTime">recent</strong>.
            </span>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="button" class="tb-btn" onclick="restoreLocalDraft()" style="background: var(--primary-color); color: #fff; border-color: var(--primary-color); font-size: 0.82rem; padding: 5px 12px; font-weight: 700;">
                <i class="fa-solid fa-rotate-left"></i> Restore
            </button>
            <button type="button" class="tb-btn" onclick="discardLocalDraft()" style="font-size: 0.82rem; padding: 5px 12px;">
                Discard
            </button>
        </div>
    </div>

    <div class="panel-header" style="flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(234, 88, 12, 0.12); color: var(--primary-color); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-plus"></i>
            </div>
            <div>
                <h2 style="font-size: 1.15rem; margin: 0; font-family: 'Outfit', sans-serif;">Create New Blog Article</h2>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Craft rich, SEO-optimized articles with live multi-device preview</span>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span id="autoSaveIndicator" style="font-size: 0.78rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-cloud" style="color: #94a3b8;"></i> <span id="autoSaveText">Ready</span>
            </span>
            <button type="button" class="tb-btn" onclick="openNcDummyBlogModal()" title="Load Editable Dummy Article Template" style="background: #fff7ed; border-color: #fed7aa; color: #c2410c; font-weight: 600;">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Dummy Article
            </button>
            <button type="button" class="tb-btn" onclick="saveLocalDraftNow()" title="Save Local Draft"><i class="fa-solid fa-floppy-disk"></i> Save Draft</button>
            <button type="button" class="tb-btn" onclick="syncLivePreview()" title="Push to Live Preview"><i class="fa-solid fa-bolt" style="color: var(--primary-color);"></i> Sync Preview</button>
        </div>
    </div>
    
    <form method="POST" action="{{ admin_url('/blog/store') }}" id="blogForm" enctype="multipart/form-data" onsubmit="return handleBlogSubmit(event)">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            {{-- Left Column: Core Content Metadata --}}
            <div>
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="margin: 0;">Article Title <span style="color:var(--primary-color)">*</span></label>
                        <span id="titleLengthBadge" style="font-size: 0.75rem; color: #64748b; font-weight: 600;">0/60</span>
                    </div>
                    <input type="text" name="title" id="blogTitle" class="form-control" required placeholder="e.g. 10 Essential Web Development Trends in 2026..." oninput="onTitleChanged()">
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="margin: 0;">SEO URL Slug</label>
                        <button type="button" id="slugLockBtn" onclick="toggleSlugLock()" style="background: none; border: none; font-size: 0.76rem; color: var(--primary-color); cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-lock" id="slugLockIcon"></i> <span id="slugLockText">Auto-Sync</span>
                        </button>
                    </div>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.8rem; color: #94a3b8; pointer-events: none;">/blog/</span>
                        <input type="text" name="slug" id="blogSlug" class="form-control" style="padding-left: 56px;" placeholder="auto-generated-from-title" oninput="onSlugManualChange()">
                    </div>
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="margin: 0;">Excerpt / Summary <span style="color:var(--primary-color)">*</span></label>
                        <span id="excerptLengthBadge" style="font-size: 0.75rem; color: #64748b; font-weight: 600;">0/160</span>
                    </div>
                    <textarea name="excerpt" id="blogExcerpt" class="form-control" rows="3" required placeholder="Compelling summary shown in blog cards and search engines..." oninput="onExcerptChanged()"></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label>Author</label>
                        <input type="text" name="author" id="blogAuthor" class="form-control" value="Netcoder Admin" placeholder="Author name">
                    </div>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" id="blogCategory" class="form-control" list="categoryList" placeholder="Select or type category">
                        <datalist id="categoryList">
                            @foreach($categoriesList as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </datalist>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Tags (comma separated)</label>
                    <input type="text" name="tags" id="blogTags" class="form-control" placeholder="web development, tutorial, laravel, coding">
                </div>
                
                <div class="form-group">
                    <label>Featured Image</label>
                    <input type="file" name="image" id="blogImage" class="form-control" accept="image/*" onchange="previewLocalImage(this, 'blogImagePreview')">
                    <div id="blogImagePreview" style="margin-top: 10px;"></div>
                </div>
                
                <div class="form-group">
                    <label>AI Generated Image URL (Optional)</label>
                    <input type="text" name="ai_generated_image" id="blogAiImage" class="form-control" placeholder="https://..." oninput="previewAiImage(this)">
                    <div id="blogAiImagePreview" style="margin-top: 10px;"></div>
                </div>
            </div>
            
            {{-- Right Column: Publication & SEO Configuration --}}
            <div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="blogStatus" class="form-control">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Date Posted</label>
                        <input type="date" name="date_posted" id="blogDatePosted" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="margin: 0;">Reading Time (minutes)</label>
                        <span style="font-size: 0.74rem; color: var(--primary-color); font-weight: 600;"><i class="fa-solid fa-wand-magic-sparkles"></i> Auto-calculated</span>
                    </div>
                    <input type="number" name="reading_time" id="blogReadingTime" class="form-control" min="1" max="60" value="4">
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Title</label>
                    <input type="text" name="meta_title" id="blogMetaTitle" class="form-control" placeholder="Auto-filled from title if empty" oninput="updateSeoSnippetPreview()">
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Description</label>
                    <textarea name="meta_description" id="blogMetaDesc" class="form-control" rows="2" placeholder="Auto-filled from excerpt if empty" oninput="updateSeoSnippetPreview()"></textarea>
                </div>
                
                <div class="form-group">
                    <label>SEO Meta Keywords</label>
                    <input type="text" name="meta_keywords" id="blogMetaKeywords" class="form-control" placeholder="keyword1, keyword2, keyword3">
                </div>

                <div class="form-group">
                    <label>Canonical URL</label>
                    <input type="text" name="canonical_url" id="blogCanonicalUrl" class="form-control" placeholder="https://www.netcoder.in/blog/...">
                </div>

                {{-- Interactive Live SEO & Social Card Preview Tool --}}
                <div class="seo-preview-card" style="background: #f8fafc; border: 1.5px solid var(--border-color); border-radius: 12px; padding: 16px; margin-top: 14px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                        <span style="font-family: 'Outfit', sans-serif; font-size: 0.88rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-magnifying-glass-chart" style="color: var(--primary-color);"></i> SERP & Social Preview
                        </span>
                        <div style="display: inline-flex; background: #e2e8f0; padding: 2px; border-radius: 6px;">
                            <button type="button" class="preview-tab-btn active" id="tabGoogleBtn" onclick="switchSnippetTab('google')">Google</button>
                            <button type="button" class="preview-tab-btn" id="tabSocialBtn" onclick="switchSnippetTab('social')">Social Card</button>
                        </div>
                    </div>

                    {{-- Google Search Result Snippet --}}
                    <div id="googleSnippetCard" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; font-family: Arial, sans-serif;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <div style="width: 18px; height: 18px; border-radius: 50%; background: #ea580c; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 10px; font-weight: bold;">N</div>
                            <div style="font-size: 12px; color: #202124; line-height: 1;">Netcoder Technology</div>
                        </div>
                        <div style="font-size: 11px; color: #4d5156; margin-bottom: 4px;" id="serpUrlPreview">https://www.netcoder.in › blog › your-slug</div>
                        <div style="font-size: 16px; font-weight: 400; color: #1a0dab; line-height: 1.3; cursor: pointer; text-decoration: none;" id="serpTitlePreview">
                            Enter a blog title to see live Google preview...
                        </div>
                        <div style="font-size: 13px; color: #4d5156; line-height: 1.45; margin-top: 4px;" id="serpDescPreview">
                            Enter an excerpt or meta description to see how your article will be shown on Google search results...
                        </div>
                    </div>

                    {{-- Social Share Card (WhatsApp / X / LinkedIn) --}}
                    <div id="socialSnippetCard" style="display: none; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                        <div style="width: 100%; height: 110px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;" id="socialCardImageWrapper">
                            <i class="fa-regular fa-image" style="font-size: 2rem; color: #94a3b8;" id="socialPlaceholderIcon"></i>
                            <img id="socialCardImage" src="" alt="" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="padding: 10px 12px;">
                            <div style="font-size: 10px; text-transform: uppercase; color: #94a3b8; font-weight: 700;">NETCODER.IN</div>
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; margin: 3px 0;" id="socialCardTitle">Article Title</div>
                            <div style="font-size: 11px; color: #64748b; line-height: 1.4;" id="socialCardDesc">Article summary for social preview...</div>
                        </div>
                    </div>

                    {{-- Live SEO Health Indicators --}}
                    <div style="margin-top: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; font-size: 0.78rem;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="font-weight: 700; color: var(--text-main);">SEO Score:</span>
                            <span id="seoScoreBadge" style="background: #fef08a; color: #854d0e; padding: 2px 8px; border-radius: 12px; font-weight: 800;">50% Good</span>
                        </div>
                        <div style="color: var(--text-muted); display: flex; gap: 10px;">
                            <span id="seoTitleCheck"><i class="fa-solid fa-circle-dot"></i> Title: OK</span>
                            <span id="seoDescCheck"><i class="fa-solid fa-circle-dot"></i> Excerpt: OK</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <hr style="margin: 24px 0; border-color: var(--border-color);">
        
        {{-- Quill Editor for Main Content with Productivity Templates --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
            <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-pen-nib" style="color: var(--primary-color);"></i> Rich Article Editor
            </h4>
            <div style="display: flex; align-items: center; gap: 12px;">
                <span class="badge-wordcount" style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; color: #475569; border: 1px solid var(--border-color);">
                    <i class="fa-solid fa-font"></i> <span id="wordCount">0</span> words
                </span>
                <span style="background: rgba(234, 88, 12, 0.1); color: var(--primary-color); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700;">
                    <i class="fa-regular fa-clock"></i> <span id="calcReadTime">1</span> min read
                </span>
            </div>
        </div>
        
        {{-- Quick Content Insert Blocks Bar --}}
        <div class="editor-top-bar" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-bottom: none; border-radius: 10px 10px 0 0; padding: 9px 12px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
            <span style="font-size: 0.74rem; font-weight: 700; color: #64748b; margin-right: 4px; text-transform: uppercase;">Quick Blocks:</span>
            <button type="button" class="tb-btn" onclick="openNcTableModal('quillEditor')" title="Manual & Dummy Table Creator" style="font-size: 0.78rem; padding: 5px 10px; background: #fff7ed; border-color: #fdba74; color: #c2410c; font-weight: 700;">
                <i class="fa-solid fa-table"></i> Manual / Dummy Table
            </button>
            <button type="button" class="tb-btn" onclick="insertQuillSnippet('takeaways')" title="Key Takeaways Box" style="font-size: 0.78rem; padding: 4px 8px;">
                <i class="fa-solid fa-thumbtack" style="color: #3b82f6;"></i> Takeaways
            </button>
            <button type="button" class="tb-btn" onclick="insertQuillSnippet('tip')" title="Pro Tip Box" style="font-size: 0.78rem; padding: 4px 8px;">
                <i class="fa-solid fa-lightbulb" style="color: #10b981;"></i> Pro Tip
            </button>
            <button type="button" class="tb-btn" onclick="insertQuillSnippet('note')" title="Important Note" style="font-size: 0.78rem; padding: 4px 8px;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b;"></i> Warning
            </button>
            <button type="button" class="tb-btn" onclick="insertQuillSnippet('cta')" title="Course CTA Banner" style="font-size: 0.78rem; padding: 4px 8px;">
                <i class="fa-solid fa-bullhorn" style="color: #ff5532;"></i> Course CTA
            </button>
            <button type="button" class="tb-btn" onclick="insertQuillSnippet('code')" title="Code Snippet" style="font-size: 0.78rem; padding: 4px 8px;">
                <i class="fa-solid fa-code" style="color: #0f172a;"></i> Code
            </button>
        </div>
        
        <div class="form-group" style="margin-bottom: 0;">
            <div id="quillEditor" style="height: 420px; border-radius: 0 0 10px 10px; font-size: 1rem;"></div>
            <input type="hidden" name="content" id="quillContent">
        </div>
        
        <hr style="margin: 24px 0; border-color: var(--border-color);">
        
        {{-- Dynamic Sub-Sections Builder --}}
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
            <h4 style="font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-layer-group" style="color: var(--purple);"></i> Multi-Part Sections (Optional)
            </h4>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="button" class="btn-action-top" style="padding: 6px 14px; font-size: 0.82rem; background: #fff7ed; border-color: #fdba74; color: #c2410c;" onclick="addDataGridSection()">
                    <i class="fa-solid fa-table"></i> Add Data Grid Section
                </button>
                <button type="button" class="btn-action-top" style="padding: 6px 14px; font-size: 0.82rem;" onclick="addBlogSection()">
                    <i class="fa-solid fa-plus"></i> Add Sub-Section
                </button>
            </div>
        </div>
        
        <div id="blogSectionsContainer" style="display: flex; flex-direction: column; gap: 16px;">
            {{-- Dynamic sections rendered here --}}
        </div>
        
        {{-- Form Actions Bar --}}
        <div class="modal-foot" style="margin-top: 24px; padding: 18px 0 0; border-top: 1px solid var(--border-color); background: transparent; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn-action-top" onclick="resetBlogForm()"><i class="fa-solid fa-rotate-left"></i> Reset</button>
                <button type="button" class="btn-action-top" onclick="openAiModal()"><i class="fa-solid fa-wand-magic-sparkles"></i> AI Writer</button>
                <button type="button" class="btn-action-top" onclick="openFullscreenPreview()"><i class="fa-solid fa-eye"></i> Fullscreen Preview</button>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-publish" id="blogSubmitBtn"><i class="fa-solid fa-paper-plane"></i> Publish Article</button>
            </div>
        </div>
    </form>
</div>

<style>
    .preview-tab-btn {
        background: transparent;
        border: none;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 0.74rem;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .preview-tab-btn.active {
        background: #ffffff;
        color: var(--text-main);
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
</style>

<script>
    let quill = null;
    let isSlugLocked = false;
    const DRAFT_KEY = 'netcoder_blog_draft_v1';

    function escapeEditorAttr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    // Initialize Rich Article & Table Editor
    function initQuill() {
        if (typeof NetcoderRichEditor !== 'undefined' && !quill) {
            quill = new NetcoderRichEditor('#quillEditor', {
                key: 'quillEditor',
                placeholder: 'Write your comprehensive article content here... Click "Manual / Dummy Table" above or the Table button in the toolbar to build editable tables.'
            });
            window.quill = quill;

            quill.on('text-change', function() {
                document.getElementById('quillContent').value = quill.root.innerHTML;
                updateWordAndReadingTime();
                triggerAutoSaveDraft();
                updateSeoHealthScore();
            });
        }
    }
    
    // Live Word Count & Automatic Reading Time Calcu lation
    function updateWordAndReadingTime() {
        if (!quill) return;
        const text = quill.getText().trim();
        const words = text ? text.split(/\s+/).filter(Boolean).length : 0;
        
        document.getElementById('wordCount').textContent = words;
        
        // Average adult reading speed: 200 words per minute
        const readingTime = Math.max(1, Math.ceil(words / 200));
        document.getElementById('calcReadTime').textContent = readingTime;
        
        const readingInput = document.getElementById('blogReadingTime');
        if (readingInput && readingInput.dataset.manual !== 'true') {
            readingInput.value = readingTime;
        }
    }

    // Quick Insert Semantic Snippets (preserves full HTML without stripping tables/boxes)
    function insertQuillSnippet(type, targetKey = 'quillEditor') {
        const targetEditor = (window.ncEditors && window.ncEditors[targetKey]) || window.quill || quill;
        if (!targetEditor) return;

        let snippetHtml = '';
        if (type === 'takeaways') {
            snippetHtml = '<blockquote class="blog-callout blog-callout-info"><strong>&#128204; Key Takeaways:</strong><ul><li>Crucial point 1 here...</li><li>Crucial point 2 here...</li><li>Crucial point 3 here...</li></ul></blockquote><p><br></p>';
        } else if (type === 'tip') {
            snippetHtml = '<blockquote class="blog-callout blog-callout-tip"><strong>&#128161; Pro Tip:</strong> Always optimize your images and structure clean semantic headings for maximum performance.</blockquote><p><br></p>';
        } else if (type === 'note') {
            snippetHtml = '<blockquote class="blog-callout blog-callout-warning"><strong>&#9888;&#65039; Important Note:</strong> Make sure to verify all test requirements and backup databases before deploying updates.</blockquote><p><br></p>';
        } else if (type === 'table') {
            if (typeof openNcTableModal === 'function') {
                openNcTableModal(targetKey);
                return;
            }
        } else if (type === 'cta') {
            snippetHtml = '<div class="blog-cta-box"><h3>Ready to Launch Your Career in Tech?</h3><p>Join Netcoder Technology for job-oriented IT training with live industrial projects.</p><a href="/contact">Explore Programs &rarr;</a></div><p><br></p>';
        } else if (type === 'code') {
            snippetHtml = '<pre><code>// Your modern code snippet here\nfunction calculateSpeed() {\n    return true;\n}</code></pre><p><br></p>';
        }

        if (snippetHtml) {
            targetEditor.insertHtml(snippetHtml);
            updateWordAndReadingTime();
        }
    }

    // Title & Slug Synchronization
    function onTitleChanged() {
        const title = document.getElementById('blogTitle').value;
        const len = title.length;
        const badge = document.getElementById('titleLengthBadge');
        if (badge) {
            badge.textContent = `${len}/60`;
            badge.style.color = len >= 40 && len <= 60 ? '#16a34a' : (len > 60 ? '#ef4444' : '#64748b');
        }

        if (!isSlugLocked) {
            const slugInput = document.getElementById('blogSlug');
            const cleanSlug = title.toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            slugInput.value = cleanSlug;
        }

        updateSeoSnippetPreview();
        updateSeoHealthScore();
        triggerAutoSaveDraft();
    }

    function toggleSlugLock() {
        isSlugLocked = !isSlugLocked;
        const icon = document.getElementById('slugLockIcon');
        const text = document.getElementById('slugLockText');
        if (icon && text) {
            if (isSlugLocked) {
                icon.className = 'fa-solid fa-lock';
                text.textContent = 'Locked';
                text.style.color = '#ef4444';
            } else {
                icon.className = 'fa-solid fa-lock-open';
                text.textContent = 'Auto-Sync';
                text.style.color = 'var(--primary-color)';
                onTitleChanged();
            }
        }
    }

    function onSlugManualChange() {
        isSlugLocked = true;
        const icon = document.getElementById('slugLockIcon');
        const text = document.getElementById('slugLockText');
        if (icon && text) {
            icon.className = 'fa-solid fa-lock';
            text.textContent = 'Locked';
            text.style.color = '#ef4444';
        }
        updateSeoSnippetPreview();
        triggerAutoSaveDraft();
    }

    function onExcerptChanged() {
        const excerpt = document.getElementById('blogExcerpt').value;
        const len = excerpt.length;
        const badge = document.getElementById('excerptLengthBadge');
        if (badge) {
            badge.textContent = `${len}/160`;
            badge.style.color = len >= 110 && len <= 160 ? '#16a34a' : (len > 160 ? '#ef4444' : '#64748b');
        }
        updateSeoSnippetPreview();
        updateSeoHealthScore();
        triggerAutoSaveDraft();
    }

    // SEO Google SERP & Social Snippet Preview
    function updateSeoSnippetPreview() {
        const title = document.getElementById('blogMetaTitle')?.value || document.getElementById('blogTitle')?.value || 'Untitled Blog Post';
        const slug = document.getElementById('blogSlug')?.value || 'your-slug';
        const excerpt = document.getElementById('blogMetaDesc')?.value || document.getElementById('blogExcerpt')?.value || 'Article summary preview...';

        // Google SERP
        const serpTitle = document.getElementById('serpTitlePreview');
        const serpUrl = document.getElementById('serpUrlPreview');
        const serpDesc = document.getElementById('serpDescPreview');
        if (serpTitle) serpTitle.textContent = title + ' | Netcoder Technology';
        if (serpUrl) serpUrl.textContent = 'https://www.netcoder.in › blog › ' + slug;
        if (serpDesc) serpDesc.textContent = excerpt;

        // Social Card
        const socialTitle = document.getElementById('socialCardTitle');
        const socialDesc = document.getElementById('socialCardDesc');
        if (socialTitle) socialTitle.textContent = title;
        if (socialDesc) socialDesc.textContent = excerpt;
    }

    function switchSnippetTab(tab) {
        document.getElementById('tabGoogleBtn').classList.toggle('active', tab === 'google');
        document.getElementById('tabSocialBtn').classList.toggle('active', tab === 'social');
        document.getElementById('googleSnippetCard').style.display = tab === 'google' ? 'block' : 'none';
        document.getElementById('socialSnippetCard').style.display = tab === 'social' ? 'block' : 'none';
    }

    // SEO Score Calculator
    function updateSeoHealthScore() {
        let score = 0;
        const title = document.getElementById('blogTitle')?.value.trim() || '';
        const excerpt = document.getElementById('blogExcerpt')?.value.trim() || '';
        const content = quill ? quill.getText().trim() : '';
        const image = document.getElementById('blogImage')?.files[0] || document.getElementById('blogAiImage')?.value;

        if (title.length >= 20) score += 25;
        if (title.length >= 40 && title.length <= 65) score += 10;
        if (excerpt.length >= 80) score += 20;
        if (content.split(/\s+/).length >= 150) score += 25;
        if (image) score += 20;

        const badge = document.getElementById('seoScoreBadge');
        if (badge) {
            badge.textContent = `${score}% ` + (score >= 80 ? 'Excellent' : (score >= 50 ? 'Good' : 'Needs Work'));
            badge.style.background = score >= 80 ? '#dcfce7' : (score >= 50 ? '#fef08a' : '#fee2e2');
            badge.style.color = score >= 80 ? '#15803d' : (score >= 50 ? '#854d0e' : '#b91c1c');
        }
    }

    // Local Draft Auto-Save Engine
    let autoSaveTimeout = null;
    function triggerAutoSaveDraft() {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(saveLocalDraftNow, 2500);
    }

    function saveLocalDraftNow() {
        try {
            const draft = {
                title: document.getElementById('blogTitle')?.value || '',
                slug: document.getElementById('blogSlug')?.value || '',
                excerpt: document.getElementById('blogExcerpt')?.value || '',
                author: document.getElementById('blogAuthor')?.value || '',
                category: document.getElementById('blogCategory')?.value || '',
                tags: document.getElementById('blogTags')?.value || '',
                reading_time: document.getElementById('blogReadingTime')?.value || '4',
                date_posted: document.getElementById('blogDatePosted')?.value || '',
                content: quill ? quill.root.innerHTML : '',
                timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            };
            
            if (draft.title || draft.excerpt || (draft.content && draft.content.length > 20)) {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
                const txt = document.getElementById('autoSaveText');
                if (txt) txt.textContent = `Draft saved (${draft.timestamp})`;
            }
        } catch(e) {}
    }

    function checkLocalDraftRecovery() {
        try {
            const saved = localStorage.getItem(DRAFT_KEY);
            if (saved) {
                const data = JSON.parse(saved);
                if (data.title || data.content) {
                    const alertEl = document.getElementById('draftRecoveryAlert');
                    const timeEl = document.getElementById('draftSaveTime');
                    if (alertEl && timeEl) {
                        timeEl.textContent = data.timestamp || 'earlier session';
                        alertEl.style.display = 'flex';
                    }
                }
            }
        } catch(e) {}
    }

    function restoreLocalDraft() {
        try {
            const saved = localStorage.getItem(DRAFT_KEY);
            if (!saved) return;
            const data = JSON.parse(saved);

            if (data.title) document.getElementById('blogTitle').value = data.title;
            if (data.slug) document.getElementById('blogSlug').value = data.slug;
            if (data.excerpt) document.getElementById('blogExcerpt').value = data.excerpt;
            if (data.author) document.getElementById('blogAuthor').value = data.author;
            if (data.category) document.getElementById('blogCategory').value = data.category;
            if (data.tags) document.getElementById('blogTags').value = data.tags;
            if (data.reading_time) document.getElementById('blogReadingTime').value = data.reading_time;
            if (data.date_posted) document.getElementById('blogDatePosted').value = data.date_posted;
            
            if (quill && data.content) {
                quill.clipboard.dangerouslyPasteHTML(data.content);
                document.getElementById('quillContent').value = data.content;
            }

            document.getElementById('draftRecoveryAlert').style.display = 'none';
            onTitleChanged();
            onExcerptChanged();
            syncLivePreview();
        } catch(e) {}
    }

    function discardLocalDraft() {
        localStorage.removeItem(DRAFT_KEY);
        document.getElementById('draftRecoveryAlert').style.display = 'none';
    }

    // Local image previewer
    function previewLocalImage(input, previewId) {
        const preview = document.getElementById(previewId);
        const socialImg = document.getElementById('socialCardImage');
        const socialPlaceholder = document.getElementById('socialPlaceholderIcon');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Selected image preview" style="max-width: 220px; max-height: 140px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: cover;">';
                if (socialImg) {
                    socialImg.src = e.target.result;
                    socialImg.style.display = 'block';
                    if (socialPlaceholder) socialPlaceholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
            if (socialImg) socialImg.style.display = 'none';
            if (socialPlaceholder) socialPlaceholder.style.display = 'block';
        }
    }

    function previewAiImage(input) {
        const preview = document.getElementById('blogAiImagePreview');
        const socialImg = document.getElementById('socialCardImage');
        const socialPlaceholder = document.getElementById('socialPlaceholderIcon');

        if (input.value) {
            preview.innerHTML = '<img src="' + input.value + '" alt="Selected image preview" style="max-width: 220px; max-height: 140px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: cover;" onerror="this.style.display=\'none\'">';
            if (socialImg) {
                socialImg.src = input.value;
                socialImg.style.display = 'block';
                if (socialPlaceholder) socialPlaceholder.style.display = 'none';
            }
        } else {
            preview.innerHTML = '';
        }
    }

    // Dynamic Sections Manager
    let sectionCounter = 0;
    const sectionQuills = [];
    
    function createSectionQuill(editorId, hiddenInputId) {
        if (typeof NetcoderRichEditor === 'undefined') return null;
        const q = new NetcoderRichEditor(`#${editorId}`, {
            key: editorId,
            compact: true,
            placeholder: 'Write section content (supports headings, lists, and editable tables)...'
        });
        const host = document.getElementById(editorId);
        if (host) host._editor = q;
        q.on('text-change', function() {
            const hiddenInput = document.getElementById(hiddenInputId);
            if (hiddenInput) hiddenInput.value = q.root.innerHTML;
            if (typeof triggerDebouncedPreview === 'function') triggerDebouncedPreview();
        });
        return q;
    }
    
    function addBlogSection(sectionData = null) {
        const container = document.getElementById('blogSectionsContainer');
        const index = sectionCounter++;
        const sectionId = `blogSection_${index}`;
        
        const rawTitle = (sectionData?.title || '').replace(/<\/?h[1-6][^>]*>/gi, '');
        const headingType = sectionData?.heading_type || 'h2';
        const content = sectionData?.content || '';
        const videoUrl = sectionData?.video_url || '';
        
        const sectionHtml = `
            <div id="${sectionId}" class="section-card section-block-item" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: 12px; padding: 16px; position: relative;">
                <div class="section-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; gap: 12px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; flex: 1;">
                        <span class="section-number" style="background: var(--primary-gradient); color: white; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">${index + 1}</span>
                        <input type="text" name="section_titles[]" class="form-control" style="flex: 1; min-width: 200px; max-width: 400px;" placeholder="Section Title (e.g. 1. Introduction)" value="${escapeEditorAttr(rawTitle)}" oninput="if(typeof triggerDebouncedPreview==='function')triggerDebouncedPreview()" required>
                        <select name="section_heading_types[]" class="form-control" style="width: auto; min-width: 90px;">
                            <option value="h2" ${headingType === 'h2' ? 'selected' : ''}>H2</option>
                            <option value="h3" ${headingType === 'h3' ? 'selected' : ''}>H3</option>
                            <option value="h4" ${headingType === 'h4' ? 'selected' : ''}>H4</option>
                        </select>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="tb-btn" onclick="moveSectionUp(this)" title="Move Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="tb-btn" onclick="moveSectionDown(this)" title="Move Down"><i class="fa-solid fa-arrow-down"></i></button>
                        <button type="button" class="tb-btn" onclick="removeBlogSection(this)" title="Remove" style="color: #ef4444; border-color: #fecaca;"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
                
                <div class="form-group" style="margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                        <label style="margin: 0;">Section Body Content</label>
                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                            <button type="button" class="tb-btn" onclick="openNcTableModal('sectionEditor_${index}')" style="font-size: 0.75rem; padding: 3px 9px; background: #fff7ed; border-color: #fdba74; color: #c2410c; font-weight: 700;">
                                <i class="fa-solid fa-table"></i> Manual / Dummy Data Grid Table
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('takeaways', 'sectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-thumbtack" style="color: #3b82f6;"></i> Takeaways
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('tip', 'sectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-lightbulb" style="color: #10b981;"></i> Pro Tip
                            </button>
                            <button type="button" class="tb-btn" onclick="insertQuillSnippet('code', 'sectionEditor_${index}')" style="font-size: 0.74rem; padding: 3px 8px;">
                                <i class="fa-solid fa-code" style="color: #0f172a;"></i> Code
                            </button>
                        </div>
                    </div>
                    <div id="sectionEditor_${index}" class="section-quill-editor" style="height: 220px;"></div>
                    <input type="hidden" name="section_contents[]" class="section-content-input" id="section_content_${index}">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Optional Video URL (YouTube embed)</label>
                        <input type="text" name="section_video_urls[]" class="form-control" placeholder="https://www.youtube.com/embed/..." value="${escapeEditorAttr(videoUrl)}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Section Visual Image</label>
                        <input type="file" name="section_images[]" class="form-control" accept="image/*" onchange="previewLocalImage(this, 'sectionImagePreview_${index}')">
                        <div id="sectionImagePreview_${index}" style="margin-top: 8px;"></div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', sectionHtml);
        
        const sq = createSectionQuill(`sectionEditor_${index}`, `section_content_${index}`);
        sectionQuills[index] = sq;
        if (sq && content) {
            sq.clipboard.dangerouslyPasteHTML(content);
            const inp = document.getElementById(`section_content_${index}`);
            if (inp) inp.value = sq.root.innerHTML;
        }
        
        updateSectionNumbers();
        return `sectionEditor_${index}`;
    }

    function addDataGridSection() {
        const editorKey = addBlogSection({
            title: 'Structured Comparison & Data Grid',
            heading_type: 'h2',
            content: ''
        });
        if (editorKey && typeof openNcTableModal === 'function') {
            openNcTableModal(editorKey);
        }
    }
    
    function removeBlogSection(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`blogSection_${target}`)
            : target?.closest('.section-card');
        if (section) section.remove();
        updateSectionNumbers();
        if (typeof triggerDebouncedPreview === 'function') triggerDebouncedPreview();
    }
    
    function moveSectionUp(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`blogSection_${target}`)
            : target?.closest('.section-card');
        const prev = section?.previousElementSibling;
        if (prev && prev.classList.contains('section-card')) {
            section.parentNode.insertBefore(section, prev);
            updateSectionNumbers();
            if (typeof triggerDebouncedPreview === 'function') triggerDebouncedPreview();
        }
    }
    
    function moveSectionDown(target) {
        const section = typeof target === 'number'
            ? document.getElementById(`blogSection_${target}`)
            : target?.closest('.section-card');
        const next = section?.nextElementSibling;
        if (next && next.classList.contains('section-card')) {
            section.parentNode.insertBefore(next, section);
            updateSectionNumbers();
            if (typeof triggerDebouncedPreview === 'function') triggerDebouncedPreview();
        }
    }
    
    function updateSectionNumbers() {
        const sections = document.querySelectorAll('#blogSectionsContainer .section-card');
        sections.forEach((section, i) => {
            const numberEl = section.querySelector('.section-number');
            if (numberEl) numberEl.textContent = i + 1;
        });
    }

    function resetBlogForm() {
        if (confirm('Are you sure you want to reset the form? Unsaved changes will be cleared.')) {
            document.getElementById('blogForm').reset();
            document.getElementById('blogSlug').value = '';
            document.getElementById('blogDatePosted').value = '{{ now()->format('Y-m-d') }}';
            document.getElementById('blogReadingTime').value = '4';
            document.getElementById('blogImagePreview').innerHTML = '';
            document.getElementById('blogAiImagePreview').innerHTML = '';
            document.getElementById('blogSectionsContainer').innerHTML = '';
            sectionCounter = 0;
            sectionQuills.length = 0;
            if (quill) {
                quill.setContents([]);
                updateWordAndReadingTime();
            }
            discardLocalDraft();
            onTitleChanged();
            onExcerptChanged();
            syncLivePreview();
        }
    }

    function handleBlogSubmit(event) {
        const btn = document.getElementById('blogSubmitBtn');
        if (quill) {
            document.getElementById('quillContent').value = quill.root.innerHTML;
        }

        // Sync all dynamic sections reliably in DOM order
        document.querySelectorAll('#blogSectionsContainer .section-card').forEach(card => {
            const editorHost = card.querySelector('.section-quill-editor');
            const hiddenInput = card.querySelector('.section-content-input');
            if (editorHost && editorHost._editor && hiddenInput) {
                hiddenInput.value = editorHost._editor.root.innerHTML;
            }
        });

        // Clear local draft on successful submission
        discardLocalDraft();
        setButtonLoading(btn, true);
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        initQuill();
        checkLocalDraftRecovery();
        updateSeoSnippetPreview();
        updateSeoHealthScore();
    });
</script>