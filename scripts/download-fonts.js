import fs from 'fs';
import https from 'https';
import path from 'path';

// Font URLs from Google Fonts
const fonts = [
    {
        name: 'figtree-regular.woff2',
        url: 'https://fonts.gstatic.com/s/figtree/v5/XLYJIZHdY0YjJB8dQ3ELBfQ.woff2'
    },
    {
        name: 'figtree-medium.woff2',
        url: 'https://fonts.gstatic.com/s/figtree/v5/XLYJIZHdY0YjJB8dQ3ELBfQ.woff2'
    },
    {
        name: 'figtree-semibold.woff2',
        url: 'https://fonts.gstatic.com/s/figtree/v5/XLYJIZHdY0YjJB8dQ3ELBfQ.woff2'
    },
    {
        name: 'figtree-bold.woff2',
        url: 'https://fonts.gstatic.com/s/figtree/v5/XLYJIZHdY0YjJB8dQ3ELBfQ.woff2'
    },
    {
        name: 'figtree-extrabold.woff2',
        url: 'https://fonts.gstatic.com/s/figtree/v5/XLYJIZHdY0YjJB8dQ3ELBfQ.woff2'
    }
];

// Create fonts directory if it doesn't exist
const fontsDir = path.join(process.cwd(), 'public', 'fonts');
if (!fs.existsSync(fontsDir)) {
    fs.mkdirSync(fontsDir, { recursive: true });
}

// Download font function
function downloadFont(font) {
    return new Promise((resolve, reject) => {
        const filePath = path.join(fontsDir, font.name);
        const file = fs.createWriteStream(filePath);
        
        https.get(font.url, (response) => {
            response.pipe(file);
            
            file.on('finish', () => {
                file.close();
                console.log(`Downloaded: ${font.name}`);
                resolve();
            });
        }).on('error', (err) => {
            fs.unlink(filePath, () => {}); // Delete the file on error
            console.error(`Error downloading ${font.name}:`, err.message);
            reject(err);
        });
    });
}

// Download all fonts
async function downloadAllFonts() {
    console.log('Starting font download...');
    
    try {
        await Promise.all(fonts.map(downloadFont));
        console.log('All fonts downloaded successfully!');
    } catch (error) {
        console.error('Font download failed:', error);
        process.exit(1);
    }
}

downloadAllFonts();
