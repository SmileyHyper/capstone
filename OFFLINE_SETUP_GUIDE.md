# Offline Setup Guide for Inventory Management System

## Overview
This guide explains how to set up your Laravel inventory management system to work offline with full CSS styling and functionality.

## Prerequisites
- Node.js and npm installed
- Laravel project set up
- Internet connection for initial setup

## Step 1: Install Dependencies

```bash
npm install
```

This will install:
- Tailwind CSS for styling
- PostCSS and Autoprefixer for CSS processing
- Vite for asset bundling

## Step 2: Download Local Fonts

```bash
npm run download-fonts
```

This downloads the Figtree font family locally to `public/fonts/` directory.

## Step 3: Build Assets for Production

```bash
npm run build
```

This compiles and bundles all CSS and JavaScript assets.

## Step 4: Configure Service Worker

The service worker (`public/sw.js`) is already configured to:
- Cache static assets (CSS, JS, fonts, images)
- Handle offline requests
- Sync data when back online
- Provide offline indicators

## Step 5: Test Offline Functionality

1. Build your assets: `npm run build`
2. Start your Laravel server: `php artisan serve`
3. Open browser developer tools
4. Go to Application tab > Service Workers
5. Check "Offline" checkbox to simulate offline mode
6. Refresh the page - it should still load with full styling

## Features Included

### CSS Offline Support
- ✅ Local Tailwind CSS compilation
- ✅ Local font files (Figtree family)
- ✅ Custom styles preserved
- ✅ Responsive design maintained

### JavaScript Offline Support
- ✅ Service Worker for caching
- ✅ IndexedDB for offline data storage
- ✅ Background sync when online
- ✅ Offline indicator UI
- ✅ Enhanced fetch with offline fallback

### Offline Data Management
- ✅ Store inventory data locally
- ✅ Queue transactions for sync
- ✅ Cache API responses
- ✅ Automatic sync when online

## File Structure

```
public/
├── sw.js                 # Service Worker
├── fonts/               # Local font files
│   ├── figtree-regular.woff2
│   ├── figtree-medium.woff2
│   ├── figtree-semibold.woff2
│   ├── figtree-bold.woff2
│   └── figtree-extrabold.woff2
└── build/               # Compiled assets (after build)

resources/
├── css/
│   └── app.css         # Main CSS with Tailwind imports
├── js/
│   ├── app.js          # Main JS entry point
│   ├── bootstrap.js    # Axios configuration
│   └── offline-manager.js # Offline functionality
└── views/
    └── layouts/
        └── app.blade.php # Updated layout with local assets

scripts/
└── download-fonts.js   # Font download script
```

## Usage in Your Application

### Using Offline Manager

```javascript
// Check if online
if (window.offlineManager.isOnline) {
    // Make regular API calls
    fetch('/api/inventory')
} else {
    // Use offline data
    const data = await window.offlineManager.getInventoryOffline();
}

// Enhanced fetch with offline support
const response = await window.offlineManager.fetchWithOfflineSupport('/api/inventory', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
});
```

### Storing Data Offline

```javascript
// Store inventory data
await window.offlineManager.storeInventoryOffline(inventoryData);

// Store transaction for later sync
await window.offlineManager.storeTransactionOffline(transactionData);
```

## Troubleshooting

### CSS Not Loading Offline
1. Ensure you've run `npm run build`
2. Check that fonts are downloaded to `public/fonts/`
3. Verify service worker is registered (check browser dev tools)

### JavaScript Errors Offline
1. Check browser console for IndexedDB errors
2. Ensure service worker is active
3. Verify offline manager is initialized

### Fonts Not Displaying
1. Run `npm run download-fonts` again
2. Check font files exist in `public/fonts/`
3. Verify font paths in CSS are correct

## Production Deployment

1. Run `npm run build:offline` to build with fonts
2. Deploy all files including `public/sw.js`
3. Ensure HTTPS is enabled (required for service workers)
4. Test offline functionality in production

## Browser Support

- ✅ Chrome/Edge (full support)
- ✅ Firefox (full support)
- ✅ Safari (full support)
- ⚠️ Internet Explorer (not supported)

## Performance Considerations

- Service worker caches are limited by browser storage quotas
- IndexedDB has size limits (usually 50MB+)
- Font files are preloaded for better performance
- Assets are compressed during build process

## Security Notes

- Service workers only work over HTTPS in production
- IndexedDB data is isolated per origin
- Offline actions are queued and synced when online
- No sensitive data should be stored in browser storage
