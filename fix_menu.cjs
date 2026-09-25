const fs = require('fs');
const content = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');

const startIndex = content.indexOf('    <!-- MOBILE -->');
if (startIndex !== -1) {
    const endStr = '    </div>\n\n    <!-- career hero -->';
    const endIndex = content.indexOf(endStr, startIndex);
    if (endIndex !== -1) {
        const newContent = content.substring(0, startIndex) + content.substring(endIndex + 11);
        fs.writeFileSync('resources/views/layouts/app.blade.php', newContent, 'utf8');
        console.log('Removed duplicate mobile menu');
    } else {
        console.log('End string not found');
    }
} else {
    console.log('Start string not found');
}
