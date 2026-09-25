const fs = require('fs');
let app = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');
app = app.replace('<a href="{{ url(\'/services\') }}">Services</a>', '<a href="{{ url(\'/services\') }}" class="mobile-only-link">Services</a>');
fs.writeFileSync('resources/views/layouts/app.blade.php', app, 'utf8');
console.log('Replaced Services link in app.blade.php');
