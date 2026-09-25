const fs = require('fs');

const indexHtml = fs.readFileSync('netcoder-2026/index.html', 'utf8');
const appBlade = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');

// Extract the header and side-menu from index.html
const startTag = '<header class="main-header">';
const endTag = '    <!-- side menu overlay backdrop -->\n'; // Actually let's just find exactly what we need

const lines = indexHtml.split('\n');
let headerStart = -1;
let sideMenuEnd = -1;

for (let i = 0; i < lines.length; i++) {
    if (lines[i].includes('<header class="main-header">')) {
        headerStart = i;
    }
    if (lines[i].includes('</div>') && lines[i-1] && lines[i-1].includes('</a>') && lines[i-3] && lines[i-3].includes('career.html')) {
        // Find the closing div of side-menu
    }
}

// A better way is using a robust string split
const htmlPart = indexHtml.split('<header class="main-header">')[1].split('<!-- MAIN CONTENT')[0].split('<!-- footer -->')[0].split('<script')[0];
// Wait, the end of side menu in index.html is:
//     </div>
// 
//     <div class="copyright">...
// Let's just find the closing tag manually.
let extracted = '<header class="main-header">' + indexHtml.split('<header class="main-header">')[1];
extracted = extracted.substring(0, extracted.indexOf('<!-- footer -->'));

// Remove any trailing content that isn't part of the side-menu.
extracted = extracted.substring(0, extracted.lastIndexOf('</div>') + 6);


// Convert links
extracted = extracted.replace(/href="([^"]+)"/g, (match, url) => {
    if (url.startsWith('http') || url.startsWith('#') || url.startsWith('tel') || url.startsWith('mailto')) {
        return match;
    }
    let bareUrl = url.replace('.html', '').replace('.php', '');
    if (bareUrl === 'index') bareUrl = '';
    
    // Some specific cases
    if (bareUrl === 'ui&ux') bareUrl = 'ui-ux';
    if (bareUrl === 'web&app-online') bareUrl = 'web-app-online';
    if (bareUrl.toLowerCase() === 'industrial-training-&-internship') bareUrl = 'industrial-training';
    
    return `href="{{ url('/${bareUrl}') }}"`;
});

// For images
extracted = extracted.replace(/src="\.\/images\/([^"]+)"/g, 'src="{{ asset(\'images/$1\') }}"');
extracted = extracted.replace(/src="images\/([^"]+)"/g, 'src="{{ asset(\'images/$1\') }}"');

const bladeStart = appBlade.indexOf('<header class="main-header">');
const bladeEnd = appBlade.indexOf('<!-- MAIN CONTENT');
let bladeSideOverlay = appBlade.indexOf('<!-- side menu overlay backdrop -->');

if (bladeStart !== -1 && bladeSideOverlay !== -1) {
    let newBlade = appBlade.substring(0, bladeStart) + extracted + '\n    <!-- side menu overlay backdrop -->\n    <div class="side-overlay" id="sideOverlay" aria-hidden="true"></div>\n\n    ' + appBlade.substring(appBlade.indexOf('<!-- MAIN CONTENT'));
    fs.writeFileSync('resources/views/layouts/app.blade.php', newBlade, 'utf8');
    console.log("Updated app.blade.php");
} else {
    console.log("Could not find replacement points");
}
