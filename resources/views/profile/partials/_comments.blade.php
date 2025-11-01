<div class="space-y-6">
    @forelse ($comments as $comment)
        {{-- MELHORIA: O card foi simplificado. Não precisa mais mostrar o autor, pois já estamos no perfil dele. --}}
        <article class="comment-card p-5 rounded-2xl glass flex gap-4 transition-colors hover:bg-white/10">
            <div class="flex-shrink-0">
                <a href="/filme/{{ $comment->movie['tmdb_id'] }}">
                    <img src="https://image.tmdb.org/t/p/w154{{ $comment->movie['poster'] }}"
                         alt="Pôster de {{ $comment->movie['title'] }}"
                         class="w-20 h-28 object-cover rounded-lg hover:scale-105 transition-transform duration-300">
                </a>
            </div>
            <div class="flex-1">
                <p class="text-sm text-gray-400 mb-2">
                    Comentou em <a href="/filme/{{ $comment->movie['tmdb_id'] }}" class="font-semibold text-rose-400 hover:underline">{{ $comment->movie['title'] }}</a>
                    {{-- CORREÇÃO: Usando diffForHumans() para data amigável --}}
                    <span class="text-gray-500 text-xs">· {{ $comment->created_at->diffForHumans() }}</span>
                </p>
                <div class="prose prose-invert prose-sm max-w-none text-gray-300">
                    <p>{{ $comment->review }}</p>
                </div>
            </div>
        </article>
    @empty
        <div class="col-span-full text-center py-12 bg-white/5 rounded-lg flex flex-col items-center justify-center gap-4">
            {{-- MELHORIA: Empty state mais visual --}}
            <svg class="w-12 h-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
            <p class="text-gray-400">Nenhum comentário para exibir.</p>
        </div>
    @endforelse
</div>  