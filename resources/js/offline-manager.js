// Offline Manager for Inventory System
class OfflineManager {
    constructor() {
        this.isOnline = navigator.onLine;
        this.dbName = 'InventoryOfflineDB';
        this.dbVersion = 1;
        this.db = null;
        this.init();
    }

    async init() {
        await this.initIndexedDB();
        this.setupEventListeners();
        this.registerServiceWorker();
        this.updateOfflineIndicator();
    }

    // Initialize IndexedDB for offline storage
    async initIndexedDB() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.dbVersion);

            request.onupgradeneeded = (event) => {
                this.db = event.target.result;
                
                // Create stores for offline data
                if (!this.db.objectStoreNames.contains('offlineActions')) {
                    this.db.createObjectStore('offlineActions', { keyPath: 'id', autoIncrement: true });
                }
                
                if (!this.db.objectStoreNames.contains('inventory')) {
                    this.db.createObjectStore('inventory', { keyPath: 'id' });
                }
                
                if (!this.db.objectStoreNames.contains('transactions')) {
                    this.db.createObjectStore('transactions', { keyPath: 'id', autoIncrement: true });
                }
            };

            request.onsuccess = (event) => {
                this.db = event.target.result;
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Setup online/offline event listeners
    setupEventListeners() {
        window.addEventListener('online', () => {
            this.isOnline = true;
            this.updateOfflineIndicator();
            this.syncOfflineData();
        });

        window.addEventListener('offline', () => {
            this.isOnline = false;
            this.updateOfflineIndicator();
        });
    }

    // Register service worker
    async registerServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/sw.js');
                console.log('Service Worker registered:', registration);
            } catch (error) {
                console.error('Service Worker registration failed:', error);
            }
        }
    }

    // Update offline indicator visibility
    updateOfflineIndicator() {
        const indicator = document.getElementById('offline-indicator');
        if (indicator) {
            if (this.isOnline) {
                indicator.classList.remove('show');
            } else {
                indicator.classList.add('show');
            }
        }
    }

    // Store action for later sync when online
    async storeOfflineAction(url, method, headers, body) {
        if (this.isOnline) {
            return false; // Don't store if online
        }

        const action = {
            url,
            method,
            headers,
            body,
            timestamp: Date.now()
        };

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['offlineActions'], 'readwrite');
            const store = transaction.objectStore('offlineActions');
            const request = store.add(action);

            request.onsuccess = () => {
                console.log('Action stored for offline sync:', action);
                resolve(true);
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Sync offline data when back online
    async syncOfflineData() {
        if (!this.isOnline) {
            return;
        }

        try {
            const offlineActions = await this.getOfflineActions();
            
            for (const action of offlineActions) {
                try {
                    await this.syncAction(action);
                    await this.removeOfflineAction(action.id);
                    console.log('Synced offline action:', action);
                } catch (error) {
                    console.error('Failed to sync action:', error);
                }
            }
        } catch (error) {
            console.error('Sync failed:', error);
        }
    }

    // Get all offline actions
    async getOfflineActions() {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['offlineActions'], 'readonly');
            const store = transaction.objectStore('offlineActions');
            const request = store.getAll();

            request.onsuccess = () => {
                resolve(request.result);
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Sync individual action
    async syncAction(action) {
        const response = await fetch(action.url, {
            method: action.method,
            headers: action.headers,
            body: action.body
        });

        if (!response.ok) {
            throw new Error(`Sync failed: ${response.status}`);
        }

        return response;
    }

    // Remove synced action
    async removeOfflineAction(actionId) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['offlineActions'], 'readwrite');
            const store = transaction.objectStore('offlineActions');
            const request = store.delete(actionId);

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Store inventory data offline
    async storeInventoryOffline(inventoryData) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['inventory'], 'readwrite');
            const store = transaction.objectStore('inventory');
            const request = store.put(inventoryData);

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Get inventory data from offline storage
    async getInventoryOffline() {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['inventory'], 'readonly');
            const store = transaction.objectStore('inventory');
            const request = store.getAll();

            request.onsuccess = () => {
                resolve(request.result);
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Store transaction offline
    async storeTransactionOffline(transactionData) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['transactions'], 'readwrite');
            const store = transaction.objectStore('transactions');
            const request = store.add(transactionData);

            request.onsuccess = () => {
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Get transactions from offline storage
    async getTransactionsOffline() {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['transactions'], 'readonly');
            const store = transaction.objectStore('transactions');
            const request = store.getAll();

            request.onsuccess = () => {
                resolve(request.result);
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    // Enhanced fetch with offline support
    async fetchWithOfflineSupport(url, options = {}) {
        if (this.isOnline) {
            try {
                const response = await fetch(url, options);
                return response;
            } catch (error) {
                console.error('Network request failed:', error);
                // Fall back to offline behavior
                return this.handleOfflineRequest(url, options);
            }
        } else {
            return this.handleOfflineRequest(url, options);
        }
    }

    // Handle requests when offline
    async handleOfflineRequest(url, options) {
        // Store action for later sync
        if (options.method && options.method !== 'GET') {
            await this.storeOfflineAction(url, options.method, options.headers, options.body);
            
            // Return a mock response for immediate UI feedback
            return {
                ok: true,
                status: 202, // Accepted
                json: async () => ({ message: 'Action queued for sync when online' }),
                text: async () => 'Action queued for sync when online'
            };
        }

        // For GET requests, try to return cached data
        return this.getCachedData(url);
    }

    // Get cached data for GET requests
    async getCachedData(url) {
        // This would integrate with your existing caching strategy
        // For now, return a basic offline response
        return {
            ok: true,
            status: 200,
            json: async () => ({ message: 'Using cached data' }),
            text: async () => 'Using cached data'
        };
    }
}

// Initialize offline manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.offlineManager = new OfflineManager();
});

// Export for use in other modules
export default OfflineManager;
