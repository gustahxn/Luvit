@extends('layouts.app')
@section('title', 'Criar Conta - Luvit')

@vite(['resources/js/pages/auth/register.js'])

@section('content')

<section class="register-section flex items-center justify-center py-8 px-4">
    <!-- Animated Background Shapes -->
    <div class="bg-shapes">
        <div class="shape">
            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="40" cy="40" r="40" fill="url(#gradient1)"/>
                <defs>
                    <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#8b5cf6"/>
                        <stop offset="100%" style="stop-color:#ef4444"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="shape">
            <svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="100" height="100" rx="25" fill="url(#gradient2)"/>
                <defs>
                    <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#14b8a6"/>
                        <stop offset="100%" style="stop-color:#8b5cf6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="shape">
            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                <polygon points="30,5 55,50 5,50" fill="url(#gradient3)"/>
                <defs>
                    <linearGradient id="gradient3" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#ef4444"/>
                        <stop offset="100%" style="stop-color:#14b8a6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
        <div class="shape">
            <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M35 0L43.4 26.6L70 35L43.4 43.4L35 70L26.6 43.4L0 35L26.6 26.6L35 0Z" fill="url(#gradient4)"/>
                <defs>
                    <linearGradient id="gradient4" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#8b5cf6"/>
                        <stop offset="50%" style="stop-color:#ef4444"/>
                        <stop offset="100%" style="stop-color:#14b8a6"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    <div class="register-container rounded-3xl p-8 w-full max-w-lg">
        <!-- Brand Header -->
        <div class="brand-header">
            <div class="brand-logo-register">
                <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <h1 class="welcome-title">Junte-se ao Luvit</h1>
            <p class="welcome-subtitle">Crie sua conta e descubra um novo mundo de entretenimento</p>
        </div>

        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step-item active" id="step-indicator-1">
                <div class="step-number">1</div>
                <span>Informações Básicas</span>
            </div>
            <div class="step-connector" id="connector-1"></div>
            <div class="step-item" id="step-indicator-2">
                <div class="step-number">2</div>
                <span>Perfil</span>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Oops!</strong> Verifique os dados informados:
                <ul class="mt-1 ml-4 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm" class="enhanced-form">
            @csrf

            <!-- Step 1: Basic Information -->
            <div id="step1" class="form-step">
                <!-- Nome -->
                <div class="input-group">
                    <label for="name" class="input-label">Nome Completo</label>
                    <div class="input-icon pt-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="enhanced-input"
                        placeholder="Seu nome completo"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                    >
                </div>

                <!-- Username/Arroba -->
                <div class="input-group">
                    <label for="username" class="input-label">Nome de Usuário (3-20 caracteres)</label>
                    <div class="username-input-wrapper">
                    <input
                        type="text"
                        name="arroba"
                        id="username"
                        class="enhanced-input username-input"
                        placeholder="seuusuario"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        pattern="[a-zA-Z0-9_]{3,20}"
                        data-validation="username"
                    >
                    <div class="username-feedback" id="username-feedback">
                        <!-- Status icon will be inserted here -->
                    </div>
                    <div id="username-status" class="username-status">
                        <!-- Status message will be shown here -->
                    </div>
                </div>

                    
                </div>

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
                    >
                </div>

                <!-- Senha -->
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
                        autocomplete="new-password"
                        minlength="8"
                    >
                    <div class="password-strength" id="password-strength">
                        <div class="strength-bar" id="strength-1"></div>
                        <div class="strength-bar" id="strength-2"></div>
                        <div class="strength-bar" id="strength-3"></div>
                        <div class="strength-bar" id="strength-4"></div>
                    </div>
                </div>

                <!-- Confirmar Senha -->
                <div class="input-group">
                    <label for="password_confirmation" class="input-label">Confirmar Senha</label>
                    <div class="input-icon pt-2">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="enhanced-input"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="button" id="nextBtn" class="btn-primary w-full">
                    <span>Continuar</span>
                    <svg class="w-5 h-5 ml-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </div>

            <!-- Step 2: Profile Information -->
            <div id="step2" class="form-step hidden">
                <!-- Profile Picture Upload -->
                <div class="profile-upload">
                    <label for="profile_picture" class="input-label text-center block mb-4">Foto de Perfil (Opcional)</label>
                    
                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="hidden">
                    
                    <label for="profile_picture" class="profile-preview">
                        <img id="imagePreview" src="https://cdn.pixabay.com/photo/2012/04/26/19/43/profile-42914_1280.png" 
                             alt="Profile Preview" class="profile-image">
                        <div class="upload-overlay">
                            <div class="text-center">
                                <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <span class="text-sm font-medium">Alterar Foto</span>
                            </div>
                        </div>
                    </label>
                    
                    <p class="text-xs text-gray-400 mt-2">Clique na imagem para selecionar uma foto</p>
                </div>

                <!-- Bio/Description -->
                <div class="input-group">
                    <label for="bio" class="input-label">Sobre Você (Opcional)</label>
                    <textarea
                        name="bio"
                        id="bio"
                        class="enhanced-textarea"
                        placeholder="Conte um pouco sobre você, seus gostos cinematográficos, jogos favoritos..."
                        maxlength="500"
                    >{{ old('bio') }}</textarea>
                    <div class="char-counter" id="bio-counter">0/500 caracteres</div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button type="button" id="backBtn" class="btn-secondary flex-1">
                        <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                        </svg>
                        Voltar
                    </button>

                    <button type="submit" id="submitBtn" class="btn-primary flex-1">
                        <span>Criar Conta</span>
                        <svg class="w-5 h-5 ml-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </form>

        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-bar" id="progress-bar" style="width: 50%"></div>
        </div>

        <!-- Auth Links -->
        <div class="auth-links">
            <p class="text-sm text-gray-400">
                Já tem uma conta? 
                <a href="{{ route('login') }}" class="auth-link primary-link">Fazer login</a>
            </p>
        </div>
    </div>
</section>


