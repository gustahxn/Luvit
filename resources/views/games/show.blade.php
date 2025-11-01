@extends('layouts.app')

@section('title', ($game['name'] ?? 'Game') . ' - Luvit')

@section('content')
<section class="luv-hero pt-4 pb-12 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 items-stretch">

            <div class="lg:col-span-1 flex justify-center lg:justify-start">
                <div class="poster-frame w-full max-w-md">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl h-full">
                        @if(!empty($game['background_image']))
                            <img 
                            src="{{ $game['background_image'] }}" 
                            alt="{{ $game['name'] }}"
                            class="poster-image w-full h-full object-cover object-center"
                            loading="eager"
                            >
                        @else
                            <div class="w-full h-[700px] bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl flex items-center justify-center">
                                <svg class="w-20 h-20 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                </svg>
                            </div>
                        @endif
                        
                        @if(!empty($game['rating']))
                            <div class="absolute top-4 right-4">
                                <div class="flex items-center gap-1 px-3 py-2 rounded-full bg-black/80 backdrop-blur-sm border border-white/20">
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span class="text-white font-bold text-sm">
                                        {{ number_format($game['rating'], 1) }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <h1 class="text-4xl md:text-5xl font-black text-white leading-tight tracking-tight">
                    {{ $game['name'] ?? 'Game' }}
                </h1>
                
                <div class="flex flex-wrap items-center gap-4 text-white/80 justify-start">
                    @if(!empty($game['released']))
                        <span class="flex items-center gap-2 px-3 py-1 rounded-full bg-gray-800/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($game['released'])->format('d/m/Y') }}
                        </span>
                    @endif
                    @if(!empty($game['playtime']))
                        <span class="flex items-center gap-2 px-3 py-1 rounded-full bg-gray-800/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $game['playtime'] }} horas de campanha
                        </span>
                    @endif
                    @if(!empty($game['metacritic']))
                        <span class="flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-500/20 border border-yellow-500/30 text-yellow-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Metacritic: {{ $game['metacritic'] }}
                        </span>
                    @endif

                    @if(!empty($game['platforms']))
                        @foreach($game['platforms'] as $platform)
                            <span class="px-3 py-1 rounded-full bg-blue-500/40 text-white/80 text-sm">
                                {{ $platform['platform']['name'] }}
                            </span>
                        @endforeach
                    @endif
                    @if(!empty($game['genres']))
                        @foreach($game['genres'] as $genre)
                            <span class="px-3 py-1 rounded-full bg-indigo-700/40 text-white/80 text-sm">
                                {{ $genre['name'] }}
                            </span>
                        @endforeach
                    @endif
                    @if(!empty($game['tags']))
                        @foreach($game['tags'] as $index => $tag)
                            @if($index >= 5)
                                @break
                            @endif
                            <span class="px-3 py-1 rounded-full bg-pink-600/40 text-white/80 text-sm">
                                {{ $tag['name'] }} 
                            </span>
                        @endforeach
                    @endif
                </div>

                @if(!empty($game['description_raw']))
                    <div class="space-y-3">
                        <h3 class="text-xl font-bold text-white">Descrição</h3>
                        <div id="game-description" class="transition-max-height text-white/80 text-justify leading-relaxed tracking-wider text-base line-clamp-5 transition-max-height duration-500 ease-in-out">
                            {{ $game['description_raw'] }}
                        </div>
                        <button id="toggle-description" class="text-blue-400 hover:text-blue-300 font-medium text-sm flex items-center gap-1">
                            <span id="toggle-text">Ler mais</span>
                            <svg id="toggle-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
.poster-image {
    border-radius: 12px;
    object-fit: cover;
}

.line-clamp-5 {
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-height: 10rem;
}

.description-expanded {
    max-height: 2000px !important;
    -webkit-line-clamp: unset !important;
    display: block !important;
    overflow: hidden;
}

.transition-max-height {
    transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

#toggle-icon.rotate-180 {
    transform: rotate(180deg);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('toggle-description');
    const desc = document.getElementById('game-description');
    const icon = document.getElementById('toggle-icon');
    const btnText = document.getElementById('toggle-text');

    if (!btn || !desc || !icon || !btnText) {
        return;
    }

    // Remove temporariamente o line-clamp para medir a altura total
    desc.style.maxHeight = 'none';
    desc.classList.remove('line-clamp-5');
    const fullHeight = desc.scrollHeight; 

    // Re-aplica o line-clamp
    desc.classList.add('line-clamp-5');
    const clampedHeight = desc.clientHeight;

    // Se o texto não precisa ser cortado, esconde o botão
    if (fullHeight <= clampedHeight) {
        btn.style.display = 'none';
        desc.classList.remove('line-clamp-5');
        return;
    }

    btn.addEventListener('click', () => {
        const isExpanded = desc.classList.contains('description-expanded');
        
        if (isExpanded) {
            desc.classList.remove('description-expanded');
            desc.classList.add('line-clamp-5'); 
            btnText.textContent = 'Ler mais';
            icon.classList.remove('rotate-180');
        } else {
            desc.classList.add('description-expanded');
            desc.classList.remove('line-clamp-5');
            btnText.textContent = 'Ler menos';
            icon.classList.add('rotate-180');
        }
    });
});
</script>
@endsection