@extends('layouts.admin.app')

@section('content')
<div class="container py-2 mx-auto">

    @if(session('success'))
    <x-alert type="success" message="{!! session('success') !!}" />
    @endif

    @if(session('error'))
        <x-alert type="error" message="{!! session('error') !!}" />
    @endif

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">All Roles</h2>
            <p class="text-gray-600 dark:text-gray-400">Manage system roles and permissions</p>
        </div>
        <button data-modal-target="add-role-modal" data-modal-toggle="add-role-modal" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5">
            <i class="fas fa-plus mr-2"></i>Add Role
        </button>
    </div>

    <!-- Search and Filter Bar -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div class="relative flex-1 max-w-md">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" id="searchInput" placeholder="Search roles..." class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
        </div>
        <div class="flex items-center gap-2">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Total: <span id="roleCount">{{ $roles->count() }}</span> roles
            </div>
        </div>
    </div>

    <!-- Roles Cards Grid -->
    <div id="rolesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-6 mb-6">
        @foreach($roles as $role)
        <div class="role-card bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700" 
             data-name="{{ strtolower($role->name) }}">
            
            <!-- Card Header -->
            <div class="p-6 text-center border-b border-gray-200 dark:border-gray-700">
                <div class="w-16 h-16 mx-auto mb-4 relative">
                    <div class="w-full h-full rounded-full bg-gradient-to-br 
                        @if(strtolower($role->name) === 'admin') from-red-400 to-red-600
                        @elseif(strtolower($role->name) === 'editor') from-blue-400 to-blue-600
                        @elseif(strtolower($role->name) === 'reader') from-green-400 to-green-600
                        @else from-purple-400 to-purple-600
                        @endif
                        flex items-center justify-center border-4 border-gray-300 dark:border-gray-600">
                        <i class="text-white text-2xl
                            @if(strtolower($role->name) === 'admin') fas fa-crown
                            @elseif(strtolower($role->name) === 'editor') fas fa-edit
                            @elseif(strtolower($role->name) === 'reader') fas fa-eye
                            @else fas fa-user-tag
                            @endif"></i>
                    </div>
                </div>
                
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ ucfirst($role->name) }}</h3>
                
                <!-- Role Badge -->
                <div class="flex justify-center">
                    <span class="px-3 py-1 text-xs font-medium rounded-full
                        @if(strtolower($role->name) === 'admin') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                        @elseif(strtolower($role->name) === 'editor') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                        @elseif(strtolower($role->name) === 'reader') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                        @else bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300
                        @endif">
                        System Role
                    </span>
                </div>
            </div>

            <!-- Card Body with Role Info -->
            <div class="p-6">
                <div class="space-y-3">
                    <!-- Role ID -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Role ID:</span>
                        <span class="font-medium text-gray-900 dark:text-white">#{{ $role->id }}</span>
                    </div>
                    
                    <!-- Created Date -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Created:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $role->created_at->format('M d, Y') }}</span>
                    </div>
                    
                    <!-- Users Count -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Users:</span>
                        <span class="font-medium text-gray-900 dark:text-white">
                            {{ $role->users->count() }} assigned
                        </span>
                    </div>
                    
                    <!-- Guard Name -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Guard:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $role->guard_name }}</span>
                    </div>
                </div>
            </div>

            <!-- Card Footer with Actions -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 rounded-b-xl">
                <div class="flex justify-center space-x-3">
                    <!-- View Permissions -->
                    <a href="{{ route('setPermission', $role->id) }}" 
                       class="flex items-center px-3 py-2 text-sm font-medium text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 transition-colors">
                        <i class="fas fa-shield-alt mr-1"></i>Permissions
                    </a>
                    
                    @if(strtolower($role->name) !== 'admin')
                    <!-- Edit Role -->
                    <button data-modal-target="edit-role-modal-{{ $role->id }}" data-modal-toggle="edit-role-modal-{{ $role->id }}"
                            class="flex items-center px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    
                    <!-- Delete Role -->
                    <a href="{{ route('delete.role', $role->id) }}" 
                       class="flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors delete-link">
                        <i class="fas fa-trash-alt mr-1"></i>Delete
                    </a>
                    @else
                    <span class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                        <i class="fas fa-lock mr-1"></i>Protected
                    </span>
                    @endif
                </div>
            </div>

            <!-- Edit Role Modal -->
            @if(strtolower($role->name) !== 'admin')
            <div id="edit-role-modal-{{ $role->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full">
                <div class="relative w-full h-full max-w-md md:h-auto">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <div class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Role - {{ ucfirst($role->name) }}</h3>
                            <button type="button" class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="edit-role-modal-{{ $role->id }}">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <div class="p-4 md:p-5">
                            <form action="{{ route('update.role', $role->id) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label for="edit-name-{{ $role->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role Name</label>
                                    <input type="text" id="edit-name-{{ $role->id }}" name="name" value="{{ $role->name }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    Update Role
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    <div id="emptyState" class="hidden text-center py-12">
        <div class="text-gray-400 mb-4">
            <i class="fas fa-user-tag text-6xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No roles found</h3>
        <p class="text-gray-600 dark:text-gray-400">Try adjusting your search criteria.</p>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between mt-8">
        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
            Showing <span id="showingFrom">1</span> to <span id="showingTo">{{ min(8, $roles->count()) }}</span> of <span id="totalRoles">{{ $roles->count() }}</span> roles
        </div>
        <div class="flex items-center space-x-2">
            <button id="prevBtn" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div id="pagination" class="flex space-x-1"></div>
            <button id="nextBtn" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</div>

<!-- Add Role Modal -->
<div id="add-role-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full">
    <div class="relative w-full h-full max-w-md md:h-auto">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Add New Role</h3>
                <button type="button" class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="add-role-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5">
                <form action="{{ route('store.role') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" placeholder="Enter role name" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        Create Role
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Search, Filter, and Pagination -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const rolesGrid = document.getElementById('rolesGrid');
    const roleCards = document.querySelectorAll('.role-card');
    const emptyState = document.getElementById('emptyState');
    const roleCount = document.getElementById('roleCount');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const pagination = document.getElementById('pagination');
    const showingFrom = document.getElementById('showingFrom');
    const showingTo = document.getElementById('showingTo');
    const totalRoles = document.getElementById('totalRoles');

    let filteredCards = [...roleCards];
    let currentPage = 1;
    const itemsPerPage = 8;

    function filterCards() {
        const searchTerm = searchInput.value.toLowerCase();

        filteredCards = [...roleCards].filter(card => {
            const name = card.dataset.name;
            return name.includes(searchTerm);
        });

        currentPage = 1;
        updateDisplay();
    }

    function updateDisplay() {
        const totalItems = filteredCards.length;
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;

        // Hide all cards
        roleCards.forEach(card => {
            card.style.display = 'none';
        });

        // Show filtered cards for current page
        const cardsToShow = filteredCards.slice(startIndex, endIndex);
        cardsToShow.forEach(card => {
            card.style.display = 'block';
        });

        // Update counters
        roleCount.textContent = totalItems;
        totalRoles.textContent = totalItems;
        showingFrom.textContent = totalItems > 0 ? startIndex + 1 : 0;
        showingTo.textContent = Math.min(endIndex, totalItems);

        // Show/hide empty state
        if (totalItems === 0) {
            rolesGrid.style.display = 'none';
            emptyState.style.display = 'block';
        } else {
            rolesGrid.style.display = 'grid';
            emptyState.style.display = 'none';
        }

        // Update pagination
        updatePagination(totalPages);
    }

    function updatePagination(totalPages) {
        pagination.innerHTML = '';
        
        // Previous button state
        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || totalPages === 0;

        // Generate page numbers
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                const pageBtn = document.createElement('button');
                pageBtn.className = `px-3 py-2 text-sm font-medium border rounded-lg ${
                    i === currentPage 
                        ? 'text-blue-600 border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white' 
                        : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white'
                }`;
                pageBtn.textContent = i;
                pageBtn.onclick = () => {
                    currentPage = i;
                    updateDisplay();
                };
                pagination.appendChild(pageBtn);
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                const ellipsis = document.createElement('span');
                ellipsis.className = 'px-3 py-2 text-sm font-medium text-gray-500';
                ellipsis.textContent = '...';
                pagination.appendChild(ellipsis);
            }
        }
    }

    // Event listeners
    searchInput.addEventListener('input', filterCards);
    
    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            updateDisplay();
        }
    });
    
    nextBtn.addEventListener('click', () => {
        const totalPages = Math.ceil(filteredCards.length / itemsPerPage);
        if (currentPage < totalPages) {
            currentPage++;
            updateDisplay();
        }
    });

    // Initial display
    updateDisplay();
});
</script>

<!-- Modal Initialization Scripts -->
@if (session('show_edit_role_modal'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('edit-role-modal-' + {{ session('show_edit_role_modal') }});
        if(modal) { new Modal(modal).show(); }
    });
</script>
@endif

@if (session('show_add_role_modal'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('add-role-modal');
        if(modal) { new Modal(modal).show(); }
    });
</script>
@endif

@endsection