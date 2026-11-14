<!-- ========================================================================= -->
<!-- NETCODER CLEAN SLIDE-OVER NOTIFICATION DRAWER                            -->
<!-- ========================================================================= -->

<!-- Backdrop Overlay -->
<div id="notifDrawerOverlay" class="notif-drawer-overlay" aria-hidden="true"></div>

<!-- Slide-over Drawer Panel -->
<aside id="notifSidebarDrawer"
       class="notif-sidebar-drawer"
       role="dialog"
       aria-modal="true"
       aria-labelledby="notifDrawerTitle"
       aria-hidden="true">

    <!-- Drawer Header -->
    <div class="notif-drawer-header">
        <div class="notif-header-title-box">
            <div class="notif-header-icon">
                <i class="fa-regular fa-bell"></i>
            </div>
            <div>
                <div style="display:flex; align-items:center; gap:8px;">
                    <h2 id="notifDrawerTitle" class="notif-drawer-title">Notifications</h2>
                    <span class="notif-header-badge" id="notifHeaderBadge" style="display:none;">0</span>
                </div>
                <p class="notif-drawer-subtitle">Class alerts &amp; course announcements</p>
            </div>
        </div>

        <div class="notif-header-actions">
            <button type="button"
                    class="notif-action-link"
                    id="notifMarkAllReadBtn"
                    title="Mark all notifications as read">
                <i class="fa-solid fa-check-double"></i> Mark all read
            </button>
            <button type="button"
                    class="notif-close-btn"
                    id="notifCloseBtn"
                    title="Close"
                    aria-label="Close notifications">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <!-- Filter Tabs & Quick Clear -->
    <div class="notif-toolbar">
        <div class="notif-filter-tabs">
            <button type="button" class="notif-tab-btn active" data-filter="all" id="notifTabAll">
                All <span class="notif-tab-count" id="notifTabAllCount">0</span>
            </button>
            <button type="button" class="notif-tab-btn" data-filter="unread" id="notifTabUnread">
                Unread <span class="notif-tab-count" id="notifTabUnreadCount">0</span>
            </button>
        </div>
        <button type="button" class="notif-clear-btn" id="notifClearAllBtn" title="Clear all notifications">
            <i class="fa-regular fa-trash-can"></i> Clear
        </button>
    </div>

    <!-- Scrollable Notification Body -->
    <div class="notif-drawer-body" id="notifDrawerBody">
        <!-- Simple Loading State -->
        <div class="notif-loader-box" id="notifSkeletonLoader">
            <div class="notif-loader-spinner"></div>
            <span>Loading notifications...</span>
        </div>

        <!-- Notification Items List -->
        <div class="notif-list" id="notifItemsList" style="display: none;"></div>

        <!-- Clean Empty State -->
        <div class="notif-empty-state" id="notifEmptyState" style="display: none;">
            <div class="notif-empty-icon-box">
                <i class="fa-regular fa-bell-slash"></i>
            </div>
            <h3 class="notif-empty-title">No notifications</h3>
            <p class="notif-empty-desc">
                You're all caught up! New class schedules, course updates, and announcements will appear right here.
            </p>
        </div>
    </div>
</aside>

<!-- ========================================================================= -->
<!-- CLEAN STYLES                                                              -->
<!-- ========================================================================= -->
<style>
/* Backdrop */
.notif-drawer-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
    z-index: 99998;
}
.notif-drawer-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Slide-over Drawer */
.notif-sidebar-drawer {
    position: fixed;
    top: 0;
    right: 0;
    width: 420px;
    max-width: 100vw;
    height: 100vh;
    height: 100dvh;
    background: #ffffff;
    box-shadow: -8px 0 30px rgba(15, 23, 42, 0.12);
    z-index: 99999;
    transform: translateX(100%);
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #1e293b;
    box-sizing: border-box;
}
.notif-sidebar-drawer.active {
    transform: translateX(0);
}

/* Header */
.notif-drawer-header {
    padding: 20px 22px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #f1f5f9;
    gap: 12px;
}
.notif-header-title-box {
    display: flex;
    align-items: center;
    gap: 12px;
}
.notif-header-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #fff5ed;
    color: #ff5532;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.notif-drawer-title {
    font-size: 17px;
    font-weight: 750;
    color: #0f172a;
    margin: 0;
    line-height: 1.2;
}
.notif-header-badge {
    background: #ff5532;
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 99px;
}
.notif-drawer-subtitle {
    font-size: 12px;
    color: #64748b;
    margin: 2px 0 0;
}
.notif-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.notif-action-link {
    background: transparent;
    border: none;
    color: #ff5532;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.15s ease;
    font-family: inherit;
}
.notif-action-link:hover {
    background: #fff5ed;
}
.notif-close-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.15s ease;
}
.notif-close-btn:hover {
    color: #0f172a;
    border-color: #cbd5e1;
    background: #f8fafc;
}

/* Toolbar */
.notif-toolbar {
    padding: 10px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
}
.notif-filter-tabs {
    display: flex;
    gap: 8px;
}
.notif-tab-btn {
    background: transparent;
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 5px 12px;
    font-size: 12.5px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.18s ease;
    font-family: inherit;
}
.notif-tab-btn:hover {
    color: #0f172a;
    background: #edf2f7;
}
.notif-tab-btn.active {
    background: #ffffff;
    color: #ff5532;
    border-color: #e2e8f0;
    font-weight: 700;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.notif-tab-count {
    font-size: 11px;
    background: #e2e8f0;
    color: #475569;
    padding: 1px 6px;
    border-radius: 99px;
}
.notif-tab-btn.active .notif-tab-count {
    background: #fff5ed;
    color: #ff5532;
}
.notif-clear-btn {
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 6px;
    transition: color 0.15s ease;
    font-family: inherit;
}
.notif-clear-btn:hover {
    color: #ef4444;
}

/* Drawer Body */
.notif-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 12px 16px;
    background: #ffffff;
}
.notif-loader-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 50px 20px;
    color: #94a3b8;
    font-size: 13px;
    gap: 12px;
}
.notif-loader-spinner {
    width: 28px;
    height: 28px;
    border: 3px solid #e2e8f0;
    border-top-color: #ff5532;
    border-radius: 50%;
    animation: notifSpin 0.7s linear infinite;
}
@keyframes notifSpin {
    to { transform: rotate(360deg); }
}

/* Notification Items List */
.notif-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.notif-card {
    padding: 14px 16px;
    border-radius: 12px;
    border: 1px solid #f1f5f9;
    background: #ffffff;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none !important;
    position: relative;
}
.notif-card:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
}
.notif-card.is-unread {
    background: #fffbf9;
    border-color: #ffe6de;
}
.notif-card.is-unread::before {
    content: '';
    position: absolute;
    left: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #ff5532;
}
.notif-card-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.notif-card-icon.orange { background: #fff5ed; color: #ff5532; }
.notif-card-icon.blue   { background: #eff6ff; color: #3b82f6; }
.notif-card-icon.green  { background: #ecfdf5; color: #10b981; }
.notif-card-content {
    flex: 1;
    min-width: 0;
}
.notif-card-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 3px;
    line-height: 1.35;
}
.notif-card-message {
    font-size: 12.5px;
    color: #64748b;
    margin: 0 0 6px;
    line-height: 1.45;
}
.notif-card-time {
    font-size: 11px;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Empty State */
.notif-empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px 24px;
}
.notif-empty-icon-box {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 16px;
}
.notif-empty-title {
    font-size: 16px;
    font-weight: 750;
    color: #0f172a;
    margin: 0 0 6px;
}
.notif-empty-desc {
    font-size: 13px;
    color: #64748b;
    margin: 0;
    line-height: 1.5;
    max-width: 280px;
}
</style>

<!-- ========================================================================= -->
<!-- JAVASCRIPT CONTROLLER                                                     -->
<!-- ========================================================================= -->
<script>
window.NetcoderNotif = {
    isOpen: false,
    notifications: [],
    currentFilter: 'all',

    init: function() {
        this.drawer = document.getElementById('notifSidebarDrawer');
        this.overlay = document.getElementById('notifDrawerOverlay');
        this.itemsList = document.getElementById('notifItemsList');
        this.emptyState = document.getElementById('notifEmptyState');
        this.loader = document.getElementById('notifSkeletonLoader');

        const self = this;

        // Close button
        const closeBtn = document.getElementById('notifCloseBtn');
        if (closeBtn) closeBtn.addEventListener('click', () => self.close());

        // Overlay click
        if (this.overlay) this.overlay.addEventListener('click', () => self.close());

        // Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && self.isOpen) self.close();
        });

        // Tabs
        const tabAll = document.getElementById('notifTabAll');
        const tabUnread = document.getElementById('notifTabUnread');
        if (tabAll) {
            tabAll.addEventListener('click', () => {
                self.currentFilter = 'all';
                tabAll.classList.add('active');
                if (tabUnread) tabUnread.classList.remove('active');
                self.render();
            });
        }
        if (tabUnread) {
            tabUnread.addEventListener('click', () => {
                self.currentFilter = 'unread';
                tabUnread.classList.add('active');
                if (tabAll) tabAll.classList.remove('active');
                self.render();
            });
        }

        // Mark all read
        const markAllBtn = document.getElementById('notifMarkAllReadBtn');
        if (markAllBtn) markAllBtn.addEventListener('click', () => self.markAllRead());

        // Clear all
        const clearAllBtn = document.getElementById('notifClearAllBtn');
        if (clearAllBtn) clearAllBtn.addEventListener('click', () => self.clearAll());

        // Bell button bindings
        this.bindTriggers();

        // Initial fetch
        this.fetch(true);
    },

    bindTriggers: function() {
        const self = this;
        const triggers = document.querySelectorAll('#lmsNotificationBell, .lms-bell-btn, [data-notification-trigger]');
        triggers.forEach(tr => {
            if (tr.getAttribute('data-notif-bound')) return;
            tr.setAttribute('data-notif-bound', 'true');
            tr.addEventListener('click', (e) => {
                e.preventDefault();
                self.toggle();
            });
        });
    },

    open: function() {
        if (!this.drawer) return;
        this.isOpen = true;
        this.drawer.classList.add('active');
        if (this.overlay) this.overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        this.fetch(false);
    },

    close: function() {
        if (!this.drawer) return;
        this.isOpen = false;
        this.drawer.classList.remove('active');
        if (this.overlay) this.overlay.classList.remove('active');
        document.body.style.overflow = '';
    },

    toggle: function() {
        if (this.isOpen) this.close();
        else this.open();
    },

    fetch: function(silent) {
        const self = this;
        if (!silent && this.loader && this.itemsList) {
            this.loader.style.display = 'flex';
            this.itemsList.style.display = 'none';
            if (this.emptyState) this.emptyState.style.display = 'none';
        }

        fetch('{{ route('api.notifications.index') }}', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                self.notifications = data.notifications || [];
                self.updateCounters(data.unread_count || 0);
                self.render();
            }
        })
        .catch(() => {
            self.render();
        })
        .finally(() => {
            if (self.loader) self.loader.style.display = 'none';
        });
    },

    updateCounters: function(unreadCount) {
        const total = this.notifications.length;
        const tabAllCount = document.getElementById('notifTabAllCount');
        const tabUnreadCount = document.getElementById('notifTabUnreadCount');
        const headerBadge = document.getElementById('notifHeaderBadge');
        const bellDot = document.getElementById('lmsBellDot');
        const bellCounter = document.getElementById('lmsBellCounter');

        if (tabAllCount) tabAllCount.textContent = total;
        if (tabUnreadCount) tabUnreadCount.textContent = unreadCount;

        if (headerBadge) {
            headerBadge.textContent = unreadCount;
            headerBadge.style.display = unreadCount > 0 ? 'inline-block' : 'none';
        }
        if (bellDot) {
            bellDot.style.display = unreadCount > 0 ? 'block' : 'none';
        }
        if (bellCounter) {
            bellCounter.textContent = unreadCount;
            bellCounter.style.display = unreadCount > 0 ? 'block' : 'none';
        }
    },

    render: function() {
        if (!this.itemsList || !this.emptyState) return;

        let list = this.notifications;
        if (this.currentFilter === 'unread') {
            list = list.filter(n => !n.is_read);
        }

        const unreadCount = this.notifications.filter(n => !n.is_read).length;
        this.updateCounters(unreadCount);

        if (!list || list.length === 0) {
            this.itemsList.style.display = 'none';
            this.itemsList.innerHTML = '';
            this.emptyState.style.display = 'flex';
            return;
        }

        this.emptyState.style.display = 'none';
        this.itemsList.style.display = 'flex';
        this.itemsList.innerHTML = '';

        const self = this;
        list.forEach(item => {
            const card = document.createElement('div');
            card.className = 'notif-card ' + (item.is_read ? 'is-read' : 'is-unread');
            card.setAttribute('data-id', item.id);

            const iconType = item.type || 'info';
            const iconClass = (iconType === 'live' || iconType === 'class') ? 'fa-video' : ((iconType === 'course' || iconType === 'lesson') ? 'fa-book-open' : 'fa-bell');
            const iconColor = (iconType === 'live' || iconType === 'class') ? 'green' : ((iconType === 'course') ? 'blue' : 'orange');

            card.innerHTML = `
                <div class="notif-card-icon ${iconColor}">
                    <i class="fa-solid ${iconClass}"></i>
                </div>
                <div class="notif-card-content">
                    <div class="notif-card-title">${escapeHtml(item.title || 'Notification')}</div>
                    <div class="notif-card-message">${escapeHtml(item.message || item.body || '')}</div>
                    <div class="notif-card-time">
                        <i class="fa-regular fa-clock" style="font-size:10px;"></i>
                        <span>${escapeHtml(item.time_ago || item.created_at || 'Just now')}</span>
                    </div>
                </div>
            `;

            card.addEventListener('click', () => {
                if (!item.is_read) {
                    self.markAsRead(item.id);
                }
                if (item.action_url) {
                    window.location.href = item.action_url;
                }
            });

            self.itemsList.appendChild(card);
        });
    },

    markAsRead: function(id) {
        const self = this;
        fetch('{{ route('api.notifications.mark-read') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ id: id })
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                const item = self.notifications.find(n => n.id == id);
                if (item) item.is_read = true;
                self.updateCounters(data.unread_count || 0);
                self.render();
            }
        });
    },

    markAllRead: function() {
        const self = this;
        fetch('{{ route('api.notifications.mark-read') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ id: 'all' })
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                self.notifications.forEach(n => n.is_read = true);
                self.updateCounters(0);
                self.render();
            }
        });
    },

    clearAll: function() {
        if (!confirm('Clear all notifications?')) return;
        const self = this;
        fetch('{{ route('api.notifications.clear') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data && data.success) {
                self.notifications = [];
                self.updateCounters(0);
                self.render();
            }
        });
    }
};

function escapeHtml(str) {
    if (!str) return '';
    return str.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

document.addEventListener('DOMContentLoaded', function() {
    window.NetcoderNotif.init();
});
</script>
