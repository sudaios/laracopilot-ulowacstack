<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AnimeStream</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <!-- Logo Section -->
        <div class="text-center mb-8">
            <div class="bg-gradient-to-r from-pink-500 to-purple-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-2xl">
                <i class="fas fa-play-circle text-3xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">AnimeStream Admin</h1>
            <p class="text-gray-300">Sign in to manage your anime platform</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-white border-opacity-20">
            @if(session('success'))
                <div class="bg-green-500 bg-opacity-20 border border-green-500 text-green-100 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-100 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}
                    </div>
                </div>
            @endif
            
            <form method="POST" action="{{ route('admin.login') }}" id="loginForm">
                @csrf
                
                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-white text-sm font-semibold mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email Address
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300"
                           placeholder="Enter your email">
                    @error('email')
                        <p class="text-red-300 text-sm mt-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
                
                <!-- Password Field -->
                <div class="mb-6">
                    <label for="password" class="block text-white text-sm font-semibold mb-2">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-3 bg-white bg-opacity-20 border border-white border-opacity-30 rounded-lg text-white placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300"
                               placeholder="Enter your password">
                        <button type="button" id="togglePassword" class="absolute right-3 top-3 text-gray-300 hover:text-white transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-300 text-sm mt-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>
                
                <!-- Login Button -->
                <button type="submit" id="loginBtn" 
                        class="w-full bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
            </form>
            
            <!-- Demo Credentials -->
            <div class="mt-8 p-4 bg-blue-500 bg-opacity-20 border border-blue-500 border-opacity-30 rounded-lg">
                <h3 class="text-blue-100 font-semibold mb-3 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>Demo Credentials
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="text-blue-100">
                        <strong>Super Admin:</strong><br>
                        Email: admin@animestream.com<br>
                        Password: admin123
                    </div>
                    <div class="text-blue-100">
                        <strong>Manager:</strong><br>
                        Email: manager@animestream.com<br>
                        Password: manager123
                    </div>
                    <div class="text-blue-100">
                        <strong>Moderator:</strong><br>
                        Email: moderator@animestream.com<br>
                        Password: moderator123
                    </div>
                </div>
                
                <!-- Quick Login Buttons -->
                <div class="mt-4 space-y-2">
                    <button onclick="quickLogin('admin@animestream.com', 'admin123')" 
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded text-sm transition-colors">
                        Quick Login as Admin
                    </button>
                    <button onclick="quickLogin('manager@animestream.com', 'manager123')" 
                            class="w-full bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded text-sm transition-colors">
                        Quick Login as Manager
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Back to Website -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors duration-300 flex items-center justify-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Website
            </a>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        $('#togglePassword').click(function() {
            const passwordField = $('#password');
            const icon = $(this).find('i');
            
            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
        
        // Quick login function
        function quickLogin(email, password) {
            $('#email').val(email);
            $('#password').val(password);
        }
        
        // Form validation
        $('#loginForm').submit(function(e) {
            const email = $('#email').val().trim();
            const password = $('#password').val().trim();
            
            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return false;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long.');
                return false;
            }
            
            // Show loading state
            $('#loginBtn').html('<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...').prop('disabled', true);
        });
        
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Auto-hide alerts
        setTimeout(function() {
            $('.bg-green-500, .bg-red-500').fadeOut();
        }, 5000);
    </script>
</body>
</html>