const { spawn } = require('child_process');
const http = require('http');

async function main() {
    const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
    const port = 9555;
    const chrome = spawn(chromePath, [
        '--headless=new',
        `--remote-debugging-port=${port}`,
        '--disable-gpu',
        '--no-sandbox',
        'http://127.0.0.1:8000/'
    ]);

    // Retry connecting to Chrome CDP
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

                setTimeout(() => {
                    ws.send(JSON.stringify({
                        id: 10,
                        method: "Runtime.evaluate",
                        params: {
                            expression: `JSON.stringify({
                                hasSwiper: typeof Swiper !== 'undefined',
                                url: window.location.href
                            })`
                        }
                    }));
                }, 1500);

                setTimeout(() => {
                    console.log('Clicking Career link...');
                    ws.send(JSON.stringify({
                        id: 20,
                        method: "Runtime.evaluate",
                        params: {
                            expression: `(function() {
                                const link = Array.from(document.querySelectorAll('a')).find(a => a.href.includes('/career'));
                                if (link) { link.click(); return 'Clicked ' + link.href; }
                                return 'Career link not found';
                            })()`
                        }
                    }));
                }, 2500);

                // Check state on /career after 3.5 seconds (gives 1s for skeleton and fetch)
                setTimeout(() => {
                    ws.send(JSON.stringify({
                        id: 30,
                        method: "Runtime.evaluate",
                        params: {
                            expression: `JSON.stringify({
                                url: window.location.href,
                                title: document.title,
                                hasSwiper: typeof Swiper !== 'undefined',
                                swiperEl: !!document.querySelector('.mySwiper'),
                                swiperInstance: !!document.querySelector('.mySwiper')?.swiper,
                                swiperSlides: document.querySelectorAll('.mySwiper .swiper-slide').length
                            })`
                        }
                    }));
                }, 6000);

                setTimeout(() => {
                    ws.close();
                    chrome.kill();
                    process.exit(0);
                }, 8000);
            };

            ws.onmessage = (event) => {
                const msg = JSON.parse(event.data);
                if (msg.id === 10 || msg.id === 20 || msg.id === 30) {
                    console.log(`[RESPONSE ${msg.id}]`, msg.result?.result?.value);
                }
                if (msg.method === "Runtime.exceptionThrown") {
                    console.log("[EXCEPTION]", msg.params.exceptionDetails.text, msg.params.exceptionDetails.exception?.description || '');
                }
            };
}
main();
