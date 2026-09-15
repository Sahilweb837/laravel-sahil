const { spawn } = require('child_process');
const http = require('http');

async function test() {
    const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
    const port = 9558;
    const chrome = spawn(chromePath, [
        '--headless=new',
        `--remote-debugging-port=${port}`,
        '--disable-gpu',
        '--no-sandbox',
        'http://127.0.0.1:8000/career'
    ]);

    let list = null;
    for (let i = 0; i < 20; i++) {
        await new Promise(r => setTimeout(r, 500));
        try {
            const data = await new Promise((resolve, reject) => {
                http.get(`http://127.0.0.1:${port}/json/list`, res => {
                    let d = '';
                    res.on('data', c => d += c);
                    res.on('end', () => resolve(d));
                }).on('error', reject);
            });
            list = JSON.parse(data);
            if (list && list.length && list.find(p => p.type === 'page' && p.url.includes('career'))) break;
        } catch (e) {}
    }

    const page = list.find(p => p.type === 'page' && p.url.includes('career')) || list[0];
    console.log('Selected Page:', page.url);
    const ws = new WebSocket(page.webSocketDebuggerUrl);

    ws.onmessage = (e) => {
        const d = JSON.parse(e.data);
        if (d.method === 'Console.messageAdded') {
            console.log('[CONSOLE]', d.params.message.level, d.params.message.text);
        }
        if (d.method === 'Runtime.exceptionThrown') {
            console.log('[EXCEPTION]', d.params.exceptionDetails.text, d.params.exceptionDetails.exception);
        }
    };

    const send = (method, params = {}) => {
        return new Promise(resolve => {
            const id = Math.floor(Math.random() * 1000000);
            const handler = (e) => {
                const res = JSON.parse(e.data);
                if (res.id === id) {
                    ws.removeEventListener('message', handler);
                    resolve(res.result);
                }
            };
            ws.addEventListener('message', handler);
            ws.send(JSON.stringify({ id, method, params }));
        });
    };

    ws.onopen = async () => {
        await send('Page.enable');
        await send('Runtime.enable');
        await send('Console.enable');

        console.log('Waiting 2.5s for initial load to stabilize...');
        await new Promise(r => setTimeout(r, 2500));

        let eval1 = await send('Runtime.evaluate', {
            expression: `({
                url: window.location.href,
                readyState: document.readyState,
                title: document.title,
                hasPreloader: !!document.getElementById('nc-skeleton-preloader'),
                preloaderClasses: document.getElementById('nc-skeleton-preloader')?.className,
                preloaderHidden: document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                hasSwiper: typeof Swiper !== 'undefined',
                mySwiperElements: document.querySelectorAll('.mySwiper').length,
                mySwiperInitialized: !!document.querySelector('.mySwiper')?.swiper,
                demoModalExists: !!document.getElementById('demoClassModal')
            })`,
            returnByValue: true
        });
        console.log('INITIAL LOAD (career):', eval1.result?.value);

        // NOW RELOAD
        console.log('\nReloading page via Page.reload...');
        await send('Page.reload');

        // Wait 3 seconds
        await new Promise(r => setTimeout(r, 3000));

        let eval2 = await send('Runtime.evaluate', {
            expression: `({
                url: window.location.href,
                readyState: document.readyState,
                title: document.title,
                hasPreloader: !!document.getElementById('nc-skeleton-preloader'),
                preloaderClasses: document.getElementById('nc-skeleton-preloader')?.className,
                preloaderHidden: document.getElementById('nc-skeleton-preloader')?.classList.contains('sk-hidden'),
                hasSwiper: typeof Swiper !== 'undefined',
                mySwiperElements: document.querySelectorAll('.mySwiper').length,
                mySwiperInitialized: !!document.querySelector('.mySwiper')?.swiper
            })`,
            returnByValue: true
        });
        console.log('AFTER RELOAD (3s later):', eval2.result?.value);

        ws.close();
        chrome.kill();
        process.exit(0);
    };
}
test();
