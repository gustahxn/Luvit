@extends('layouts.app')

@section('title', 'Perfil de ' . $user->name)

@section('content')
<div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
    {{-- Profile Header --}}
    <div class="profile-header">
        {{-- Banner --}}
        <div class="h-48 md:h-64 rounded-t-2xl bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
            @if (!empty($likedMovies) && !empty($likedMovies[0]['backdrop_path']))
                <img src="https://image.tmdb.org/t/p/original{{ $likedMovies[0]['backdrop_path'] }}" class="w-full h-full object-cover opacity-30" alt="Banner do Perfil">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-ink to-transparent"></div>
        </div>

        {{-- Profile Info --}}
        <div class="px-4 md:px-8 pb-6 bg-ink/80 backdrop-blur-sm rounded-b-2xl">
            <div class="flex flex-col sm:flex-row justify-between items-start -mt-16 md:-mt-20">
                {{-- Avatar e Nome --}}
                <div class="flex items-end gap-4">
                    <div class="relative">
                        <img src="{{ $user->profile_picture ? Storage::url($user->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=f43f5e&color=fff&size=128' }}" 
                             alt="Avatar de {{ $user->name }}" 
                             class="w-28 h-28 md:w-36 md:h-36 rounded-full border-4 border-ink object-cover bg-gray-800">
                    </div>
                    <div class="mb-2">
                        <h1 class="text-2xl md:text-3xl font-bold text-white">{{ $user->name }}</h1>
                        <p class="text-sm text-gray-400">{{ '@' . $user->arroba }}</p>
                    </div>
                </div>
                
                {{-- Botão de Ação --}}
                <div class="mt-4 sm:mt-0">
                    @auth
                        @if (auth()->id() === $user->id)
                            <a href="{{ route('profile.edit', $user->arroba) }}" class="shine enhanced-btn bg-white/10 hover:bg-white/20 border border-white/20 hover:border-white/30 text-white font-semibold px-5 py-2.5 rounded-xl transition-all duration-300 backdrop-blur-sm hover:-translate-y-0.5">
                                Editar Perfil
                            </a>
                        @else
                            <button class="enhanced-btn bg-rose-600 hover:bg-rose-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-all duration-300 hover:-translate-y-0.5">
                                Seguir
                            </button>
                        @endif
                    @endauth
                </div>
            </div>

            <p class="mt-4 text-gray-300 max-w-2xl">{{ $user->bio ?? 'Ainda sem biografia.' }}</p>

            <div class="mt-4 flex items-center gap-6 text-sm text-gray-400">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Ingressou em {{ $user->created_at->translatedFormat('F \d\e Y') }}</span>
                </div>
                <a href="#" class="flex items-center gap-1 hover:text-white transition-colors">
                    <span class="font-bold text-white">{{ $user->following_count }}</span> Seguindo
                </a>
                <a href="#" class="flex items-center gap-1 hover:text-white transition-colors">
                    <span class="font-bold text-white">{{ $user->followers_count }}</span> Seguidores
                </a>
            </div>
        </div>
    </div>

    {{-- Abas de Navegação --}}
    <div class="mt-8" x-data="{ activeTab: 'liked' }">
        <div class="border-b border-white/10">
            <nav class="-mb-px flex space-x-8 px-4 md:px-8" aria-label="Tabs">
                <button @click="activeTab = 'liked'" :class="{ 'text-rose-400 border-rose-400': activeTab === 'liked', 'text-gray-400 border-transparent hover:text-white hover:border-gray-500': activeTab !== 'liked' }" class=" cursor-pointer whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 outline-none">
                    Curtidas
                </button>
                <button @click="activeTab = 'watchlist'" :class="{ 'text-rose-400 border-rose-400': activeTab === 'watchlist', 'text-gray-400 border-transparent hover:text-white hover:border-gray-500': activeTab !== 'watchlist' }" class="cursor-pointer whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 outline-none">
                    Watchlist
                </button>
                <button @click="activeTab = 'comments'" :class="{ 'text-rose-400 border-rose-400': activeTab === 'comments', 'text-gray-400 border-transparent hover:text-white hover:border-gray-500': activeTab !== 'comments' }" class="cursor-pointer whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 outline-none">
                    Comentários
                </button>
            </nav>
        </div>

        {{-- Conteúdo das Abas --}}
        <div class="mt-6">
            <div x-show="activeTab === 'liked'" x-transition x-cloak>
                @include('profile.partials._movie-grid', ['movies' => $likedMovies, 'emptyMessage' => 'Nenhum filme curtido ainda.'])
            </div>
            <div x-show="activeTab === 'watchlist'" x-transition x-cloak>
                @include('profile.partials._movie-grid', ['movies' => $watchlistMovies, 'emptyMessage' => 'Nenhum filme na sua watchlist ainda.'])
            </div>
            <div x-show="activeTab === 'comments'" x-transition x-cloak>
                @include('profile.partials._comments', ['comments' => $reviews])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush