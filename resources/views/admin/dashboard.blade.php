 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Netcoder Admin | Rich Blogging CMS, AI Studio & Analytics</title>
    <!-- Google Fonts Outfit & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill Visual Rich Text Editor CSS & JS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Outfit', sans-serif;
            background: #f6f8fc;
            color: #1a2639;
            padding: 2rem 1.5rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* header section */
        .admin-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            gap: 1rem;
        }

        .logo-area h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.9rem;
            background: linear-gradient(135deg, #1e2b4f, #2d4b8e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-area h1 i {
            background: linear-gradient(135deg, #3b5bdb, #5f7fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2rem;
        }

        .badge-cms {
            background: #e8edff;
            color: #2d4b8e;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 30px;
            letter-spacing: 0.3px;
            border: 1px solid #cdd9ff;
            margin-left: 0.75rem;
        }

        .header-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            padding: 0.7rem 1.5rem;
            border-radius: 60px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.2s ease;
            background: white;
            color: #1a2639;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02), 0 2px 4px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f2;
        }

        .btn-primary {
            background: #1e2b4f;
            color: white;
            border: none;
            box-shadow: 0 8px 18px -6px rgba(30, 43, 79, 0.25);
        }

        .btn-primary i {
            color: #b8cbff;
        }

        .btn-primary:hover {
            background: #141f3a;
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -8px rgba(30, 43, 79, 0.4);
        }

        .btn:hover {
            background: #f9fbff;
            border-color: #cbd5e1;
        }

        .btn-primary:hover {
            background: #141f3a;
        }

        /* stats cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem 1.5rem;
            border-radius: 28px;
            box-shadow: 0 8px 24px rgba(0, 20, 50, 0.04);
            border: 1px solid #edf2f9;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-card:hover {
            border-color: #cdd9ff;
            box-shadow: 0 12px 28px -8px rgba(45, 75, 142, 0.12);
        }

        .stat-info h3 {
            font-size: 0.9rem;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 0.5rem;
            letter-spacing: 0.2px;
        }

        .stat-info .number {
            font-family: 'Outfit', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: #0b1c3a;
            line-height: 1;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            background: #f0f5ff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2d4b8e;
            font-size: 1.5rem;
        }

        /* main layout: blog list + editor */
        .cms-layout {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 1.8rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .cms-layout {
                grid-template-columns: 1fr;
            }
        }

        .panel {
            background: white;
            border-radius: 32px;
            box-shadow: 0 20px 40px -20px rgba(0, 20, 50, 0.15);
            border: 1px solid #edf2f9;
            padding: 1.8rem 1.6rem 2rem;
            transition: all 0.2s;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.8rem;
        }

        .panel-header h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1.5rem;
            color: #0b1c3a;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .panel-header h2 i {
            color: #3b5bdb;
            font-size: 1.4rem;
        }

        .badge-count {
            background: #eef3fe;
            padding: 0.35rem 1rem;
            border-radius: 60px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1e3a8a;
        }

        /* blog list */
        .blog-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .blog-item {
            background: #fafcff;
            border-radius: 24px;
            padding: 1.2rem 1.4rem;
            border: 1px solid #e6edf8;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            cursor: pointer;
        }

        .blog-item:hover {
            background: white;
            border-color: #b8cbff;
            box-shadow: 0 10px 20px -12px rgba(45, 75, 142, 0.25);
        }

        .blog-item.active {
            border-left: 6px solid #2d4b8e;
            background: #f5f9ff;
            border-radius: 24px 20px 20px 24px;
        }

        .blog-meta {
            flex: 1;
            min-width: 0;
        }

        .blog-meta h4 {
            font-weight: 600;
            font-size: 1rem;
            color: #0b1c3a;
            margin-bottom: 0.3rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .blog-meta .excerpt {
            font-size: 0.8rem;
            color: #5b6e8c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 240px;
        }

        .blog-actions {
            display: flex;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .icon-btn {
            background: transparent;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5d6f8f;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.15s;
            border: 1px solid transparent;
        }

        .icon-btn:hover {
            background: #eef3fe;
            color: #1e3a8a;
            border-color: #d0ddff;
        }

        .icon-btn.delete:hover {
            background: #fff0f0;
            color: #bc1c1c;
            border-color: #ffc9c9;
        }

        .empty-message {
            text-align: center;
            padding: 3rem 1rem;
            color: #8b9bb5;
            font-size: 0.95rem;
            background: #fafcff;
            border-radius: 24px;
            border: 1px dashed #cbd5e1;
        }

        /* editor panel */
        .editor-panel .panel-header h2 i {
            color: #8b5cf6;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e2b4f;
            margin-bottom: 0.5rem;
            letter-spacing: 0.2px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border-radius: 18px;
            border: 1.5px solid #e2eaf5;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            background: #fbfdff;
            transition: 0.15s;
            color: #0f1b33;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b5bdb;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 91, 219, 0.08);
        }

        .editor-container {
            border-radius: 20px;
            overflow: hidden;
            border: 1.5px solid #e2eaf5;
            background: #fbfdff;
            margin-bottom: 1.8rem;
        }

        .ql-toolbar {
            border: none !important;
            border-bottom: 1.5px solid #e2eaf5 !important;
            background: #f5f9ff;
            padding: 0.7rem 1rem !important;
        }

        .ql-container {
            border: none !important;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            min-height: 180px;
        }

        .ql-editor {
            min-height: 180px;
            padding: 1rem 1.2rem;
            color: #0f1b33;
        }

        .ql-editor.ql-blank::before {
            color: #9aaec9;
            font-style: normal;
        }

        .editor-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 0.5rem;
        }

        .btn-outline {
            background: transparent;
            border: 1.5px solid #d0ddeb;
            color: #2d3b5a;
        }

        .btn-outline:hover {
            background: #f5f9ff;
            border-color: #a5bbdd;
        }

        .btn-purple {
            background: #6d4aff;
            color: white;
            border: none;
            box-shadow: 0 8px 18px -6px rgba(109, 74, 255, 0.35);
        }

        .btn-purple:hover {
            background: #5a3bdf;
            transform: translateY(-1px);
        }

        .btn-danger-soft {
            background: #fff2f2;
            color: #b91c1c;
            border: 1px solid #ffc9c9;
        }

        .btn-danger-soft:hover {
            background: #ffe0e0;
            border-color: #ffa7a7;
        }

        .btn-sm {
            padding: 0.6rem 1.3rem;
            font-size: 0.85rem;
        }

        /* toast notification */
        .toast-message {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #0b1c3a;
            color: white;
            padding: 0.9rem 2rem;
            border-radius: 60px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.25);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            pointer-events: none;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .toast-message.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast-message i {
            color: #8bb3ff;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- header -->
        <div class="admin-header">
            <div class="logo-area">
                <h1>
                    <i class="fas fa-bolt"></i> Netcoder
                    <span class="badge-cms">BLOG CMS</span>
                </h1>
            </div>
            <div class="header-actions">
                <button class="btn" id="newPostBtn"><i class="fas fa-plus-circle"></i> New post</button>
                <button class="btn btn-primary" id="aiStudioBtn"><i class="fas fa-robot"></i> AI Studio</button>
            </div>
        </div>

        <!-- stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total posts</h3>
                    <div class="number" id="totalPostsStat">4</div>
                </div>
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Published</h3>
                    <div class="number" id="publishedStat">3</div>
                </div>
                <div class="stat-icon"><i class="fas fa-globe"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Drafts</h3>
                    <div class="number" id="draftsStat">1</div>
                </div>
                <div class="stat-icon"><i class="fas fa-pen-fancy"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>AI assists</h3>
                    <div class="number">12</div>
                </div>
                <div class="stat-icon"><i class="fas fa-magic"></i></div>
            </div>
        </div>

        <!-- main cms layout -->
        <div class="cms-layout">
            <!-- left panel: blog list -->
            <div class="panel">
                <div class="panel-header">
                    <h2><i class="fas fa-layer-group"></i> Blog posts</h2>
                    <span class="badge-count" id="listCountBadge">4 items</span>
                </div>
                <div class="blog-list" id="blogListContainer">
                    <!-- dynamic items injected by JS -->
                </div>
            </div>

            <!-- right panel: editor -->
            <div class="panel editor-panel">
                <div class="panel-header">
                    <h2><i class="fas fa-feather-alt"></i> <span id="editorModeLabel">Edit post</span></h2>
                    <span class="badge-count" id="editingIdLabel">ID: 1</span>
                </div>

                <form id="postForm" onsubmit="return false;">
                    <div class="form-group">
                        <label for="postTitle"><i class="fas fa-heading" style="margin-right:6px; color:#3b5bdb;"></i>Title</label>
                        <input type="text" id="postTitle" class="form-input" placeholder="Enter post title..." value="The Future of AI in Web Development">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-align-left" style="margin-right:6px; color:#3b5bdb;"></i>Content</label>
                        <div class="editor-container">
                            <div id="quillEditor"></div>
                        </div>
                    </div>

                    <div class="editor-actions">
                        <button type="button" class="btn btn-outline btn-sm" id="clearFormBtn"><i class="fas fa-undo-alt"></i> Clear</button>
                        <button type="button" class="btn btn-danger-soft btn-sm" id="deleteCurrentBtn"><i class="fas fa-trash-alt"></i> Delete</button>
                        <button type="button" class="btn btn-purple btn-sm" id="savePostBtn"><i class="fas fa-save"></i> Save post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- toast -->
    <div class="toast-message" id="toast"><i class="fas fa-check-circle"></i> <span id="toastText">Post saved</span></div>

    <script>
        (function() {
            // ---------- INIT QUILL ----------
            const quill = new Quill('#quillEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ 'header': 1 }, { 'header': 2 }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['link', 'image'],
                        ['clean']
                    ]
                },
                placeholder: 'Write your amazing blog content...',
            });

            // ---------- MOCK DATA (no SQL, pure client) ----------
            let posts = [
                { id: 1, title: 'The Future of AI in Web Development', content: '<p>AI is reshaping how we build the web. From code generation to intelligent UX, the future is now.</p><p>In this post, we explore tools like Copilot and beyond.</p>', status: 'published' },
                { id: 2, title: 'Mastering Quill Rich Text Editor', content: '<p>Quill offers a seamless WYSIWYG experience. Learn how to integrate it with your CMS.</p>', status: 'published' },
                { id: 3, title: '10 Advanced Laravel Tips', content: '<p>Eloquent, queues, and more. These tips will boost your Laravel workflow.</p><p>Number 7 will surprise you!</p>', status: 'published' },
                { id: 4, title: 'Draft: Upcoming CMS features', content: '<p>We are working on AI-powered content suggestions, real-time collaboration, and more.</p>', status: 'draft' }
            ];

            let currentEditId = 1; // default editing post id

            // DOM elements
            const blogListContainer = document.getElementById('blogListContainer');
            const postTitleInput = document.getElementById('postTitle');
            const editorModeLabel = document.getElementById('editorModeLabel');
            const editingIdLabel = document.getElementById('editingIdLabel');
            const totalPostsStat = document.getElementById('totalPostsStat');
            const publishedStat = document.getElementById('publishedStat');
            const draftsStat = document.getElementById('draftsStat');
            const listCountBadge = document.getElementById('listCountBadge');
            const toast = document.getElementById('toast');
            const toastText = document.getElementById('toastText');

            // helper: show toast
            function showToast(message, icon = 'fa-check-circle') {
                toastText.textContent = message;
                toast.querySelector('i').className = `fas ${icon}`;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2500);
            }

            // Update stats
            function updateStats() {
                const total = posts.length;
                const published = posts.filter(p => p.status === 'published').length;
                const drafts = posts.filter(p => p.status === 'draft').length;
                totalPostsStat.textContent = total;
                publishedStat.textContent = published;
                draftsStat.textContent = drafts;
                listCountBadge.textContent = `${total} items`;
            }

            // Render blog list
            function renderBlogList() {
                if (!blogListContainer) return;
                if (posts.length === 0) {
                    blogListContainer.innerHTML = `<div class="empty-message"><i class="fas fa-journal-whills" style="font-size:2rem; margin-bottom:1rem; opacity:0.5;"></i><br>No blog posts yet. Create your first post.</div>`;
                    return;
                }

                let html = '';
                posts.forEach(post => {
                    const isActive = post.id === currentEditId;
                    const excerpt = post.content.replace(/<[^>]*>/g, '').substring(0, 60) + (post.content.length > 60 ? '…' : '');
                    const statusClass = post.status === 'draft' ? 'fa-pen-fancy' : 'fa-globe';
                    html += `
                        <div class="blog-item ${isActive ? 'active' : ''}" data-id="${post.id}">
                            <div class="blog-meta">
                                <h4><i class="fas ${statusClass}" style="font-size:0.8rem; margin-right:6px; color:${post.status === 'draft' ? '#b45309' : '#2d4b8e'};"></i>${escapeHtml(post.title)}</h4>
                                <div class="excerpt">${escapeHtml(excerpt)}</div>
                            </div>
                            <div class="blog-actions">
                                <button class="icon-btn edit-btn" data-id="${post.id}" title="Edit post"><i class="fas fa-pen"></i></button>
                                <button class="icon-btn delete-btn" data-id="${post.id}" title="Delete post"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                    `;
                });
                blogListContainer.innerHTML = html;

                // attach click listeners to items (excluding buttons for now we use event delegation)
                document.querySelectorAll('.blog-item').forEach(item => {
                    item.addEventListener('click', (e) => {
                        // if clicked on icon button, ignore here (handled separately)
                        if (e.target.closest('.icon-btn')) return;
                        const id = parseInt(item.dataset.id);
                        loadPostToEditor(id);
                    });
                });

                // edit buttons
                document.querySelectorAll('.edit-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const id = parseInt(btn.dataset.id);
                        loadPostToEditor(id);
                    });
                });

                // delete buttons
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const id = parseInt(btn.dataset.id);
                        deletePostById(id);
                    });
                });
            }

            // simple escape
            function escapeHtml(text) {
                if (!text) return '';
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            // Load post into editor
            function loadPostToEditor(id) {
                const post = posts.find(p => p.id === id);
                if (!post) return;
                currentEditId = id;
                postTitleInput.value = post.title;
                quill.root.innerHTML = post.content;
                editorModeLabel.textContent = 'Edit post';
                editingIdLabel.textContent = `ID: ${post.id}`;
                renderBlogList(); // re-render to highlight active
            }

            // Delete post (by id) with confirmation
            function deletePostById(id) {
                const post = posts.find(p => p.id === id);
                if (!post) return;
                if (!confirm(`Delete "${post.title}" permanently?`)) return;

                // remove
                posts = posts.filter(p => p.id !== id);

                // if we deleted the currently edited post, reset editor
                if (currentEditId === id) {
                    if (posts.length > 0) {
                        loadPostToEditor(posts[0].id);
                    } else {
                        // no posts left
                        currentEditId = null;
                        postTitleInput.value = '';
                        quill.root.innerHTML = '';
                        editorModeLabel.textContent = 'New post';
                        editingIdLabel.textContent = 'ID: —';
                    }
                } else {
                    // if posts remain, re-render without changing editor
                }
                updateStats();
                renderBlogList();
                showToast('Post deleted', 'fa-trash-alt');
            }

            // Save current editor content (update or create)
            function saveCurrentPost() {
                const title = postTitleInput.value.trim();
                const content = quill.root.innerHTML;
                if (!title) {
                    alert('Please enter a title');
                    return;
                }

                if (currentEditId && posts.some(p => p.id === currentEditId)) {
                    // update existing
                    const post = posts.find(p => p.id === currentEditId);
                    post.title = title;
                    post.content = content;
                    // keep status (published or draft unchanged)
                    showToast('Post updated', 'fa-check-circle');
                } else {
                    // create new
                    const newId = posts.length ? Math.max(...posts.map(p => p.id)) + 1 : 1;
                    const newPost = {
                        id: newId,
                        title: title,
                        content: content,
                        status: 'draft', // default draft
                    };
                    posts.push(newPost);
                    currentEditId = newId;
                    editingIdLabel.textContent = `ID: ${newId}`;
                    showToast('New post created', 'fa-plus-circle');
                }
                updateStats();
                renderBlogList();
                // ensure active highlight
                loadPostToEditor(currentEditId); // resync (no harm)
            }

            // Delete current post from editor (by button)
            function deleteCurrentPost() {
                if (!currentEditId) {
                    alert('No post selected');
                    return;
                }
                const post = posts.find(p => p.id === currentEditId);
                if (!post) return;
                if (!confirm(`Delete "${post.title}"?`)) return;

                posts = posts.filter(p => p.id !== currentEditId);

                if (posts.length > 0) {
                    loadPostToEditor(posts[0].id);
                } else {
                    currentEditId = null;
                    postTitleInput.value = '';
                    quill.root.innerHTML = '';
                    editorModeLabel.textContent = 'New post';
                    editingIdLabel.textContent = 'ID: —';
                }
                updateStats();
                renderBlogList();
                showToast('Post deleted', 'fa-trash-alt');
            }

            // Clear form / new post mode
            function clearForm() {
                currentEditId = null;
                postTitleInput.value = '';
                quill.root.innerHTML = '';
                editorModeLabel.textContent = 'New post';
                editingIdLabel.textContent = 'ID: —';
                renderBlogList(); // remove active highlight
                showToast('Editor cleared', 'fa-eraser');
            }

            // Initialize with first post
            function init() {
                // Set first post as active
                if (posts.length > 0) {
                    currentEditId = posts[0].id;
                    postTitleInput.value = posts[0].title;
                    quill.root.innerHTML = posts[0].content;
                    editingIdLabel.textContent = `ID: ${posts[0].id}`;
                }
                updateStats();
                renderBlogList();

                // event listeners
                document.getElementById('savePostBtn').addEventListener('click', saveCurrentPost);
                document.getElementById('deleteCurrentBtn').addEventListener('click', deleteCurrentPost);
                document.getElementById('clearFormBtn').addEventListener('click', clearForm);

                document.getElementById('newPostBtn').addEventListener('click', () => {
                    clearForm();
                    // focus title
                    postTitleInput.focus();
                    showToast('Ready for new post', 'fa-pen');
                });

                document.getElementById('aiStudioBtn').addEventListener('click', () => {
                    showToast('AI Studio is a demo feature ✨', 'fa-robot');
                });
            }

            // start
            init();
        })();
    </script>
</body>
</html>