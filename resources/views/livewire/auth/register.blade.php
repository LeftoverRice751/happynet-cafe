<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Sign Up') }} - Happy Net Cafe</title>
    
    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin: 0; padding: 0; font-family: 'Poppins', sans-serif; background-color: #000000; min-height: 100vh; color: #ffffff;">
    <style>
        .register-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .logo-section {
            flex: 0 0 60%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #000000;
            position: relative;
            overflow: hidden;
        }
        .logo-wrapper {
            text-align: center;
            z-index: 1;
        }
        .logo-placeholder {
            width: 280px;
            height: 280px;
            background: linear-gradient(145deg, rgba(255, 122, 0, 0.15), rgba(255, 122, 0, 0.05));
            border: 2px solid rgba(255, 122, 0, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 0 60px rgba(255, 122, 0, 0.2), inset 0 0 60px rgba(255, 122, 0, 0.1);
        }
        .logo-placeholder svg {
            width: 120px;
            height: 120px;
            color: #ff7a00;
        }
        .cafe-name {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }
        .cafe-name span {
            color: #ff7a00;
        }
        .cafe-tagline {
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            color: #a0a0a0;
            font-weight: 400;
        }
        .form-section {
            flex: 0 0 40%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #000000;
        }
        .register-card {
            width: 100%;
            max-width: 400px;
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 122, 0, 0.2);
            border-radius: 20px;
            padding: 1.5rem 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
        }
        .card-header {
            text-align: center;
            margin-bottom: 1rem;
        }
        .card-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #ffffff;
        }
        .card-header p {
            font-size: 0.875rem;
            color: #a0a0a0;
        }
        .session-status {
            background: rgba(255, 122, 0, 0.1);
            border: 1px solid rgba(255, 122, 0, 0.3);
            color: #ff7a00;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 0.875rem;
        }
        .form-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #a0a0a0;
            margin-bottom: 0.375rem;
        }
        .form-input, .form-select {
            width: 100%;
            padding: 0.625rem 0.875rem;
            background: rgba(30, 30, 30, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.875rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #ff7a00;
            box-shadow: 0 0 0 3px rgba(255, 122, 0, 0.15);
        }
        .form-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23a0a0a0'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
            padding-right: 2.5rem;
        }
        .form-select option {
            background-color: #1a1a1a;
            color: #ffffff;
        }
        .submit-btn {
            width: 100%;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #ff7a00 0%, #e66e00 100%);
            color: #000;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 122, 0, 0.3);
            margin-top: 0.25rem;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(255, 122, 0, 0.4);
        }
        .submit-btn:active {
            transform: translateY(0);
        }
        .login-link {
            text-align: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .login-link span {
            font-size: 0.875rem;
            color: #a0a0a0;
        }
        .login-link a {
            color: #ff7a00;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: #ff4d4d;
            font-size: 0.8125rem;
            margin-top: 0.5rem;
        }
        .password-input-wrapper {
            position: relative;
        }
        .password-input-wrapper .form-input {
            padding-right: 3rem;
        }
        .password-toggle {
            position: absolute;
            right: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a0a0a0;
            transition: color 0.2s ease;
        }
        .password-toggle:hover {
            color: #ff7a00;
        }
        .password-toggle svg {
            width: 20px;
            height: 20px;
        }
        .password-toggle .eye-off {
            display: none;
        }
        .password-toggle.showing .eye-on {
            display: none;
        }
        .password-toggle.showing .eye-off {
            display: block;
        }
        @media (max-width: 1024px) {
            .logo-section { flex: 0 0 50%; }
            .form-section { flex: 0 0 50%; }
        }
        @media (max-width: 768px) {
            .register-container { flex-direction: column; }
            .logo-section { flex: none; width: 100%; min-height: 30vh; padding: 2rem; }
            .logo-placeholder { width: 150px; height: 150px; margin-bottom: 1rem; }
            .logo-placeholder svg { width: 60px; height: 60px; }
            .cafe-name { font-size: 1.75rem; }
            .cafe-tagline { font-size: 0.875rem; }
            .form-section { flex: none; width: 100%; min-height: 70vh; padding: 1.5rem; }
            .register-card { padding: 1.5rem; border-radius: 16px; }
            .card-header h1 { font-size: 1.5rem; }
        }
        @media (max-width: 480px) {
            .logo-section { min-height: 25vh; }
            .logo-placeholder { width: 120px; height: 120px; }
            .logo-placeholder svg { width: 50px; height: 50px; }
            .cafe-name { font-size: 1.5rem; }
            .register-card { padding: 1.25rem; }
            .form-input, .form-select { padding: 0.75rem 0.875rem; }
            .submit-btn { padding: 0.875rem 1rem; }
        }
    </style>

    <div class="register-container">
        <!-- Left Side: Logo Section (60%) -->
        <div class="logo-section">
            <div class="logo-wrapper">
                <div class="logo-placeholder">
                    <!-- Placeholder Logo SVG - Replace with actual logo -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                    </svg>
                </div>
                <h1 class="cafe-name">Happy <span>Net</span> Cafe</h1>
                <p class="cafe-tagline">Your Gaming Destination</p>
            </div>
        </div>

        <!-- Right Side: Register Form (40%) -->
        <div class="form-section">
            <div class="register-card">
                <div class="card-header">
                    <h1>{{ __('Create Account') }}</h1>
                    <p>{{ __('Enter your details to get started') }}</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="session-status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">{{ __('Full Name') }}</label>
                        <input 
                            id="name"
                            type="text" 
                            name="name" 
                            class="form-input" 
                            value="{{ old('name') }}"
                            placeholder="{{ __('Enter your full name') }}"
                            required 
                            autofocus 
                            autocomplete="name"
                        >
                        @error('name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                        <input 
                            id="email"
                            type="email" 
                            name="email" 
                            class="form-input" 
                            value="{{ old('email') }}"
                            placeholder="email@example.com"
                            required 
                            autocomplete="email"
                        >
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="form-group">
                        <label for="role" class="form-label">{{ __('Role') }}</label>
                        <select 
                            id="role"
                            name="role" 
                            class="form-select" 
                            required
                        >
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>{{ __('Select your role') }}</option>
                            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>{{ __('Staff') }}</option>
                            <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>{{ __('Manager') }}</option>
                            <option value="supervisor" {{ old('role') === 'supervisor' ? 'selected' : '' }}>{{ __('Supervisor') }}</option>
                        </select>
                        @error('role')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <div class="password-input-wrapper">
                            <input 
                                id="password"
                                type="password" 
                                name="password" 
                                class="form-input" 
                                placeholder="{{ __('Create a password') }}"
                                required 
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password', this)">
                                <svg class="eye-on" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="eye-off" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                        <div class="password-input-wrapper">
                            <input 
                                id="password_confirmation"
                                type="password" 
                                name="password_confirmation" 
                                class="form-input" 
                                placeholder="{{ __('Confirm your password') }}"
                                required 
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)">
                                <svg class="eye-on" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="eye-off" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn" data-test="register-user-button">
                        {{ __('Create Account') }}
                    </button>
                </form>

                <div class="login-link">
                    <span>{{ __('Already have an account?') }}</span>
                    <a href="{{ route('login') }}">{{ __('Log in') }}</a>
                </div>
            </div>
        </div>
    </div>

    @fluxScripts
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                button.classList.add('showing');
            } else {
                input.type = 'password';
                button.classList.remove('showing');
            }
        }
    </script>
</body>
</html>
