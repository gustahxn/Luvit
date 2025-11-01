@extends('layouts.app')
@section('title', 'Editar Perfil - Luvit')

@vite(['resources/js/pages/profile/edit.js'])

@section('content')

<section class="edit-profile-section min-h-screen py-12 px-4">
    <div class="container mx-auto max-w-4xl">
        <!-- Header com Voltar -->
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('profile.show', $user->arroba) }}" 
               class="back-button">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-white">Editar Perfil</h1>
                <p class="text-gray-400 mt-1">Atualize suas informações pessoais</p>
            </div>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="alert alert-success mb-6">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-error mb-6">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <strong class="font-semibold">Ops! Corrija os seguintes erros:</strong>
                    <ul class="mt-2 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update', $user->arroba) }}" enctype="multipart/form-data" id="editProfileForm">
            @csrf
            @method('PUT')

            <!-- Card: Foto de Perfil -->
            <div class="card mb-6">
                <div class="card-header">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h2>Foto de Perfil</h2>
                </div>
                <div class="card-body">
                    <div class="profile-upload-section">
                        <input type="file" name="profile_picture" id="profile_picture" accept="image/*" class="hidden">
                        
                        <label for="profile_picture" class="profile-preview-large">
                            <img id="imagePreview" 
                                 src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://cdn.pixabay.com/photo/2012/04/26/19/43/profile-42914_1280.png' }}" 
                                 alt="Profile Preview" 
                                 class="profile-image">
                            <div class="upload-overlay">
                                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-g font-semibold">Clique para alterar</span>
                                <span class="text-sm opacity-75 mt-1">Máximo 5MB</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Card: Informações Básicas -->
            <div class="card mb-6">
                <div class="card-header">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <h2>Informações Básicas</h2>
                </div>
                <div class="card-body">
                    <!-- Nome Completo -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Nome Completo
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-input"
                            placeholder="Seu nome completo"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                    </div>

                    <!-- Username/Arroba -->
                    <div class="form-group">
                        <label for="arroba" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                            Nome de Usuário (Arroba)
                        </label>
                        <div class="username-input-wrapper">
                            <span class="username-prefix">@</span>
                            <input
                                type="text"
                                name="arroba"
                                id="arroba"
                                class="form-input username-input"
                                placeholder="seuusuario"
                                value="{{ old('arroba', $user->arroba) }}"
                                required
                                pattern="[a-zA-Z0-9_]{3,20}"
                            >
                            <div class="username-feedback" id="username-feedback"></div>
                        </div>
                        <div class="username-status" id="username-status">
                            3-20 caracteres, apenas letras, números e _
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-input"
                            placeholder="seu@email.com"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                    </div>

                    <!-- Bio -->
                    <div class="form-group">
                        <label for="bio" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            Sobre Você
                        </label>
                        <textarea
                            name="bio"
                            id="bio"
                            class="form-textarea"
                            placeholder="Conte um pouco sobre você, seus gostos cinematográficos, jogos favoritos..."
                            rows="4"
                            maxlength="500"
                        >{{ old('bio', $user->bio) }}</textarea>
                        <div class="char-counter" id="bio-counter">{{ strlen($user->bio ?? '') }}/500 caracteres</div>
                    </div>
                </div>
            </div>

            <!-- Card: Alterar Senha -->
            <div class="card mb-6">
                <div class="card-header">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <h2>Alterar Senha</h2>
                </div>
                <div class="card-body">
                    <p class="text-sm text-gray-400 mb-6">Deixe em branco se não quiser alterar a senha</p>

                    <!-- Senha Atual -->
                    <div class="form-group">
                        <label for="current_password" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            Senha Atual
                        </label>
                        <input
                            type="password"
                            name="current_password"
                            id="current_password"
                            class="form-input"
                            placeholder="••••••••"
                        >
                    </div>

                    <!-- Nova Senha -->
                    <div class="form-group">
                        <label for="new_password" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            Nova Senha
                        </label>
                        <input
                            type="password"
                            name="new_password"
                            id="new_password"
                            class="form-input"
                            placeholder="••••••••"
                            minlength="8"
                        >
                        <div class="password-strength" id="password-strength">
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                            <div class="strength-bar"></div>
                        </div>
                    </div>

                    <!-- Confirmar Nova Senha -->
                    <div class="form-group">
                        <label for="new_password_confirmation" class="form-label">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Confirmar Nova Senha
                        </label>
                        <input
                            type="password"
                            name="new_password_confirmation"
                            id="new_password_confirmation"
                            class="form-input"
                            placeholder="••••••••"
                        >
                    </div>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex gap-4">
                <a href="{{ route('profile.show', $user->arroba) }}" class="btn-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancelar
                </a>

                <button type="submit" id="submitBtn" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Salvar Alterações</span>
                </button>
            </div>
        </form>
    </div>
</section>

<style>
/* Background */
.edit-profile-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
}

/* Back Button */
.back-button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: rgba(139, 92, 246, 0.1);
    border: 1px solid rgba(139, 92, 246, 0.2);
    border-radius: 12px;
    color: #8b5cf6;
    transition: all 0.3s ease;
}

.back-button:hover {
    background: rgba(139, 92, 246, 0.2);
    border-color: rgba(139, 92, 246, 0.4);
    transform: translateX(-4px);
}

/* Cards */
.card {
    background: rgba(17, 24, 39, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(139, 92, 246, 0.1);
    border-radius: 16px;
    overflow: hidden;
}

.card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 24px;
    background: rgba(139, 92, 246, 0.05);
    border-bottom: 1px solid rgba(139, 92, 246, 0.1);
}

.card-header svg {
    color: #8b5cf6;
}

.card-header h2 {
    font-size: 1.25rem;
    font-weight: 600;
    color: white;
}

.card-body {
    padding: 24px;
}

/* Alerts */
.alert {
    padding: 16px;
    border-radius: 12px;
    display: flex;
    align-items: start;
    gap: 12px;
}

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: #10b981;
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #ef4444;
}

/* Profile Upload */
.profile-upload-section {
    display: flex;
    justify-content: center;
    padding: 20px;
}

.profile-preview-large {
    position: relative;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 4px solid rgba(139, 92, 246, 0.3);
}

.profile-preview-large:hover {
    border-color: rgba(139, 92, 246, 0.6);
    transform: scale(1.05);
}

.profile-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.85);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
}

.profile-preview-large:hover .upload-overlay {
    opacity: 1;
}

/* Form Groups */
.form-group {
    margin-bottom: 24px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #e5e7eb;
    margin-bottom: 8px;
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 12px 16px;
    background: rgba(31, 41, 55, 0.5);
    border: 2px solid rgba(139, 92, 246, 0.2);
    border-radius: 12px;
    color: white;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    outline: none;
}

.form-input:focus,
.form-textarea:focus {
    background: rgba(31, 41, 55, 0.8);
    border-color: rgba(139, 92, 246, 0.6);
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
}

.form-input.valid {
    border-color: rgba(16, 185, 129, 0.5);
}

.form-input.invalid {
    border-color: rgba(239, 68, 68, 0.5);
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
    font-family: inherit;
}

/* Username Input */
.username-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.username-prefix {
    position: absolute;
    left: 16px;
    color: #8b5cf6;
    font-weight: 600;
    font-size: 1.1rem;
    pointer-events: none;
    z-index: 10;
}

.username-input {
    padding-left: 40px !important;
    padding-right: 48px !important;
}

.username-feedback {
    position: absolute;
    right: 16px;
    display: flex;
    align-items: center;
    pointer-events: none;
}

.username-status {
    font-size: 0.75rem;
    margin-top: 8px;
    color: #9ca3af;
    transition: color 0.3s ease;
}

.username-status.checking {
    color: #8b5cf6;
}

.username-status.available {
    color: #10b981;
}

.username-status.unavailable {
    color: #ef4444;
}

.username-status.invalid {
    color: #f59e0b;
}

/* Password Strength */
.password-strength {
    display: flex;
    gap: 8px;
    margin-top: 8px;
}

.strength-bar {
    flex: 1;
    height: 4px;
    background: rgba(75, 85, 99, 0.3);
    border-radius: 2px;
    transition: all 0.3s ease;
}

.strength-bar.weak {
    background: #ef4444;
}

.strength-bar.medium {
    background: #f59e0b;
}

.strength-bar.strong {
    background: #10b981;
}

/* Character Counter */
.char-counter {
    font-size: 0.75rem;
    color: #9ca3af;
    text-align: right;
    margin-top: 8px;
}

.char-counter.warning {
    color: #f59e0b;
}

.char-counter.error {
    color: #ef4444;
}

/* Buttons */
.btn-primary {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
    color: white;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
}

.btn-primary:active {
    transform: translateY(0);
}

.btn-primary.loading {
    position: relative;
    color: transparent;
}

.btn-primary.loading::after {
    content: "";
    position: absolute;
    width: 20px;
    height: 20px;
    border: 3px solid white;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.btn-secondary {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 24px;
    background: rgba(75, 85, 99, 0.3);
    color: white;
    border-radius: 12px;
    border: 2px solid rgba(75, 85, 99, 0.5);
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: rgba(75, 85, 99, 0.5);
    border-color: rgba(75, 85, 99, 0.7);
}

/* Responsive */
@media (max-width: 768px) {
    .card-body {
        padding: 16px;
    }
    
    .profile-preview-large {
        width: 150px;
        height: 150px;
    }
}
</style>

@endsection