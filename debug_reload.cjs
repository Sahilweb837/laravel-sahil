const { spawn } = require('child_process');
const http = require('http');
const fs = require('fs');

async function run() {
    const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
    const port = 9557;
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
        console.log('No chrome list');
        chrome.kill();
        return;
    }

    const page = list.find(p => p.url.includes('8000') || p.type === 'page');
    const ws = new WebSocket(page.webSocketDebuggerUrl);

    let logs = [];
    ws.onmessage = (e) => {
        const d = JSON.parse(e.data);
        if (d.method === 'Console.messageAdded') {
            logs.push(`[CONSOLE ${d.params.message.level}] ${d.params.message.text}`);
        }
        if (d.method === 'Runtime.exceptionThrown') {
            logs.push(`[EXCEPTION] ${d.params.exceptionDetails.text} ${d.params.exceptionDetails.exception?.description || ''}`);
        }
        if (d.id >= 100 && d.result?.result?.value !== undefined) {
            console.log(`EVAL ${d.id}:`, d.result.result.value);
        }
    };

    const send = (method, params = {}, id = undefined) => {
        return new Promise(resolve => {
            const msgId = id || Math.floor(Math.random() * 100000);
            const handler = (e) => {
                const res = JSON.parse(e.data);
                if (res.id === msgId) {
                    ws.removeEventListener('message', handler);
                    resolve(res.result);
                }
            };
            ws.addEventListener('message', handler);
            ws.send(JSON.stringify({ id: msgId, method, params }));
        });
    };

    ws.onopen = async () => {
        await send('Runtime.enable');
        await send('Page.enable');
        await send('Console.enable');

        console.log('Connected! Waiting 2s for page load...');
        await new Promise(r => setTimeout(r, 2000));

        let res = await send('Runtime.evaluate', {
            expression: `({
                url: window.location.href,
                preloaderVisible: !document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                preloaderDisplay: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).display,
                preloaderVisibility: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).visibility,
                preloaderOpacity: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).opacity,
                hasSwiper: typeof Swiper !== 'undefined',
                hasDemoModal: !!document.getElementById('demoClassModal'),
                hasOpenBox: typeof window.openBox === 'function',
                hasInitPageComponents: typeof window.initPageComponents === 'function'
            })`,
            returnByValue: true
        });
        console.log('Initial page state:', res.result.value);

        console.log('\n--- NOW RELOADING PAGE ---');
        await send('Page.reload');
        
        // Wait 500ms (during reload / preloader phase)
        await new Promise(r => setTimeout(r, 500));
        let duringReload = await send('Runtime.evaluate', {
            expression: `({
                readyState: document.readyState,
                preloaderVisible: !document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                preloaderOpacity: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).opacity,
            })`,
            returnByValue: true
        });
        console.log('During reload (500ms):', duringReload.result?.value);

        // Wait 2000ms (after reload, preloader should be hidden!)
        await new Promise(r => setTimeout(r, 2000));
        let afterReload = await send('Runtime.evaluate', {
            expression: `({
                readyState: document.readyState,
                preloaderVisible: !document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                preloaderVisibility: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).visibility,
                preloaderOpacity: window.getComputedStyle(document.getElementById('nc-skeleton-preloader') || document.body).opacity,
                hasInitPageComponents: typeof window.initPageComponents === 'function'
            })`,
            returnByValue: true
        });
        console.log('After reload (2500ms):', afterReload.result?.value);

        // Test on other pages: reload on /career
        console.log('\n--- NAVIGATING TO /career ---');
        await send('Page.navigate', { url: 'http://127.0.0.1:8000/career' });
        await new Promise(r => setTimeout(r, 2000));
        let careerInit = await send('Runtime.evaluate', {
            expression: `({
                url: window.location.href,
                preloaderVisible: !document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                swiperCount: document.querySelectorAll('.mySwiper').length,
                activeSwiper: !!document.querySelector('.mySwiper')?.swiper
            })`,
            returnByValue: true
        });
        console.log('Career page state:', careerInit.result?.value);

        console.log('\n--- RELOADING /career ---');
        await send('Page.reload');
        await new Promise(r => setTimeout(r, 2000));
        let careerReload = await send('Runtime.evaluate', {
            expression: `({
                url: window.location.href,
                preloaderVisible: !document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                swiperCount: document.querySelectorAll('.mySwiper').length,
                activeSwiper: !!document.querySelector('.mySwiper')?.swiper
            })`,
            returnByValue: true
        });
        console.log('Career page reload state:', careerReload.result?.value);

        console.log('\nCaptured Logs:\n', logs.join('\n'));

        ws.close();
        chrome.kill();
        process.exit(0);
    };
}
run();
