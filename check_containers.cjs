const fs = require('fs');
const path = require('path');

const htmlDir = 'c:\\all bacups\\collab\\netcoder-2026';
const files = fs.readdirSync(htmlDir).filter(f => f.endsWith('.html') || f.endsWith('.php'));

files.forEach(f => {
    const p = path.join(htmlDir, f);
    const content = fs.readFileSync(p, 'utf8');
    
    let matchIndex = content.indexOf('<div class="course-single container">');
    if (matchIndex === -1) {
        matchIndex = content.indexOf('class="course-single');
    }
    console.log(`${f}: match at index ${matchIndex}`);
});
