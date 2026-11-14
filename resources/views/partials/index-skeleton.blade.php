<!-- SKELETON PRELOADER FOR NETCODER INDEX PAGE -->
<div id="nc-index-skeleton" class="nc-index-sk-wrapper" aria-hidden="true">
    <div class="nc-sk-container">
        <!-- 1. Navbar Skeleton -->
        <div class="nc-sk-navbar">
            <div class="nc-sk-brand nc-sk-shimmer"></div>
            <div class="nc-sk-menu-btn nc-sk-shimmer"></div>
        </div>

        <!-- 2. Hero Content Skeleton -->
        <div class="nc-sk-hero">
            <div class="nc-sk-badge nc-sk-shimmer"></div>
            <div class="nc-sk-title-1 nc-sk-shimmer"></div>
            <div class="nc-sk-title-2 nc-sk-shimmer"></div>
            <div class="nc-sk-desc nc-sk-shimmer"></div>
        </div>

        <!-- 3. Choice Cards Grid Skeleton -->
        <div class="nc-sk-grid">
            <!-- Card 1: Want to Learn -->
            <div class="nc-sk-card">
                <div class="nc-sk-card-title nc-sk-shimmer"></div>
                <div class="nc-sk-card-desc-1 nc-sk-shimmer"></div>
                <div class="nc-sk-card-desc-2 nc-sk-shimmer"></div>
                <div class="nc-sk-card-sub nc-sk-shimmer"></div>
                <div class="nc-sk-list">
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                </div>
                <div class="nc-sk-btn-primary nc-sk-shimmer"></div>
            </div>

            <!-- Card 2: Want to Build -->
            <div class="nc-sk-card">
                <div class="nc-sk-card-title nc-sk-shimmer"></div>
                <div class="nc-sk-card-desc-1 nc-sk-shimmer"></div>
                <div class="nc-sk-card-desc-2 nc-sk-shimmer"></div>
                <div class="nc-sk-card-sub nc-sk-shimmer"></div>
                <div class="nc-sk-list">
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                    <div class="nc-sk-list-item nc-sk-shimmer"></div>
                </div>
                <div class="nc-sk-btn-secondary nc-sk-shimmer"></div>
            </div>
        </div>
    </div>
</div>

<style>
/* ========================================================
   NETCODER EXACT INDEX SKELETON PRELOADER STYLES
======================================================== */
.nc-index-sk-wrapper {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background-color: #FFFFFF;
    background: #FFFFFF;
    overflow: hidden;
    padding: 30px 24px 60px 24px;
    display: flex;
    justify-content: center;
    pointer-events: none;
    transition: opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.24s ease;
}
.nc-index-sk-wrapper.is-hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}
.nc-sk-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
}
/* Shimmer base effect */
.nc-sk-shimmer {
    background: linear-gradient(
        90deg,
        #EAE7E1 0%,
        #FFEAE3 45%,
        #FFD5C8 55%,
        #EAE7E1 100%
    );
    background-size: 200% 100%;
    animation: ncSkeletonShimmer 1.6s infinite ease-in-out;
    border-radius: 8px;
}
@keyframes ncSkeletonShimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Navbar */
.nc-sk-navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 0 36px 0;
}
.nc-sk-brand {
    width: 160px;
    height: 38px;
    border-radius: 10px;
}
.nc-sk-menu-btn {
    width: 44px;
    height: 44px;
    border-radius: 12px;
}

/* Hero */
.nc-sk-hero {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 44px;
    padding: 0 16px;
}
.nc-sk-badge {
    width: 220px;
    height: 28px;
    border-radius: 50px;
    margin-bottom: 20px;
}
.nc-sk-title-1 {
    width: 80%;
    max-width: 480px;
    height: 44px;
    border-radius: 12px;
    margin-bottom: 12px;
}
.nc-sk-title-2 {
    width: 60%;
    max-width: 360px;
    height: 44px;
    border-radius: 12px;
    margin-bottom: 18px;
}
.nc-sk-desc {
    width: 70%;
    max-width: 520px;
    height: 18px;
    border-radius: 6px;
}

/* Choice Cards Grid */
.nc-sk-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
    width: 100%;
}
.nc-sk-card {
    background: #FFFFFF;
    border: 1px solid rgba(0, 0, 0, 0.06);
    border-radius: 36px;
    padding: 40px 36px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
    display: flex;
    flex-direction: column;
}
.nc-sk-card-title {
    width: 65%;
    height: 32px;
    border-radius: 8px;
    margin-bottom: 16px;
}
.nc-sk-card-desc-1 {
    width: 100%;
    height: 16px;
    border-radius: 4px;
    margin-bottom: 8px;
}
.nc-sk-card-desc-2 {
    width: 85%;
    height: 16px;
    border-radius: 4px;
    margin-bottom: 28px;
}
.nc-sk-card-sub {
    width: 45%;
    height: 16px;
    border-radius: 4px;
    margin-bottom: 16px;
}
.nc-sk-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 36px;
    flex-grow: 1;
}
.nc-sk-list-item {
    width: 75%;
    height: 14px;
    border-radius: 4px;
}
.nc-sk-btn-primary {
    width: 100%;
    height: 52px;
    border-radius: 12px;
    background: linear-gradient(
        90deg,
        rgba(255, 85, 50, 0.35) 0%,
        rgba(255, 120, 80, 0.6) 50%,
        rgba(255, 85, 50, 0.35) 100%
    );
    background-size: 200% 100%;
    animation: ncSkeletonShimmer 1.4s infinite linear;
}
.nc-sk-btn-secondary {
    width: 100%;
    height: 52px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .nc-index-sk-wrapper {
        padding: 18px 16px 40px 16px;
    }
    .nc-sk-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    .nc-sk-card {
        padding: 26px 20px;
        border-radius: 26px;
    }
    .nc-sk-title-1 {
        height: 32px;
    }
    .nc-sk-title-2 {
        height: 32px;
    }
}
</style>

<script>
(() => {
    let dismissed = false;
    function hideSkeleton() {
        if (dismissed) return;
        dismissed = true;
        const sk = document.getElementById("nc-index-skeleton");
        if (!sk) return;
        sk.classList.add("is-hidden");
        setTimeout(() => {
            sk.remove();
        }, 220);
    }

    if (document.readyState === "complete" || document.readyState === "interactive") {
        hideSkeleton();
    } else {
        document.addEventListener("DOMContentLoaded", hideSkeleton, { once: true });
        window.addEventListener("load", hideSkeleton, { once: true });
        // Immediate fallback: max 120ms to keep page interaction instantaneous
        setTimeout(hideSkeleton, 120);
    }
})();
</script>

