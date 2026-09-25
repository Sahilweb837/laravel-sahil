const fs = require('fs');
const transcript = fs.readFileSync('C:\\Users\\LENOVO\\.gemini\\antigravity-ide\\brain\\3ad2ed85-ac10-441c-98c5-e66f83f5812d\\.system_generated\\logs\\transcript.jsonl', 'utf8');

const lines = transcript.split('\n');
let matchCount = 0;
for (const line of lines) {
    if (line.includes('blog-grid-layout')) {
        matchCount++;
        if (matchCount <= 5) {
            console.log("--- MATCH " + matchCount + " ---");
            let json = JSON.parse(line);
            if (json.content) {
                console.log(json.content.substring(0, 2000));
            } else if (json.tool_calls) {
                console.log(JSON.stringify(json.tool_calls).substring(0, 2000));
            }
        }
    }
}
