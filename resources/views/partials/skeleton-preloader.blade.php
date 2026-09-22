<!-- Full White & Orange Skeleton Preloader Overlay (Visible for 1s on initial load) -->
<div id="nc-skeleton-preloader" aria-hidden="true">
    <div class="sk-page-layout">
        <!-- 1. Header Skeleton -->
        <div class="sk-header">
            <div class="sk-header-logo sk-box"></div>
            <div class="sk-header-nav">
                <div class="sk-pill"></div>
                <div class="sk-pill"></div>
                <div class="sk-pill"></div>
                <div class="sk-pill"></div>
            </div>
            <div class="sk-header-btn sk-btn"></div>
        </div>

        <!-- 2. Hero Section Skeleton (Matches actual Hero layout) -->
        <div class="sk-hero-grid">
            <div class="sk-hero-copy">
                <div class="sk-eyebrow sk-pill"></div>
                <div class="sk-title-line-1 sk-line"></div>
                <div class="sk-title-line-2 sk-line"></div>
                <div class="sk-sub-1 sk-line"></div>
                <div class="sk-sub-2 sk-line"></div>
                <div class="sk-cta-row">
                    <div class="sk-cta-btn-primary sk-btn"></div>
                    <div class="sk-cta-btn-ghost sk-btn"></div>
                </div>
                <div class="sk-avatar-proof">
                    <div class="sk-avatar-stack">
                        <div class="sk-circle"></div>
                        <div class="sk-circle"></div>
                        <div class="sk-circle"></div>
                        <div class="sk-circle"></div>
                    </div>
                    <div class="sk-proof-text">
                        <div class="sk-line" style="width: 140px; height: 16px;"></div>
                        <div class="sk-line" style="width: 180px; height: 12px;"></div>
                    </div>
                </div>
                <div class="sk-trust-chips">
                    <div class="sk-trust-chip sk-pill"></div>
                    <div class="sk-trust-chip sk-pill"></div>
                    <div class="sk-trust-chip sk-pill"></div>
                </div>
            </div>

            <div class="sk-browser-mock">
                <div class="sk-browser-dots">
                    <div class="sk-circle"></div>
                    <div class="sk-circle"></div>
                    <div class="sk-circle"></div>
                </div>
                <div class="sk-browser-banner sk-thumb"></div>
                <div class="sk-browser-kicker sk-pill"></div>
                <div class="sk-browser-heading sk-line"></div>
                <div class="sk-browser-tags">
                    <div class="sk-browser-tag sk-pill"></div>
                    <div class="sk-browser-tag sk-pill"></div>
                </div>
            </div>
        </div>

        <!-- 3. Stats / Trust Bar Skeleton -->
        <div class="sk-stats-grid">
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
            <div class="sk-stat-item"><div class="sk-stat-num sk-box"></div><div class="sk-stat-label sk-line"></div></div>
        </div>

        <!-- 4. Section Heading Center Skeleton -->
        <div class="sk-section-header">
            <div class="sk-section-badge sk-pill"></div>
            <div class="sk-section-title sk-line"></div>
            <div class="sk-section-desc sk-line"></div>
        </div>

        <!-- 5. Course Cards Grid Skeleton -->
        <div class="sk-cards-grid">
            <div class="sk-course-card">
                <div class="sk-card-image sk-thumb"></div>
                <div class="sk-card-badge sk-pill"></div>
                <div class="sk-card-title sk-line"></div>
                <div class="sk-card-desc-1 sk-line"></div>
                <div class="sk-card-desc-2 sk-line"></div>
                <div class="sk-card-footer">
                    <div class="sk-line" style="width: 80px; height: 18px;"></div>
                    <div class="sk-card-btn sk-btn"></div>
                </div>
            </div>
            <div class="sk-course-card">
                <div class="sk-card-image sk-thumb"></div>
                <div class="sk-card-badge sk-pill"></div>
                <div class="sk-card-title sk-line"></div>
                <div class="sk-card-desc-1 sk-line"></div>
                <div class="sk-card-desc-2 sk-line"></div>
                <div class="sk-card-footer">
                    <div class="sk-line" style="width: 80px; height: 18px;"></div>
                    <div class="sk-card-btn sk-btn"></div>
                </div>
            </div>
            <div class="sk-course-card">
                <div class="sk-card-image sk-thumb"></div>
                <div class="sk-card-badge sk-pill"></div>
                <div class="sk-card-title sk-line"></div>
                <div class="sk-card-desc-1 sk-line"></div>
                <div class="sk-card-desc-2 sk-line"></div>
                <div class="sk-card-footer">
                    <div class="sk-line" style="width: 80px; height: 18px;"></div>
                    <div class="sk-card-btn sk-btn"></div>
                </div>
            </div>
        </div>

        <!-- 6. Alumni / Placed Students Slider Skeleton -->
        <div class="sk-alumni-row">
            <div class="sk-alumni-card"><div class="sk-alumni-avatar sk-circle"></div><div class="sk-alumni-name sk-line"></div><div class="sk-alumni-role sk-line"></div></div>
            <div class="sk-alumni-card"><div class="sk-alumni-avatar sk-circle"></div><div class="sk-alumni-name sk-line"></div><div class="sk-alumni-role sk-line"></div></div>
            <div class="sk-alumni-card"><div class="sk-alumni-avatar sk-circle"></div><div class="sk-alumni-name sk-line"></div><div class="sk-alumni-role sk-line"></div></div>
            <div class="sk-alumni-card"><div class="sk-alumni-avatar sk-circle"></div><div class="sk-alumni-name sk-line"></div><div class="sk-alumni-role sk-line"></div></div>
        </div>
    </div>
</div>
<script>
    (function () {
        var p = document.getElementById('nc-skeleton-preloader');
        if (!p) return;
        var startTime = Date.now();
        var minVisibleMs = 700; // Keep shining skeleton visible long enough to enjoy the smooth orange/white shimmer

        function dismissPreloader() {
            var elapsed = Date.now() - startTime;
            var remaining = Math.max(0, minVisibleMs - elapsed);
            setTimeout(function () {
                p.classList.add('sk-hidden');
                setTimeout(function () {
                    p.style.display = 'none';
                }, 400);
            }, remaining);
        }

        if (document.readyState === 'complete') {
            dismissPreloader();
        } else {
            window.addEventListener('load', dismissPreloader, { once: true });
            document.addEventListener('DOMContentLoaded', dismissPreloader, { once: true });
            setTimeout(dismissPreloader, 1500); // Safety fallback so user is never blocked
        }
    })();
</script>
