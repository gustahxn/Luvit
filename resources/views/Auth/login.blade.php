@extends('layouts.app')
@section('title', 'Login - Luvit')

@vite(['resources/js/pages/auth/login.js'])
@section('content')


<section class="login-section flex items-center justify-center mt-20 py-12 px-4">
    <!-- Animated Background Shapes -->
    <div class="bg-shapes">
        <div class="shape">
            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="30" cy="30" r="30" fill="url(#gradient1)"/>
                <defs>
                    <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#8b5cf6"/>
                        <stop offset="100%" style="stop-color:#ef4444"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="shape">
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="80" height="80" rx="20" fill="url(#gradient2)"/>
                <defs>
                    <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#14b8a6"/>
                        <stop offset="100%" style="stop-color:#8b5cf6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="shape">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <polygon points="20,5 35,35 5,35" fill="url(#gradient3)"/>
                <defs>
                    <linearGradient id="gradient3" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#ef4444"/>
                        <stop offset="100%" style="stop-color:#14b8a6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    <div class="login-container rounded-2xl p-8 w-full max-w-md">
        <!-- Brand Header -->
        <div class="brand-header">
            <div class="brand-logo-small">
                <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <h1 class="welcome-title">Bem-vindo de volta!</h1>
            <p class="welcome-subtitle">Entre na sua conta para continuar</p>
        </div>

        <!-- Error/Success Messages -->
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Oops!</strong> Verifique os dados informados:
                <ul class="mt-1 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" id="loginForm" class="enhanced-form">
            @csrf
            
            <!-- Email -->
            <div class="input-group">
                <label for="email" class="input-label">Email</label>
                <div class="input-icon pt-2">
                        <svg width="18"  height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                    </div>
                <input
                    type="email"
                    name="email"
                    id="email"
                    class="enhanced-input"
                    placeholder="seu@email.com"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                >
            </div>

            <!-- Password -->
            <div class="input-group">
                <label for="password" class="input-label">Senha</label>
                    <div class="input-icon pt-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="enhanced-input"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="password-toggle" onclick="togglePassword()">
                    <svg class="mt-2" id="eye-open" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg class="mt-2" id="eye-closed" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                    </svg>
                </button>
            </div>

            <!-- Remember Me & Options -->
            <div class="remember-section">
                 <div class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember" class="custom-checkbox">
                    <label for="remember" class="text-sm text-gray-300 cursor-pointer">Lembrar de mim</label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="enhanced-btn" id="submitBtn">
                Entrar na minha conta
            </button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span>ou continue com</span>
        </div>

        <!-- Social Login -->
        <div class="social-login">
            <a href="#" class="social-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Google
            </a>
            <a href="#" class="social-btn">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
                Facebook
            </a>
        </div>

        <!-- Auth Links -->
        <div class="auth-links">
            <p class="text-sm text-gray-400 mb-2">
                Não tem uma conta? 
                <a href="{{ route('register') }}" class="auth-link primary-link">Criar conta gratuita</a>
            </p>
            @if (Route::has('password.request'))
                <p class="text-sm">
                    <a href="{{ route('password.request') }}" class="auth-link">
                        Esqueceu sua senha?
                    </a>
                </p>
            @endif
        </div>
    </div>
</section>

