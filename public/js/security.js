/**
 * Netcoder Technology - Client Security & Anti-Inspection Suite
 * Protects site assets, blocks DevTools shortcuts, disables right-click,
 * suppresses console outputs, and prevents source inspection.
 */
(function () {
    "use strict";

    // 1. Console Blocker & Suppressor
    try {
        const noop = function () {};
        const consoleMethods = [
            "log", "debug", "info", "warn", "error", "table", "trace",
            "dir", "dirxml", "group", "groupCollapsed", "groupEnd",
            "time", "timeLog", "timeEnd", "exception", "assert", "profile", "profileEnd"
        ];
        consoleMethods.forEach(function (method) {
            if (window.console && window.console[method]) {
                window.console[method] = noop;
            }
        });
        setInterval(function () {
            try {
                if (window.console && typeof window.console.clear === "function") {
                    window.console.clear();
                }
            } catch (e) {}
        }, 800);
    } catch (e) {}

    // 2. Disable Right-Click Context Menu
    document.addEventListener("contextmenu", function (e) {
        // Allow right click inside input or textarea if needed, else prevent completely
        if (e.target.tagName !== "INPUT" && e.target.tagName !== "TEXTAREA") {
            e.preventDefault();
            return false;
        }
    }, { capture: true });

    // 3. Disable DevTools and View-Source Keyboard Shortcuts
    document.addEventListener("keydown", function (e) {
        // F12
        if (e.key === "F12" || e.keyCode === 123) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }

        // Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C, Ctrl+Shift+K
        if (e.ctrlKey && e.shiftKey) {
            const key = e.key ? e.key.toUpperCase() : "";
            if (key === "I" || key === "J" || key === "C" || key === "K") {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }

        // Ctrl+U (View Source), Ctrl+S (Save Page)
        if (e.ctrlKey) {
            const key = e.key ? e.key.toUpperCase() : "";
            if (key === "U" || key === "S") {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }

        // Mac Command + Option + I / J / C / U
        if (e.metaKey && e.altKey) {
            const key = e.key ? e.key.toUpperCase() : "";
            if (key === "I" || key === "J" || key === "C" || key === "U" || key === "K") {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }
    }, { capture: true });

    // 4. Disable Image Dragging
    document.addEventListener("dragstart", function (e) {
        if (e.target && e.target.nodeName === "IMG") {
            e.preventDefault();
            return false;
        }
    });

    // 5. Anti-Debugging & DevTools Detection Loop
    setInterval(function () {
        (function () {
            return false;
        })["constructor"]("debugger")();
    }, 1500);

})();
