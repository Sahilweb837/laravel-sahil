const fs = require('fs');
let html = fs.readFileSync('../netcoder-2026/bootcamp.html', 'utf8');

// Fix broken <linkc
html = html.replace('<linkc', '<link');

// Replace stylesheet
html = html.replace('href="bootcamp.css"', "href=\"{{ asset('css/bootcamp.css') }}\"");

// Replace script
html = html.replace('src="bootcamp.js"', "src=\"{{ asset('js/bootcamp.js') }}\"");

// Replace bootcampimages
html = html.replace(/\.?\/?bootcampimages\//g, "{{ asset('bootcampimages') }}/");

// Replace internal links
html = html.replace(/https:\/\/www\.netcoder\.in\/contact\.html/g, "{{ url('/contact') }}");
html = html.replace(/href="contact\.html"/g, "href=\"{{ url('/contact') }}\"");
html = html.replace(/href="index\.html"/g, "href=\"{{ url('/') }}\"");

fs.writeFileSync('resources/views/bootcamp.blade.php', html, 'utf8');
console.log('bootcamp.blade.php created successfully! Size:', html.length);
