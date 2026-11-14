@php
    $flashToasts = [];

    if (session('status')) {
        $flashToasts[] = ['type' => 'success', 'message' => session('status')];
    }

    if (session('error')) {
        $flashToasts[] = ['type' => 'error', 'message' => session('error')];
    } elseif (isset($errors) && $errors->any()) {
        $flashToasts[] = ['type' => 'error', 'message' => $errors->first()];
    }
@endphp

@if ($flashToasts)
    <div class="flash-toasts" aria-label="Notifications">
        @foreach ($flashToasts as $toast)
            <section
                class="flash-toast flash-toast--{{ $toast['type'] }}"
                role="{{ $toast['type'] === 'error' ? 'alert' : 'status' }}"
                aria-atomic="true"
                @if ($toast['type'] === 'success') data-auto-dismiss @endif
            >
                <span class="flash-toast__icon" aria-hidden="true">
                    @if ($toast['type'] === 'success')
                        <svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 8v5m0 3h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @endif
                </span>
                <p class="flash-toast__message">{{ $toast['message'] }}</p>
                <button class="flash-toast__close" type="button" aria-label="Dismiss notification">×</button>
            </section>
        @endforeach
    </div>
    <style>
        .flash-toasts { position: fixed; z-index: 1000; top: 18px; right: 18px; display: grid; width: min(420px, calc(100vw - 36px)); gap: 10px; pointer-events: none; }
        .flash-toast { position: relative; display: grid; grid-template-columns: 34px minmax(0, 1fr) 28px; align-items: center; gap: 11px; overflow: hidden; min-height: 66px; padding: 13px 12px; border: 1px solid #dce3ec; border-radius: 14px; color: #263247; background: rgba(255,255,255,.98); box-shadow: 0 16px 44px rgba(15,23,42,.16); pointer-events: auto; animation: flash-toast-in .24s ease-out both; }
        .flash-toast--success { border-color: #b7ebd2; }
        .flash-toast--error { border-color: #fecaca; }
        .flash-toast__icon { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 11px; color: #07845a; background: #eafaf2; }
        .flash-toast--error .flash-toast__icon { color: #c23a2b; background: #fff0ed; }
        .flash-toast__icon svg { width: 19px; height: 19px; }
        .flash-toast__message { margin: 0; color: inherit; font: 600 13px/1.5 Inter, ui-sans-serif, system-ui, sans-serif; overflow-wrap: anywhere; }
        .flash-toast__close { display: grid; width: 28px; height: 28px; place-items: center; padding: 0; border: 0; border-radius: 8px; color: #748094; background: transparent; cursor: pointer; font: 400 23px/1 system-ui, sans-serif; }
        .flash-toast__close:hover, .flash-toast__close:focus-visible { color: #172033; background: #f1f4f8; outline: none; }
        @keyframes flash-toast-in { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 640px) { .flash-toasts { top: 10px; right: 10px; width: calc(100vw - 20px); } }
        @media (prefers-reduced-motion: reduce) { .flash-toast { animation: none; } }
    </style>
    <script>
        document.querySelectorAll('.flash-toast').forEach((toast) => {
            toast.querySelector('.flash-toast__close')?.addEventListener('click', () => toast.remove());

            if (!toast.hasAttribute('data-auto-dismiss')) return;

            let dismissTimer = window.setTimeout(() => toast.remove(), 6000);
            const pauseDismissal = () => window.clearTimeout(dismissTimer);
            const resumeDismissal = () => {
                window.clearTimeout(dismissTimer);
                dismissTimer = window.setTimeout(() => toast.remove(), 2500);
            };

            toast.addEventListener('mouseenter', pauseDismissal);
            toast.addEventListener('mouseleave', resumeDismissal);
            toast.addEventListener('focusin', pauseDismissal);
            toast.addEventListener('focusout', resumeDismissal);
        });
    </script>
@endif
