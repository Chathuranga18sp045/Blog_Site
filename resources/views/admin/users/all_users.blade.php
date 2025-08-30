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
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">All Users</h2>
            <p class="text-gray-600 dark:text-gray-400">Manage system users and their roles</p>
        </div>
        <button data-modal-target="add-user-modal" data-modal-toggle="add-user-modal" class="text-white bg-gradient-to-r from-primary/80 to-primary hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
            <i class="fas fa-plus mr-2"></i>Add User
        </button>
    </div>

    <!-- Search and Filter Bar -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <div class="relative flex-1 max-w-md">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" id="searchInput" placeholder="Search users..." class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
        </div>
        <div class="flex items-center gap-2">
            <select id="roleFilter" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
                <option value="admin">Admin</option>
            </select>
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Total: <span id="userCount">{{ $users->count() }}</span> users
            </div>
        </div>
    </div>

    <!-- Users Cards Grid -->
    <div id="usersGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-6">
        @foreach($users as $user)
        <div class="user-card bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700" 
             data-name="{{ strtolower($user->name) }}" 
             data-email="{{ strtolower($user->email) }}" 
             data-role="{{ strtolower($user->roles->pluck('name')->join(' ')) }}">
            
            <!-- Card Header with Avatar -->
            <div class="p-6 text-center border-b border-gray-200 dark:border-gray-700">
                <div class="w-20 h-20 mx-auto mb-4 relative">
                    @if($user->profile_photo_path)
                        <img src="{{ Storage::url($user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-4 border-gray-300 dark:border-gray-600">
                    @elseif($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-4 border-gray-300 dark:border-gray-600">
                    @else
                        <div class="w-full h-full rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center border-4 border-gray-300 dark:border-gray-600">
                            <span class="text-white text-xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <!-- Online Status Indicator -->
                    <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-400 border-2 border-white dark:border-gray-800 rounded-full"></div>
                </div>
                
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">{{ $user->name }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $user->email }}</p>
                
                <!-- Role Badge -->
                <div class="flex justify-center">
                    @foreach($user->roles as $role)
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            @if(strtolower($role->name) === 'admin') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300
                            @elseif(strtolower($role->name) === 'editor') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300
                            @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300
                            @endif">
                            {{ ucfirst($role->name) }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Card Body with User Info -->
            <div class="p-6">
                <div class="space-y-3">
                    <!-- User ID -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">User ID:</span>
                        <span class="font-medium text-gray-900 dark:text-white">#{{ $user->id }}</span>
                    </div>
                    
                    <!-- Created Date -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Created:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    
                    <!-- Email Verification -->
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Email:</span>
                        @if($user->email_verified_at)
                            <span class="flex items-center text-green-600 dark:text-green-400">
                                <i class="fas fa-check-circle mr-1"></i>Verified
                            </span>
                        @else
                            <span class="flex items-center text-yellow-600 dark:text-yellow-400">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Card Footer with Actions -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 rounded-b-xl">
                @if(!$user->roles->contains('name', 'admin'))
                <div class="flex justify-center space-x-3">
                    <button data-modal-target="edit-user-modal-{{ $user->id }}" data-modal-toggle="edit-user-modal-{{ $user->id }}" 
                            class="flex items-center px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    <a href="{{ route('user.delete', $user->id) }}" 
                       class="flex items-center px-3 py-2 text-sm font-medium text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors delete-link">
                        <i class="fas fa-trash-alt mr-1"></i>Delete
                    </a>
                </div>
                @else
                <div class="text-center">
                    <span class="text-sm text-gray-500 dark:text-gray-400 flex items-center justify-center">
                        <i class="fas fa-shield-alt mr-1"></i>Protected User
                    </span>
                </div>
                @endif
            </div>

            <!-- Edit User Modal -->
            <div id="edit-user-modal-{{ $user->id }}" tabindex="-1" class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full overflow-y-auto md:inset-0 h-modal md:h-full">
                <div class="relative w-full max-w-md">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Edit User - {{ $user->name }}</h3>
                        </div>
                        <div class="p-4">
                            <form action="{{ route('users.update', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <!-- Name Field -->
                                <div class="mb-5">
                                    <label for="name-{{ $user->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                                    <input type="text" id="name-{{ $user->id }}" name="name" value="{{ $user->name }}" required class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Email Field -->
                                <div class="mb-5">
                                    <label for="email-{{ $user->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                                    <input type="email" id="email-{{ $user->id }}" name="email" value="{{ $user->email }}" required class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Password Field (Optional) -->
                                <div class="mb-5">
                                    <label for="password-{{ $user->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password (Leave blank to keep current password)</label>
                                    <input type="password" id="password-{{ $user->id }}" name="password" placeholder="Enter new password (optional)" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('password')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Confirm Password Field -->
                                <div class="mb-5">
                                    <label for="password_confirmation-{{ $user->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm Password</label>
                                    <input type="password" id="password_confirmation-{{ $user->id }}" name="password_confirmation" placeholder="Confirm new password (optional)" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    @error('password_confirmation')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Role Selection Field -->
                                <div class="mb-5">
                                    <label for="role-{{ $user->id }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Assign Role</label>
                                    <select id="role-{{ $user->id }}" name="role" required class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <option value="" disabled>Select role</option>
                                        @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="w-full text-white bg-primary hover:bg-primary/70 rounded-lg text-sm px-5 py-2.5">
                                    Update User
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Empty State -->
    <div id="emptyState" class="hidden text-center py-12">
        <div class="text-gray-400 mb-4">
            <i class="fas fa-users text-6xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No users found</h3>
        <p class="text-gray-600 dark:text-gray-400">Try adjusting your search or filter criteria.</p>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between mt-8">
        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
            Showing <span id="showingFrom">1</span> to <span id="showingTo">{{ min(8, $users->count()) }}</span> of <span id="totalUsers">{{ $users->count() }}</span> users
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

<!-- Add User Modal -->
<div id="add-user-modal" tabindex="-1" class="fixed top-0 left-0 right-0 z-50 items-center justify-center hidden w-full overflow-y-auto md:inset-0 h-modal md:h-full">
    <div class="relative w-full max-w-md">
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
            <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Add New User</h3>
            </div>
            <div class="p-4">
                <form action="{{ route('users.store') }}" method="POST" id="createUserForm">
                    @csrf
                    <div class="mb-5">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter user name" value="{{ old('name') }}" required class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter user email" value="{{ old('email') }}" required class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter password" required class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="role" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Assign Role</label>
                        <select id="role" name="role" required class="bg-gray-50 border border-gray-300 rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select role</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full text-white bg-primary/90 hover:bg-primary rounded-lg text-sm px-5 py-2.5">
                        Create User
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
    const roleFilter = document.getElementById('roleFilter');
    const usersGrid = document.getElementById('usersGrid');
    const userCards = document.querySelectorAll('.user-card');
    const emptyState = document.getElementById('emptyState');
    const userCount = document.getElementById('userCount');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const pagination = document.getElementById('pagination');
    const showingFrom = document.getElementById('showingFrom');
    const showingTo = document.getElementById('showingTo');
    const totalUsers = document.getElementById('totalUsers');

    let filteredCards = [...userCards];
    let currentPage = 1;
    const itemsPerPage = 8;

    function filterCards() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedRole = roleFilter.value.toLowerCase();

        filteredCards = [...userCards].filter(card => {
            const name = card.dataset.name;
            const email = card.dataset.email;
            const role = card.dataset.role;

            const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
            const matchesRole = !selectedRole || role.includes(selectedRole);

            return matchesSearch && matchesRole;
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
        userCards.forEach(card => {
            card.style.display = 'none';
        });

        // Show filtered cards for current page
        const cardsToShow = filteredCards.slice(startIndex, endIndex);
        cardsToShow.forEach(card => {
            card.style.display = 'block';
        });

        // Update counters
        userCount.textContent = totalItems;
        totalUsers.textContent = totalItems;
        showingFrom.textContent = totalItems > 0 ? startIndex + 1 : 0;
        showingTo.textContent = Math.min(endIndex, totalItems);

        // Show/hide empty state
        if (totalItems === 0) {
            usersGrid.style.display = 'none';
            emptyState.style.display = 'block';
        } else {
            usersGrid.style.display = 'grid';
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
    roleFilter.addEventListener('change', filterCards);
    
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
@if (session('show_edit_user_modal'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('edit-user-modal-' + {{ session('show_edit_user_modal') }});
        if(modal) { new Modal(modal).show(); }
    });
</script>
@endif

@if (session('show_add_user_modal'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('add-user-modal');
        if(modal) { new Modal(modal).show(); }
    });
</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const createUserForm = document.getElementById('createUserForm');
        if (createUserForm) {
            createUserForm.addEventListener('submit', function (e) {
                let valid = true;
    
                // Remove previous error messages if any
                const removeError = (id) => {
                    const err = document.getElementById(id);
                    if (err) {
                        err.remove();
                    }
                };
    
                removeError('passwordConfirmError');
                removeError('emailError');
    
                // Password matching check
                const password = document.getElementById('password').value;
                const passwordConfirmation = document.getElementById('password_confirmation').value;
                if (password !== passwordConfirmation) {
                    valid = false;
                    const pwdError = document.createElement('p');
                    pwdError.id = 'passwordConfirmError';
                    pwdError.classList.add('mt-1', 'text-sm', 'text-red-500');
                    pwdError.innerText = 'Passwords do not match.';
                    document.getElementById('password_confirmation').parentElement.appendChild(pwdError);
                }
    
                // Email uniqueness check (simulate using a hard-coded value)
                const email = document.getElementById('email').value.trim();
                if (email === "existing@example.com") {
                    valid = false;
                    const emailError = document.createElement('p');
                    emailError.id = 'emailError';
                    emailError.classList.add('mt-1', 'text-sm', 'text-red-500');
                    emailError.innerText = 'Email already exists.';
                    document.getElementById('email').parentElement.appendChild(emailError);
                }
    
                if (!valid) {
                    e.preventDefault(); // Prevent form submission if validation fails
                }
            });
        }
    });
</script>

@endsection