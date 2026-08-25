const fs = require('fs');
const path = require('path');

const htmlDir = path.resolve(__dirname, '..', 'netcoder-2026');
const bladeDir = path.resolve(__dirname, 'resources', 'views');

const onCampusMapping = {
    "foundation-graphic.html": "foundation-graphic.blade.php",
    "web-designing.html": "web-designing.blade.php",
    "ui&ux.html": "ui-ux.blade.php",
    "animation.html": "animation.blade.php",
    "motion-graphics.html": "motion-graphics.blade.php",
    "graphic-and-web-designing.html": "graphic-and-web-designing.blade.php",
    "digital-content-creator.html": "digital-content-creator.blade.php",
    "autocad.html": "autocad.blade.php",
    "web-development.html": "web-development.blade.php",
    "fullstack-web-development.html": "fullstack-web-development.blade.php",
    "mern-stack.html": "mern-stack.blade.php",
    "mean-stack.html": "mean-stack.blade.php",
    "php-training.html": "php-training.blade.php",
    "wordpress.html": "wordpress.blade.php",
    "digital-marketing.html": "digital-marketing.blade.php",
    "social-media-marketing.html": "social-media-marketing.blade.php",
    "seo-course.html": "seo-course.blade.php",
    "business-analytics.html": "business-analytics.blade.php",
    "data-science-machine-learning.html": "data-science-machine-learning.blade.php",
    "data-analytics.html": "data-analytics.blade.php",
    "cyber-security.html": "cyber-security.blade.php",
    "ethical-hacking.html": "ethical-hacking.blade.php",
    "software-engineering.html": "software-engineering.blade.php",
    "system-design.html": "system-design.blade.php",
    "data-structures.html": "data-structures.blade.php",
    "devops-course.html": "devops-course.blade.php"
};

const urlReplacements = [
    [/href=["']foundation-graphic\.html["']/g, "href=\"{{ url('/foundation-graphic') }}\""],
    [/href=["']web-designing\.html["']/g, "href=\"{{ url('/web-designing') }}\""],
    [/href=["']ui&ux\.html["']/g, "href=\"{{ url('/ui-ux') }}\""],
    [/href=["']animation\.html["']/g, "href=\"{{ url('/animation') }}\""],
    [/href=["']motion-graphics\.html["']/g, "href=\"{{ url('/motion-graphics') }}\""],
    [/href=["']graphic-and-web-designing\.html["']/g, "href=\"{{ url('/graphic-and-web-designing') }}\""],
    [/href=["']digital-content-creator\.html["']/g, "href=\"{{ url('/digital-content-creator') }}\""],
    [/href=["']autocad\.html["']/g, "href=\"{{ url('/autocad') }}\""],
    [/href=["']web-development\.html["']/g, "href=\"{{ url('/web-development') }}\""],
    [/href=["']fullstack-web-development\.html["']/g, "href=\"{{ url('/fullstack-web-development') }}\""],
    [/href=["']mern-stack\.html["']/g, "href=\"{{ url('/mern-stack') }}\""],
    [/href=["']mean-stack\.html["']/g, "href=\"{{ url('/mean-stack') }}\""],
    [/href=["']php-training\.html["']/g, "href=\"{{ url('/php-training') }}\""],
    [/href=["']wordpress\.html["']/g, "href=\"{{ url('/wordpress') }}\""],
    [/href=["']digital-marketing\.html["']/g, "href=\"{{ url('/digital-marketing') }}\""],
    [/href=["']social-media-marketing\.html["']/g, "href=\"{{ url('/social-media-marketing') }}\""],
    [/href=["']seo-course\.html["']/g, "href=\"{{ url('/seo-course') }}\""],
    [/href=["']business-analytics\.html["']/g, "href=\"{{ url('/business-analytics') }}\""],
    [/href=["']data-science-machine-learning\.html["']/g, "href=\"{{ url('/data-science-machine-learning') }}\""],
    [/href=["']data-analytics\.html["']/g, "href=\"{{ url('/data-analytics') }}\""],
    [/href=["']cyber-security\.html["']/g, "href=\"{{ url('/cyber-security') }}\""],
    [/href=["']ethical-hacking\.html["']/g, "href=\"{{ url('/ethical-hacking') }}\""],
    [/href=["']software-engineering\.html["']/g, "href=\"{{ url('/software-engineering') }}\""],
    [/href=["']system-design\.html["']/g, "href=\"{{ url('/system-design') }}\""],
    [/href=["']data-structures\.html["']/g, "href=\"{{ url('/data-structures') }}\""],
    [/href=["']devops-course\.html["']/g, "href=\"{{ url('/devops-course') }}\""],
    [/href=["']web&app-online\.php["']/g, "href=\"{{ url('/web-app-online') }}\""],
    [/href=["']digital-marketing-online\.php["']/g, "href=\"{{ url('/digital-marketing-online') }}\""],
    [/href=["']data-science-online\.php["']/g, "href=\"{{ url('/data-science-online') }}\""],
    [/href=["']data-analytics-online\.php["']/g, "href=\"{{ url('/data-analytics-online') }}\""],
    [/href=["']Ethical-hacking-online\.php["']/g, "href=\"{{ url('/ethical-hacking-online') }}\""],
    [/href=["']Industrial-Training-&-Internship\.php["']/g, "href=\"{{ url('/industrial-training') }}\""],
    [/href=["']contact\.html["']/g, "href=\"{{ url('/contact') }}\""],
    [/href=["']about\.html["']/g, "href=\"{{ url('/about') }}\""],
    [/href=["']index\.php["']/g, "href=\"{{ url('/') }}\""],
    [/href=["']index\.html["']/g, "href=\"{{ url('/') }}\""],
    [/href=["']services\.html["']/g, "href=\"{{ url('/services') }}\""],
    [/href=["']gallery\.html["']/g, "href=\"{{ url('/gallery') }}\""],
    [/href=["']blog\.php["']/g, "href=\"{{ url('/blog') }}\""],
    [/href=["']career\.html["']/g, "href=\"{{ url('/career') }}\""],
    [/href=["']privacy-policy\.html["']/g, "href=\"{{ url('/privacy-policy') }}\""]
];

let convertedCount = 0;

for (const [htmlName, bladeName] of Object.entries(onCampusMapping)) {
    const htmlPath = path.join(htmlDir, htmlName);
    const bladePath = path.join(bladeDir, bladeName);

    if (!fs.existsSync(htmlPath)) {
        console.warn(`File missing: ${htmlPath}`);
        continue;
    }

    let content = fs.readFileSync(htmlPath, 'utf8');

    // Title
    const titleMatch = content.match(/<title>(.*?)<\/title>/i);
    const title = titleMatch ? titleMatch[1].trim() : 'Netcoder Technology';

    // Meta Description
    const descMatch = content.match(/<meta\s+name=["']description["']\s+content=["'](.*?)["']/i);
    const metaDesc = descMatch ? descMatch[1].trim() : '';

    // Canonical
    const canonMatch = content.match(/<link\s+rel=["']canonical["']\s+href=["'](.*?)["']/i);
    const canonical = canonMatch ? canonMatch[1].trim() : '';

    // Schema JSONs
    const schemaMatches = content.match(/<script\s+type=["']application\/ld\+json["']>([\s\S]*?)<\/script>/gi) || [];
    let schemaBlock = '';
    for (const sm of schemaMatches) {
        const jsonContent = sm.replace(/<script\s+type=["']application\/ld\+json["']>/i, '').replace(/<\/script>/i, '').trim();
        schemaBlock += `<script type="application/ld+json">\n@verbatim\n${jsonContent}\n@endverbatim\n</script>\n`;
    }

    // Styles inside head
    const headPart = content.split('</head>')[0] || '';
    const styleMatches = headPart.match(/<style[\s\S]*?>([\s\S]*?)<\/style>/gi) || [];
    let styleBlock = '';
    for (const st of styleMatches) {
        const innerCss = st.replace(/<style[\s\S]*?>/i, '').replace(/<\/style>/i, '').trim();
        if (innerCss) {
            styleBlock += `<style>\n${innerCss}\n</style>\n`;
        }
    }

    // Body extraction
    let bodyPart = content;
    const startIndex = content.indexOf('class="course-single');
    if (startIndex !== -1) {
        const divIndex = content.lastIndexOf('<', startIndex);
        bodyPart = content.substring(divIndex);
    } else {
        if (content.includes('</header>')) {
            bodyPart = content.split('</header>')[1];
        }
    }

    // Trim footer
    if (bodyPart.includes('<!-- footer -->')) {
        bodyPart = bodyPart.split('<!-- footer -->')[0];
    } else if (bodyPart.includes('<footer>')) {
        bodyPart = bodyPart.split('<footer>')[0];
    }

    bodyPart = bodyPart.trim();

    // Replace images
    bodyPart = bodyPart.replace(/src=["']\.\/images\/(.*?)["']/g, "src=\"{{ asset('images/$1') }}\"");
    bodyPart = bodyPart.replace(/src=["']images\/(.*?)["']/g, "src=\"{{ asset('images/$1') }}\"");
    bodyPart = bodyPart.replace(/href=["']images\/(.*?)["']/g, "href=\"{{ asset('images/$1') }}\"");

    // Replace URLs
    for (const [regex, rep] of urlReplacements) {
        bodyPart = bodyPart.replace(regex, rep);
    }

    let bladeCode = `@extends('layouts.app')\n\n@section('title', '${title.replace(/'/g, "\\'")}')\n`;
    if (metaDesc) {
        bladeCode += `@section('meta_description', '${metaDesc.replace(/'/g, "\\'")}')\n`;
    }
    if (canonical) {
        bladeCode += `@section('canonical')\n    <link rel="canonical" href="${canonical}">\n@endsection\n`;
    }
    if (schemaBlock) {
        bladeCode += `@section('schema')\n${schemaBlock}@endsection\n`;
    }
    bladeCode += `@section('content')\n${styleBlock}${bodyPart}\n@endsection\n`;

    fs.writeFileSync(bladePath, bladeCode, 'utf8');
    convertedCount++;
}

console.log(`Successfully converted all ${convertedCount} course blade views!`);
