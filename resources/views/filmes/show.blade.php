@extends('layouts.app')
@vite(['resources/js/pages/filmes/show.js'])
@section('content')
<style>
  
</style>

<section class="luv-hero pt-24 pb-12">
    <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative">
        <div class="flex flex-col lg:flex-row items-start lg:items-stretch gap-8">
            <div class="w-full lg:w-1/3">
                <div class="poster-frame">
                    <img
                    src="{{ $filme['poster_path'] ? 'https://image.tmdb.org/t/p/w500/'.$filme['poster_path'] : '/images/placeholder-poster.png' }}"
                    alt="{{ $filme['title'] }}"
                    class="rounded-2xl w-full h-auto object-cover poster-image"
                    />
                </div>
            </div>

            <div class="w-full lg:flex-1 flex flex-col gap-6">
                <div class="text-center lg:text-left">
                    <h1 class="text-4xl md:text-5xl font-titulo font-bold tracking-tight text-white flex items-baseline justify-center lg:justify-start gap-3 flex-wrap">
                        {{ $filme['title'] ?? $filme['name'] }}
                        
                        @if(!empty($filme['release_date']))
                            <span class="text-gray-400 text-2xl font-semibold opacity-70">
                                ({{ substr($filme['release_date'], 0, 4) }})
                            </span>
                        @endif
                    </h1>

                    <p class="mt-3 text-gray-300 max-w-3xl mx-auto lg:mx-0">
                        {{ $filme['overview'] ?? 'Sinopse não disponível.' }}
                    </p>
                </div>

                <div class="luv-card rounded-5xl p-5">
                    <ul role="list" class="divide-y divide-gray-700/40">
                        <li class="py-3 hover:bg-white/5 rounded-lg transition">
                            <div class="flex items-center justify-center lg:justify-center gap-5">
                                @if(!empty($filme['vote_average']))
                                        <div class="flex items-center gap-2 px-3 py-1 rounded-xl backdrop-blur-sm border border-white/20">
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span class="font-semibold">{{ number_format($filme['vote_average'],1) }}</span>
                                        </div>
                                    @endif
                                <a href="#reviews-section" onclick="scrollToReviews()"
                                   class="luv-btn px-5 py-2 rounded-lg text-sm font-semibold">
                                   Avaliar
                                </a>
                                <a target="_blank" rel="noopener"
                                   href="https://www.youtube.com/results?search_query={{ urlencode(($filme['title'] ?? $filme['name']).' trailer') }}"
                                   class="luv-btn px-5 py-2 rounded-lg text-sm font-semibold">
                                    Ver trailer
                                </a>
                                
                            </div>
                        </li>

                 

                        <li class="py-3">
                            <div class="flex items-center justify-center gap-5">
                                <form id="likeForm" action="{{ route('filme.like.toggle', $filme['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" id="likeBtn"
                                            class="cursor-pointer group relative inline-flex items-center justify-center w-11 h-11 rounded-full border border-emerald-400/40 text-emerald-400 hover:text-emerald-300 hover:border-emerald-300 transition-all"
                                            title="Favoritar">
                                        @if($likeExists)
                                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z"/>
                                            </svg>
                                        @else
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z"/>
                                            </svg>
                                        @endif
                                        <span class="absolute -z-10 inset-0 rounded-full"
                                                style="background: radial-gradient(120px 40px at 50% 50%, rgba(16,185,129,.15), transparent 40%);"></span>
                                    </button>
                                </form>

                                <div class="text-center">
                                    <div class="like-count">{{ $likeCount }} Likes</div>
                                </div>

                                <div class="flex items-center justify-center gap-5">
                               <!-- Botão de salvar (watchlist) -->
                                <form id="watchlistForm" action="{{ route('filme.watchlist.toggle', $filme['id']) }}" method="POST">
                                    @csrf
                                    <button type="submit" id="watchlistBtn"
                                        class="group relative inline-flex items-center justify-center w-11 h-11 rounded-full border border-rose-400/40 text-rose-400 hover:text-rose-300 hover:border-rose-300 transition-all overflow-hidden"
                                        title="Salvar na sua lista">
                                        
                                        @if($watchlistExists)
                                            <!-- Ícone cheio (já salvo) -->
                                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M5 3a2 2 0 0 0-2 2v16l9-4 9 4V5a2 2 0 0 0-2-2H5z"/>
                                            </svg>
                                        @else
                                            <!-- Ícone contorno (não salvo ainda) -->
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M5 3a2 2 0 0 0-2 2v16l9-4 9 4V5a2 2 0 0 0-2-2H5z"/>
                                            </svg>
                                        @endif

                                        <!-- Efeito de fundo animado -->
                                        <span class="absolute -z-10 inset-0 rounded-full opacity-0 group-hover:opacity-100 transition duration-300"
                                            style="background: radial-gradient(120px 40px at 50% 50%, rgba(239,68,68,.25), transparent 40%);">
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>

                @if(!empty($filme['genres']))
                <div class="mt-2 flex flex-wrap justify-center lg:justify-start">
                    @foreach($filme['genres'] as $genre)
                        <span class="tag-first">
                            <svg class="w-3.5 h-3.5 opacity-80" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="3"/></svg>
                            {{ $genre['name'] }}
                        </span>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
    <section id="reviews-section" class="py-10 lg:py-14">
        <div class="max-w-3xl mx-auto text-center mb-10">
            <div class="flex items-center justify-center gap-3">
                <h2 class="text-3xl md:text-4xl font-titulo font-bold text-white mb-8">Reviews</h2>
            </div>
            <p class="text-gray-400 mt-2">Compartilhe sua opinião e veja o que a comunidade achou.</p>
        </div>

        <form action="{{ route('filme.review.add', $filme['id']) }}" method="POST" class="mb-12 luv-card rounded-2xl p-6">
            @csrf
            <div class="mb-6">
                <label for="review" class="block mb-3 text-sm font-medium text-gray-300">Compartilhe sua opinião</label>
                <textarea id="review" name="review" rows="4"
                    class="w-full px-4 py-3 text-sm text-gray-200 bg-transparent border border-gray-700 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 placeholder-gray-400 transition-all duration-200 resize-none"
                    placeholder="O que você achou deste filme?">{{ old('review') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center">
                    <span class="mr-3 text-sm font-medium text-gray-300">Avaliação:</span>
                    <div class="rating">
                        @php $reviewId = uniqid('r'); @endphp
                        @for ($i = 1; $i <= 5; $i++)
                            <input type="radio" id="star-{{ $reviewId }}-{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}>
                            <label for="star-{{ $reviewId }}-{{ $i }}">
                                <svg viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                             </label>
                         @endfor
                    </div>
                </div>
            </div>

                <button type="submit"
                    class="luv-btn px-6 py-2.5 text-sm font-semibold rounded-lg mt-4">
                    Publicar review
                </button>
            </div>
        </form>

    <div class="flex justify-center">
    <div class="space-y-6 w-full max-w-3xl">
        @foreach($reviews as $review)
            <div class="review-item mb-8 p-5 rounded-xl">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        @if($review->user->profile_picture)
                            <img src="{{ Storage::url($review->user->profile_picture) }}" alt="{{ $review->user->name }}" class="user-avatar">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=random&color=fff" alt="{{ $review->user->name }}" class="user-avatar">
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="review-user text-white font-semibold hover:text-indigo-400 transition">{{ $review->user->name }}</span>
                            <span class="review-date text-gray-400 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="review-content">
                            <p class="whitespace-pre-line text-gray-200">{{ $review->review }}</p>
                        </div>

                        @if($review->rating)
                            <div class="mt-3 flex items-center">
                                <div class="flex">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-sm text-gray-400 ml-2">{{ $review->rating }}/5</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    </section>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js" defer></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js" defer></script>

@endsection