const { spawn } = require('child_process');
const http = require('http');

async function main() {
    const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
    const port = 9556;
    const chrome = spawn(chromePath, [
        '--headless=new',
        `--remote-debugging-port=${port}`,
        '--disable-gpu',
        '--no-sandbox',
        'http://127.0.0.1:8000/'
    ]);

    let list = null;
    for (let i = 0; i < 15; i++) {
        await new Promise(r => setTimeout(r, 600));
        try {
            const data = await new Promise((resolve, reject) => {
                http.get(`http://127.0.0.1:${port}/json/list`, res => {
                    let d = '';
                    res.on('data', c => d += c);
                    res.on('end', () => resolve(d));
                }).on('error', reject);
            });
            list = JSON.parse(data);
            if (list && list.length) break;
        } catch (e) {}
    }

    if (!list) {
        console.log('Failed to connect to Chrome');
        chrome.kill();
        return;
    }

    const page = list.find(p => p.url.includes('8000') || p.type === 'page');
    if (!page) {
        console.log('No page found');
        chrome.kill();
        return;
    }

    const ws = new WebSocket(page.webSocketDebuggerUrl);
    ws.onopen = () => {
        ws.send(JSON.stringify({ id: 1, method: "Runtime.enable" }));
        ws.send(JSON.stringify({ id: 2, method: "Page.enable" }));
        ws.send(JSON.stringify({ id: 3, method: "Console.enable" }));

        // Test 1: Initial page load
        setTimeout(() => {
            console.log('--- Checking state on initial load ---');
            ws.send(JSON.stringify({
                id: 10,
                method: "Runtime.evaluate",
                params: {
                    expression: `JSON.stringify({
                        title: document.title,
                        preloaderHidden: document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                        hasSwiper: typeof Swiper !== 'undefined',
                        swiperCount: document.querySelectorAll('.swiper, .mySwiper').length,
                        activeSwipers: Array.from(document.querySelectorAll('.swiper, .mySwiper')).filter(s => !!s.swiper).length,
                        mobileMenuExists: !!document.getElementById('mobileMenu'),
                        demoModalExists: !!document.getElementById('demoClassModal')
                    })`
                }
            }));
        }, 1800);

        // Test 2: Reload the page!
        setTimeout(() => {
            console.log('--- Reloading page (Page.reload) ---');
            ws.send(JSON.stringify({ id: 20, method: "Page.reload" }));
        }, 3000);

        // Test 3: Check state after reload
        setTimeout(() => {
            console.log('--- Checking state after reload (at 1.5s post reload) ---');
            ws.send(JSON.stringify({
                id: 30,
                method: "Runtime.evaluate",
                params: {
                    expression: `JSON.stringify({
                        readyState: document.readyState,
                        preloaderExists: !!document.getElementById('nc-skeleton-preloader'),
                        preloaderClasses: document.getElementById('nc-skeleton-preloader')?.className,
                        preloaderHidden: document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                        hasSwiper: typeof Swiper !== 'undefined',
                        swiperCount: document.querySelectorAll('.swiper, .mySwiper').length,
                        activeSwipers: Array.from(document.querySelectorAll('.swiper, .mySwiper')).filter(s => !!s.swiper).length
                    })`
                }
            }));
        }, 5500);

        // Test 4: Navigate to /career via Page.navigate (simulate full page reload/direct entry to /career)
        setTimeout(() => {
            console.log('--- Direct load /career (simulate reload on /career) ---');
            ws.send(JSON.stringify({
                id: 40,
                method: "Page.navigate",
                params: { url: "http://127.0.0.1:8000/career" }
            }));
        }, 6500);

        // Check career state
        setTimeout(() => {
            console.log('--- Checking state on /career ---');
            ws.send(JSON.stringify({
                id: 50,
                method: "Runtime.evaluate",
                params: {
                    expression: `JSON.stringify({
                        url: window.location.href,
                        preloaderHidden: document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                        swiperCount: document.querySelectorAll('.swiper, .mySwiper').length,
                        activeSwipers: Array.from(document.querySelectorAll('.swiper, .mySwiper')).filter(s => !!s.swiper).length
                    })`
                }
            }));
        }, 8500);

        setTimeout(() => {
            ws.close();
            chrome.kill();
            process.exit(0);
        }, 10000);
    };

    ws.onmessage = (event) => {
        const msg = JSON.parse(event.data);
        if (msg.id && msg.result?.result?.value) {
            console.log(`[RESPONSE ${msg.id}]`, msg.result.result.value);
        }
        if (msg.method === "Runtime.exceptionThrown") {
            console.log("[EXCEPTION]", msg.params.exceptionDetails.text, msg.params.exceptionDetails.exception?.description || '');
        }
        if (msg.method === "Console.messageAdded") {
            console.log("[CONSOLE]", msg.params.message.level, msg.params.message.text);
        }
    };
}
main();
