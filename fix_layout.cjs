const fs = require('fs');

const appPath = 'resources/views/layouts/app.blade.php';
const welcomePath = 'resources/views/welcome.blade.php';

let appContent = fs.readFileSync(appPath, 'utf8');
let welcomeContent = fs.readFileSync(welcomePath, 'utf8');

// The homepage content starts at <!-- career hero --> and ends right before <!-- MAIN CONTENT (SPA CONTAINER) -->
// Wait, let's find the exact bounds.
const startIndex = appContent.indexOf('    <!-- career hero -->');
const endIndex = appContent.indexOf('    <!-- side menu overlay backdrop -->');

if (startIndex !== -1 && endIndex !== -1) {
    const extractedContent = appContent.substring(startIndex, endIndex);
    
    // Inject extracted content into welcome.blade.php
    let newWelcomeContent = `@extends('layouts.app')\n\n@section('content')\n${extractedContent}\n@endsection\n`;
    fs.writeFileSync(welcomePath, newWelcomeContent, 'utf8');
    
    // Remove extracted content from app.blade.php
    let newAppContent = appContent.substring(0, startIndex) + appContent.substring(endIndex);
    fs.writeFileSync(appPath, newAppContent, 'utf8');
    
    console.log('Successfully moved homepage content to welcome.blade.php');
} else {
    console.log('Could not find boundaries.');
    console.log('Start Index:', startIndex);
    console.log('End Index:', endIndex);
}
