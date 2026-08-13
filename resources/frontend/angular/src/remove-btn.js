const fs = require('fs');
const path = require('path');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        if (isDirectory) {
            walkDir(dirPath, callback);
        } else {
            callback(path.join(dir, f));
        }
    });
}

walkDir(__dirname + '/app', function(filePath) {
    if (filePath.endsWith('.scss') || filePath.endsWith('.css')) {
        let content = fs.readFileSync(filePath, 'utf8');
        // Regex to match .modern-btn-secondary { ... } and .modern-btn-secondary:hover { ... }
        // We use a robust regex that matches until the closing brace
        let original = content;
        
        content = content.replace(/\.modern-btn-secondary\s*\{[^}]+\}/g, '');
        content = content.replace(/\.modern-btn-secondary:hover\s*\{[^}]+\}/g, '');
        
        if (content !== original) {
            console.log("Updated: " + filePath);
            fs.writeFileSync(filePath, content, 'utf8');
        }
    }
});
