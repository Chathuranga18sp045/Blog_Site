<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-teal-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-700 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
         <div class="sm:mx-auto sm:w-full sm:max-w-md -mt-10">
            <!-- Logo Section -->
            <div class="flex justify-center -mb-10">
                <div class="p-4">
                    <img src="{{ asset('image/logo.png') }}" alt="Vampior Designs Logo" class="w-24 h-24 object-contain" />
                </div>
            </div>
            
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                Create New Password
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                Choose a strong password to secure your account
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm py-8 px-6 shadow-2xl rounded-2xl border border-white/20 dark:border-gray-700/50 sm:px-10">
                <!-- Validation Errors -->
                <x-validation-errors class="mb-4" />

                <!-- Security Notice -->
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-emerald-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.012-3a7.5 7.5 0 11-9.018 9.018"></path>
                        </svg>
                        <div class="text-sm text-emerald-800 dark:text-emerald-200">
                            <p class="font-medium">Password Requirements:</p>
                            <ul class="mt-2 space-y-1 text-xs">
                                <li>• At least 8 characters long</li>
                                <li>• Mix of letters, numbers and symbols</li>
                                <li>• Different from your previous password</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div>
                        <x-label for="email" value="{{ __('Email Address') }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                </svg>
                            </div>
                            <x-input id="email" 
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed" 
                                   type="email" 
                                   name="email" 
                                   :value="old('email', $request->email)" 
                                   readonly />
                        </div>
                    </div>

                    <!-- New Password -->
                    <div>
                        <x-label for="password" value="{{ __('New Password') }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <x-input id="password" 
                                   class="block w-full pl-10 pr-12 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white/50 dark:bg-gray-700/50 backdrop-blur-sm placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200" 
                                   type="password" 
                                   name="password" 
                                   placeholder="Enter your new password"
                                   required 
                                   autofocus />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" 
                                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors duration-200"
                                        onclick="togglePassword('password')">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Password Strength Indicator -->
                        <div class="mt-2">
                            <div class="flex items-center space-x-2 text-xs">
                                <span class="text-gray-500 dark:text-gray-400">Strength:</span>
                                <div class="flex space-x-1 flex-1">
                                    <div class="h-1 w-8 bg-gray-200 dark:bg-gray-700 rounded-full" id="strength-1"></div>
                                    <div class="h-1 w-8 bg-gray-200 dark:bg-gray-700 rounded-full" id="strength-2"></div>
                                    <div class="h-1 w-8 bg-gray-200 dark:bg-gray-700 rounded-full" id="strength-3"></div>
                                    <div class="h-1 w-8 bg-gray-200 dark:bg-gray-700 rounded-full" id="strength-4"></div>
                                </div>
                                <span id="strength-text" class="text-gray-500 dark:text-gray-400">Weak</span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div>
                        <x-label for="password_confirmation" value="{{ __('Confirm New Password') }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300" />
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <x-input id="password_confirmation" 
                                   class="block w-full pl-10 pr-12 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white/50 dark:bg-gray-700/50 backdrop-blur-sm placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200" 
                                   type="password" 
                                   name="password_confirmation" 
                                   placeholder="Confirm your new password"
                                   required />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button" 
                                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors duration-200"
                                        onclick="togglePassword('password_confirmation')">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="mt-2" id="password-match-indicator" style="display: none;">
                            <div class="flex items-center text-xs">
                                <svg class="h-3 w-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                <span id="match-text">Passwords match</span>
                            </div>
                        </div>
                    </div>

                    <!-- Reset Password Button -->
                    <div>
                        <x-button class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-emerald-200 group-hover:text-emerald-100 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </span>
                            {{ __('Reset Password') }}
                        </x-button>
                    </div>
                </form>

                <!-- Security Note -->
                <div class="mt-8 p-4 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-amber-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.96-.833-2.732 0L3.232 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div class="text-xs text-gray-600 dark:text-gray-400">
                            <p class="font-medium text-gray-900 dark:text-gray-100">Security Tip:</p>
                            <p class="mt-1">After resetting your password, you'll be automatically signed out from all devices for security. You'll need to sign in again with your new password.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                © {{ date('Y') }} Vampior Designs. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
            field.setAttribute('type', type);
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            const indicators = ['strength-1', 'strength-2', 'strength-3', 'strength-4'];
            const text = document.getElementById('strength-text');
            
            // Reset all indicators
            indicators.forEach(id => {
                document.getElementById(id).className = 'h-1 w-8 bg-gray-200 dark:bg-gray-700 rounded-full';
            });
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            const colors = ['bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-green-400'];
            const labels = ['Weak', 'Fair', 'Good', 'Strong'];
            
            for (let i = 0; i < strength; i++) {
                document.getElementById(indicators[i]).className = `h-1 w-8 ${colors[strength-1]} rounded-full`;
            }
            
            text.textContent = labels[strength-1] || 'Weak';
            text.className = `text-${colors[strength-1]?.split('-')[1] || 'gray'}-600`;
        }

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;
            const indicator = document.getElementById('password-match-indicator');
            const matchText = document.getElementById('match-text');
            
            if (confirmation.length > 0) {
                indicator.style.display = 'block';
                if (password === confirmation) {
                    indicator.className = 'mt-2 text-green-600';
                    matchText.textContent = 'Passwords match';
                } else {
                    indicator.className = 'mt-2 text-red-600';
                    matchText.textContent = 'Passwords do not match';
                }
            } else {
                indicator.style.display = 'none';
            }
        }

        document.getElementById('password').addEventListener('input', function(e) {
            checkPasswordStrength(e.target.value);
            checkPasswordMatch();
        });

        document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);
    </script>
</x-guest-layout>