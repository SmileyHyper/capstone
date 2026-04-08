# 🛣️ Route Documentation - Jeanel's Store Inventory Management System

## 📋 **Complete Route Definitions**

### **🔐 Authentication Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/` | - | Closure | Welcome page (redirects to login) |
| GET | `/welcome` | `welcome` | AuthController@showLogin | Login page |
| POST | `/welcome` | - | AuthController@login | Process login |
| POST | `/logout` | `logout` | AuthController@logout | Logout user |

### **🏠 Dashboard Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/dashboard` | `dashboard` | AuthController@dashboard | Main dashboard (role-based) |
| GET | `/dashboard/stats` | `dashboard.stats` | InventoryController@getDashboardStats | Dashboard statistics |

### **📦 Inventory Management Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/inventory` | `inventory.index` | InventoryController@index | List all inventory items |
| GET | `/inventory/create` | `inventory.create` | InventoryController@create | Create new inventory item |
| POST | `/inventory` | `inventory.store` | InventoryController@store | Store new inventory item |
| GET | `/inventory/{id}` | `inventory.show` | InventoryController@show | Show inventory item details |
| GET | `/inventory/{id}/edit` | `inventory.edit` | InventoryController@edit | Edit inventory item |
| PUT/PATCH | `/inventory/{id}` | `inventory.update` | InventoryController@update | Update inventory item |
| DELETE | `/inventory/{id}` | `inventory.destroy` | InventoryController@destroy | Delete inventory item |
| GET | `/inventory/scan/barcode` | `inventory.scan` | InventoryController@scanBarcode | Barcode scanning interface |
| POST | `/inventory/search/barcode` | `inventory.search.barcode` | InventoryController@searchByBarcode | Search by barcode |
| POST | `/inventory/quick-add` | `inventory.quick-add` | InventoryController@quickAdd | Quick add stock |
| GET | `/inventory/search` | `inventory.search` | InventoryController@search | Search inventory items |

### **💰 Sales & Cashier Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| POST | `/sales/checkout` | `sales.checkout` | SalesController@checkout | Process sale transaction |
| POST | `/sales/cash-movement` | `sales.cash_movement` | SalesController@cashMovement | Record cash in/out |
| GET | `/sales/daily-summary` | `sales.daily_summary` | SalesController@dailySummary | Daily sales summary |

### **👨‍💼 Cashier-Specific Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/cashier/scan` | `cashier.scan` | Closure | Barcode scanning interface |
| GET | `/cashier/transactions` | `cashier.transactions` | Closure | View transaction history |
| GET | `/cashier/cash-management` | `cashier.cash-management` | Closure | Cash management interface |
| GET | `/cashier/sales-summary` | `cashier.sales-summary` | Closure | Daily sales summary |

### **🚀 Enhanced Cashier Functionality Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/cashier/quick-sale` | `cashier.quick-sale` | Closure | Quick sale interface |
| POST | `/cashier/quick-sale` | `cashier.quick-sale.process` | SalesController@quickSale | Process quick sale |
| GET | `/cashier/stock-alerts` | `cashier.stock-alerts` | InventoryController@stockAlerts | Get stock alerts |
| GET | `/cashier/product-search` | `cashier.product-search` | InventoryController@productSearch | Product search interface |
| POST | `/cashier/product-search` | `cashier.product-search.ajax` | InventoryController@searchProducts | AJAX product search |

### **🔌 API Routes for AJAX**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/api/cashier/stock-alerts` | `api.cashier.stock-alerts` | InventoryController@stockAlerts | JSON stock alerts |
| GET | `/api/cashier/product-search` | `api.cashier.product-search` | InventoryController@searchProducts | JSON product search |
| GET | `/api/cashier/dashboard-stats` | `api.cashier.dashboard-stats` | AuthController@getCashierStats | JSON dashboard stats |

### **⚙️ System Routes**
| Method | URI | Name | Controller | Description |
|--------|-----|------|------------|-------------|
| GET | `/users` | `users.index` | View | User management (placeholder) |
| GET | `/reports` | `reports.index` | View | Reports (placeholder) |
| GET | `/settings` | `settings.index` | View | Settings (placeholder) |

## 🔒 **Route Protection**

### **Public Routes (No Authentication Required)**
- `/` - Welcome page
- `/welcome` - Login page

### **Protected Routes (Authentication Required)**
All other routes are protected by the `auth` middleware and require user authentication.

### **Role-Based Access**
- **Admin Routes**: Full access to all inventory management, user management, and system settings
- **Cashier Routes**: Limited access to sales processing, cash management, and product search

## 📝 **Route Usage Examples**

### **JavaScript/AJAX Calls**
```javascript
// Get stock alerts
fetch('/api/cashier/stock-alerts')
    .then(response => response.json())
    .then(data => console.log(data));

// Search products
fetch('/api/cashier/product-search?query=coca')
    .then(response => response.json())
    .then(products => console.log(products));

// Process quick sale
fetch('/cashier/quick-sale', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
        product_name: 'Coca Cola',
        price: 25.00,
        quantity: 2,
        cash_tendered: 50.00
    })
});
```

### **Blade Template Usage**
```php
<!-- Navigation Links -->
<a href="{{ route('cashier.scan') }}">Scan Products</a>
<a href="{{ route('cashier.transactions') }}">View Transactions</a>
<a href="{{ route('cashier.cash-management') }}">Cash Management</a>

<!-- Form Actions -->
<form action="{{ route('sales.checkout') }}" method="POST">
    @csrf
    <!-- Form fields -->
</form>
```

## 🎯 **Route Organization**

### **By Functionality**
1. **Authentication** - Login/logout functionality
2. **Dashboard** - Main dashboard and statistics
3. **Inventory** - Product management
4. **Sales** - Transaction processing
5. **Cashier** - Cashier-specific features
6. **API** - AJAX endpoints
7. **System** - Administrative functions

### **By User Role**
- **Admin**: Access to all routes
- **Cashier**: Limited to sales and cashier-specific routes

## 🔧 **Route Maintenance**

### **Adding New Routes**
1. Add route definition in `routes/web.php`
2. Create corresponding controller method
3. Update this documentation
4. Test route functionality

### **Route Naming Convention**
- Use descriptive names: `cashier.quick-sale.process`
- Group related routes: `inventory.*`, `cashier.*`
- API routes prefixed with `api.`

### **Middleware Usage**
- `auth` - Required for all protected routes
- `guest` - For login page only
- Role-based middleware can be added for stricter access control

---

**Last Updated**: {{ date('Y-m-d H:i:s') }}  
**System Version**: 1.0.0  
**Laravel Version**: 10.x
