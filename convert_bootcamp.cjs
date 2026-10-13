const fs = require('fs');
const path = require('path');

// 1. Copy CSS
fs.copyFileSync('../netcoder-2026/bootcamp.css', 'public/css/bootcamp.css');
console.log('Copied bootcamp.css to public/css/bootcamp.css');

// 2. Copy JS
fs.copyFileSync('../netcoder-2026/bootcamp.js', 'public/js/bootcamp.js');
console.log('Copied bootcamp.js to public/js/bootcamp.js');

// 3. Copy Images
const srcImgDir = path.resolve('../netcoder-2026/bootcampimages');
const destImgDir = path.resolve('public/bootcampimages');
if (!fs.existsSync(destImgDir)) {
  fs.mkdirSync(destImgDir, { recursive: true });
}
const images = fs.readdirSync(srcImgDir);
images.forEach(img => {
  fs.copyFileSync(path.join(srcImgDir, img), path.join(destImgDir, img));
});
console.log(`Copied ${images.length} images to public/bootcampimages/`);

// 4. Transform HTML to Blade
let html = fs.readFileSync('../netcoder-2026/bootcamp.html', 'utf8');

// Fix broken <linkc
html = html.replace(/<linkc/g, '<link');

// Replace stylesheet
html = html.replace('href="bootcamp.css"', "href=\"{{ asset('css/bootcamp.css') }}\"");

// Replace script and inject BOOTCAMP_IMAGES_PATH
html = html.replace(
  'src="bootcamp.js"',
  "src=\"{{ asset('js/bootcamp.js') }}\""
);
html = html.replace(
  '<script src="{{ asset(\'js/bootcamp.js\') }}"></script>',
  "<script>window.BOOTCAMP_IMAGES_PATH = \"{{ asset('bootcampimages') }}\";</script>\n  <script src=\"{{ asset('js/bootcamp.js') }}\"></script>"
);

// Replace bootcampimages
html = html.replace(/\.?\/?bootcampimages\//g, "{{ asset('bootcampimages') }}/");

// Replace internal links
html = html.replace(/https:\/\/www\.netcoder\.in\/contact\.html/g, "{{ url('/contact') }}");
html = html.replace(/href="contact\.html"/g, "href=\"{{ url('/contact') }}\"");
html = html.replace(/href="index\.html"/g, "href=\"{{ url('/') }}\"");
html = html.replace(/href="https:\/\/www\.netcoder\.in"/g, "href=\"{{ url('/') }}\"");
html = html.replace(/href="services\.html"/g, "href=\"{{ url('/services') }}\"");
html = html.replace(/href="career\.html"/g, "href=\"{{ url('/career') }}\"");
html = html.replace(/href="about\.html"/g, "href=\"{{ url('/about') }}\"");
html = html.replace(/href="privacy-policy\.html"/g, "href=\"{{ url('/privacy-policy') }}\"");

// Add @csrf to forms
html = html.replace(/(<form[^>]*id="contact"[^>]*>)/, '$1\n        @csrf');
html = html.replace(/(<form[^>]*id="applyForm"[^>]*>)/, '$1\n        @csrf');

fs.writeFileSync('resources/views/bootcamp.blade.php', html, 'utf8');
console.log('bootcamp.blade.php created successfully! Size:', html.length);

