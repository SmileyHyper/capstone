<!-- Users Popup Modal -->
<div id="usersPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-6xl w-full max-h-[90vh] overflow-hidden">
            <!-- Popup Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">User Management</h2>
                        <p class="text-gray-300 text-sm">Manage cashier users</p>
                    </div>
                </div>
                <button id="closeUsersPopup" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Popup Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
                
                <div class="mb-6 bg-gray-50 rounded-lg p-4">
                    <div class="flex flex-col lg:flex-row gap-4">
                        <!-- Search Input -->
                        <div class="flex-1">
                            <div class="relative">
                                <input type="text" id="usersSearch" placeholder="Search by name or email..." 
                                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Add New User Button -->
                        <button id="addNewUserBtn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Add Cashier
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Loading state -->
                                <tr id="usersLoading" class="hidden">
                                    <td colspan="5" class="px-6 py-8 text-center">
                                        <div class="flex items-center justify-center">
                                            <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="ml-3 text-gray-600">Loading users...</span>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Empty state -->
                                <tr id="usersEmpty" class="hidden">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        No users found
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div id="usersPagination" class="bg-gray-50 px-4 py-3 flex items-center justify-between border-t border-gray-200">
                        <!-- Pagination will be inserted here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div id="userModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gray-800 text-white px-6 py-4 flex items-center justify-between">
                <h3 id="userModalTitle" class="text-xl font-bold">Add user</h3>
                <button id="closeUserModal" class="text-gray-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto max-h-[calc(90vh-180px)]">
                <form id="userForm">
                    <input type="hidden" id="userId" name="user_id">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                            <input type="text" id="userName" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="userEmail" name="email" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div id="passwordFields">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" id="userPassword" name="password" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                            <select id="userRole" name="role" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="cashier">Cashier</option>
                                <option value="admin">Admin</option>
                                <option value="admin">Manager</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancelUserBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Popup animations */
    .popup-enter {
        animation: popupEnter 0.3s ease-out forwards;
    }

    .popup-exit {
        animation: popupExit 0.3s ease-in forwards;
    }

    @keyframes popupEnter {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes popupExit {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.95);
        }
    }
</style>

@push('scripts')
<script>
// Define functions globally immediately so they're available for onclick handlers
function openUsersPopup() {
    const usersPopup = document.getElementById('usersPopup');
    if (!usersPopup) {
        console.error('Users popup element not found');
        return;
    }
    
    usersPopup.classList.remove('hidden');
    usersPopup.classList.add('popup-enter');
    
    // Call loadUsers if it exists (after DOM is loaded)
    if (typeof loadUsers === 'function') {
        loadUsers();
    } else {
        // Fallback: direct fetch
        fetch('/api/users')
            .then(response => response.json())
            .then(data => {
                const usersLoading = document.getElementById('usersLoading');
                const usersEmpty = document.getElementById('usersEmpty');
                const usersTableBody = document.getElementById('usersTableBody');
                
                if (usersLoading) usersLoading.classList.add('hidden');
                
                if (data.data && data.data.length > 0) {
                    if (usersEmpty) usersEmpty.classList.add('hidden');
                    if (usersTableBody) {
                        usersTableBody.innerHTML = data.data.map(user => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">${user.name}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-600">${user.email}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full ${user.role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'}">
                                        ${user.role}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-600">${new Date(user.created_at).toLocaleDateString()}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="window.deleteUser(${user.id})" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                        `).join('');
                    }
                } else {
                    if (usersEmpty) usersEmpty.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error loading users:', error);
                const usersLoading = document.getElementById('usersLoading');
                const usersEmpty = document.getElementById('usersEmpty');
                if (usersLoading) usersLoading.classList.add('hidden');
                if (usersEmpty) usersEmpty.classList.remove('hidden');
            });
    }
}

// Stub function
window.deleteUser = function(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch('/api/users/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                openUsersPopup(); // Reload
                if (window.Swal) {
                    Swal.fire({ icon: 'success', title: 'Success', text: data.message, timer: 2000 });
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }
};

document.addEventListener('DOMContentLoaded', function() {
    // Popup elements
    const usersPopup = document.getElementById('usersPopup');
    const userModal = document.getElementById('userModal');
    const usersTableBody = document.getElementById('usersTableBody');
    const usersLoading = document.getElementById('usersLoading');
    const usersEmpty = document.getElementById('usersEmpty');
    
    // Buttons
    const closeUsersPopup = document.getElementById('closeUsersPopup');
    const closeUserModal = document.getElementById('closeUserModal');
    const addNewUserBtn = document.getElementById('addNewUserBtn');
    const cancelUserBtn = document.getElementById('cancelUserBtn');
    
    // Forms
    const userForm = document.getElementById('userForm');
    
    // Search
    const usersSearch = document.getElementById('usersSearch');
    
    let currentPage = 1;
    
    // Close users popup
    function closeUsersPopupFunc() {
        if (!usersPopup) return;
        usersPopup.classList.add('popup-exit');
        setTimeout(() => {
            usersPopup.classList.add('hidden');
            usersPopup.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    
    // Open user modal for adding
    function openUserModal() {
        userModal.classList.remove('hidden');
        userModal.classList.add('popup-enter');
        document.getElementById('userModalTitle').textContent = 'Add Cashier';
        userForm.reset();
        document.getElementById('userId').value = '';
        document.getElementById('passwordFields').style.display = 'block';
        document.getElementById('userPassword').required = true;
    }
    
    // Close user modal
    function closeUserModalFunc() {
        userModal.classList.add('popup-exit');
        setTimeout(() => {
            userModal.classList.add('hidden');
            userModal.classList.remove('popup-enter', 'popup-exit');
        }, 300);
    }
    
    // Load users data
    function loadUsers() {
        usersLoading.classList.remove('hidden');
        usersEmpty.classList.add('hidden');
        usersTableBody.innerHTML = '';
        
        const search = usersSearch.value;
        
        fetch(`/api/users?search=${encodeURIComponent(search)}&page=${currentPage}`)
            .then(response => response.json())
            .then(data => {
                usersLoading.classList.add('hidden');
                
                if (data.data.length === 0) {
                    usersEmpty.classList.remove('hidden');
                } else {
                    renderUsersTable(data.data);
                    renderUsersPagination(data);
                }
            })
            .catch(error => {
                console.error('Error loading users:', error);
                usersLoading.classList.add('hidden');
                usersEmpty.classList.remove('hidden');
            });
    }
    
    // Render users table
    function renderUsersTable(users) {
        usersTableBody.innerHTML = users.map(user => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="text-sm font-medium text-gray-900">${user.name}</div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600">${user.email}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${user.role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'}">
                        ${user.role}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-600">${new Date(user.created_at).toLocaleDateString()}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button onclick="deleteUser(${user.id})" class="text-red-600 hover:text-red-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </td>
            </tr>
        `).join('');
    }
    
    // Render pagination
    function renderUsersPagination(data) {
        const pagination = document.getElementById('usersPagination');
        if (data.total_pages <= 1) {
            pagination.innerHTML = '';
            return;
        }
        
        let paginationHTML = '<div class="flex-1 flex justify-between sm:hidden">';
        if (data.current_page > 1) {
            paginationHTML += '<a href="#" onclick="goToUsersPage(' + (data.current_page - 1) + '); return false;" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Previous</a>';
        }
        if (data.current_page < data.total_pages) {
            paginationHTML += '<a href="#" onclick="goToUsersPage(' + (data.current_page + 1) + '); return false;" class="ml-3 px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Next</a>';
        }
        paginationHTML += '</div>';
        
        paginationHTML += '<div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">';
        paginationHTML += '<div><p class="text-sm text-gray-700">Showing <span class="font-medium">' + data.from + '</span> to <span class="font-medium">' + data.to + '</span> of <span class="font-medium">' + data.total + '</span> results</p></div>';
        paginationHTML += '<div>';
        
        paginationHTML += '<nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">';
        
        // Previous button
        if (data.current_page > 1) {
            paginationHTML += '<a href="#" onclick="goToUsersPage(' + (data.current_page - 1) + '); return false;" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Previous</a>';
        }
        
        // Page numbers
        for (let i = 1; i <= data.total_pages; i++) {
            if (i === data.current_page) {
                paginationHTML += '<span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-600 text-sm font-medium text-white">' + i + '</span>';
            } else {
                paginationHTML += '<a href="#" onclick="goToUsersPage(' + i + '); return false;" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">' + i + '</a>';
            }
        }
        
        // Next button
        if (data.current_page < data.total_pages) {
            paginationHTML += '<a href="#" onclick="goToUsersPage(' + (data.current_page + 1) + '); return false;" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Next</a>';
        }
        
        paginationHTML += '</nav>';
        paginationHTML += '</div></div>';
        
        pagination.innerHTML = paginationHTML;
    }
    
    // Search functionality
    usersSearch.addEventListener('input', function() {
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadUsers();
        }, 500);
    });
    
    // Form submission
    userForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const userId = document.getElementById('userId').value;
        const isEdit = userId !== '';
        
        const url = isEdit ? `/api/users/${userId}` : '/api/users';
        const method = isEdit ? 'PUT' : 'POST';
        
        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(Object.fromEntries(formData))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'User saved successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                closeUserModalFunc();
                loadUsers();
            } else {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to save user'
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error saving user:', error);
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to save user'
                });
            }
        });
    });
    
    // Event listeners
    closeUsersPopup.addEventListener('click', closeUsersPopupFunc);
    closeUserModal.addEventListener('click', closeUserModalFunc);
    cancelUserBtn.addEventListener('click', closeUserModalFunc);
    addNewUserBtn.addEventListener('click', openUserModal);
    
    // Close popups when clicking outside
    usersPopup.addEventListener('click', function(e) {
        if (e.target === this) {
            closeUsersPopupFunc();
        }
    });
    
    userModal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeUserModalFunc();
        }
    });
    
    function goToUsersPage(page) {
        currentPage = page;
        loadUsers();
    }
    
    function deleteUser(userId) {
        if (!confirm('Are you sure you want to delete this user?')) {
            return;
        }
        
        fetch(`/api/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'User deleted successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                loadUsers();
            }
        })
        .catch(error => {
            console.error('Error deleting user:', error);
        });
    }
    
    // Make functions globally available
    window.openUsersPopup = openUsersPopup;
    window.goToUsersPage = goToUsersPage;
    window.deleteUser = deleteUser;
});
</script>
@endpush