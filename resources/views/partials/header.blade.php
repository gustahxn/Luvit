<nav class="fixed top-0 inset-x-0 z-50">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mt-3 glass-nav rounded-2xl px-4 py-3 flex items-center justify-between shadow-2xl">
      <!-- Logo -->
      <a href="/" class="flex items-center gap-3 group">
        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-rose-500 via-pink-500 to-purple-600 grid place-items-center text-white font-black ring-2 ring-white/20 group-hover:ring-rose-400/50 transition-all duration-300">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
          </svg>
        </div>
        <span class="text-xl md:text-2xl font-extrabold tracking-tight">
          <span class="bg-gradient-to-r from-white to-gray-200 bg-clip-text text-transparent">Luvit</span>
          <span class="text-rose-400 animate-pulse">•</span>
        </span>
      </a>

      <!-- Desktop Navigation -->
      <ul class="hidden lg:flex items-center gap-8 text-sm font-medium">
        <li>
          <a class="nav-link relative text-white/80 hover:text-white transition-all duration-300 px-3 py-2 rounded-lg hover:bg-white/5" href="/">
            <span class="relative z-10">Início</span>
            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-rose-500/20 to-purple-600/20 opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
          </a>
        </li>
        <li>
          <a class="nav-link relative text-white/80 hover:text-white transition-all duration-300 px-3 py-2 rounded-lg hover:bg-white/5" href="#trending">
            <span class="relative z-10">Trending</span>
            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-rose-500/20 to-purple-600/20 opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
          </a>
        </li>
        <li>
          <a class="nav-link relative text-white/80 hover:text-white transition-all duration-300 px-3 py-2 rounded-lg hover:bg-white/5" href="#movies">
            <span class="relative z-10">Filmes</span>
            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-rose-500/20 to-purple-600/20 opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
          </a>
        </li>
        <li>
          <a class="nav-link relative text-white/80 hover:text-white transition-all duration-300 px-3 py-2 rounded-lg hover:bg-white/5" href="/games">
            <span class="relative z-10">Jogos</span>
            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-rose-500/20 to-purple-600/20 opacity-0 hover:opacity-100 transition-opacity duration-300"></div>
          </a>
        </li>
      </ul>

      <!-- enhancedd Search -->
      <div class="relative hidden md:block w-80">
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input 
            id="search-navbar" 
            type="text" 
            placeholder="Buscar filmes, séries, jogos..." 
            class="search-input w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500/50 focus:bg-white/15 transition-all duration-300"
          />
          <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-rose-500/10 to-purple-600/10 opacity-0 hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        </div>
      </div>

      <!-- User Actions -->
      <div class="flex items-center gap-3">
        <!-- Mobile Menu Button -->
        <button class="lg:hidden p-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition-colors duration-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        @auth
          <div class="hidden sm:flex items-center gap-3">
            <span class="text-sm text-white/90 font-medium">Olá, {{ Auth::user()->arroba }}</span>
            
            {{-- Lógica do Avatar --}}
            <a href="{{ route('profile.show', Auth::user()->arroba) }}"
                class="w-12 h-12 rounded-full bg-gradient-to-br from-rose-500 to-purple-600 grid place-items-center text-white text-sm font-bold overflow-hidden">
                @if (Auth::user()->profile_picture)
                <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" 
                    alt="Avatar de {{ Auth::user()->name }}"
                    class="w-full h-full object-cover">
                @else
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @endif
            </a>
          </div>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button class="enhancedd-btn bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-rose-400 text-white font-semibold px-4 py-2 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/25 hover:-translate-y-0.5">
              Sair
            </button>
          </form>
        @else
          <a href="/login" class="enhancedd-btn bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-rose-400 text-white font-semibold px-4 py-2 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-rose-500/25 hover:-translate-y-0.5">
            Entrar
          </a>
          <a href="/register" class="enhancedd-btn bg-white/10 hover:bg-white/20 border border-white/20 hover:border-white/30 text-white font-semibold px-4 py-2 rounded-xl transition-all duration-300 backdrop-blur-sm hover:-translate-y-0.5">
            Criar conta
          </a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<style>
.glass-nav {
  background: rgba(15, 20, 25, 0.85);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}

.enhancedd-btn {
  position: relative;
  overflow: hidden;
}

.enhancedd-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  transition: left 0.5s;
}

.enhancedd-btn:hover::before {
  left: 100%;
}

.search-input::placeholder {
  background: linear-gradient(135deg, #9ca3af, #6b7280);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-2px); }
}

.nav-link:hover {
  animation: float 2s ease-in-out infinite;
}
</style>

<script>
// enhancedd Autocomplete with Better UX
// === Search bar TMDB + RAWG ===
const searchInput = document.getElementById('search-navbar');
let searchTimeout;

if (searchInput) {
  searchInput.addEventListener('input', function() {
    const query = this.value.trim();

    clearTimeout(searchTimeout);
    document.getElementById('search-results')?.remove();
    if (query.length < 2) return;

    this.style.background = 'rgba(255, 255, 255, 0.15)';

    searchTimeout = setTimeout(() => {
      fetch(`/search?query=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
          this.style.background = '';

          const resultsDiv = document.createElement('div');
          resultsDiv.id = 'search-results';
          resultsDiv.className = 'absolute top-full left-0 right-0 mt-2 bg-gray-900/95 backdrop-blur-xl border border-white/20 shadow-2xl rounded-xl overflow-hidden z-[60] max-h-80 overflow-y-auto';

          if (!data.length) {
            resultsDiv.innerHTML = `
              <div class="p-4 text-center text-gray-400">
                Nenhum resultado encontrado
              </div>`;
          } else {
            resultsDiv.innerHTML = data.map((item, index) => `
  <a href="${item.type === 'game' ? '/games/' + item.id : '/filme/' + item.id}" 
     class="search-result-item flex items-center gap-4 p-3 hover:bg-white/10 transition-all duration-200 border-b border-white/5 last:border-b-0 group"
     style="animation-delay: ${index * 50}ms">
    
    <div class="flex-shrink-0">
      ${item.poster_path ? 
        `<img src="${item.poster_path}" 
             class="w-12 h-16 rounded-lg object-cover shadow-lg group-hover:shadow-xl transition-shadow duration-200" 
             alt="${item.title}"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"/> 
         <div class="w-12 h-16 rounded-lg bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center hidden">
           <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2h4a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V5a1 1 0 011-1h4z"/>
           </svg>
         </div>` : 
        `<div class="w-12 h-16 rounded-lg bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center">
           <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2h4a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V5a1 1 0 011-1h4z"/>
           </svg>
         </div>`
      }
    </div>

    <div class="flex-1 min-w-0">
      <div class="font-semibold text-white group-hover:text-rose-400 transition-colors duration-200 truncate">
        ${item.title}
      </div>
      <div class="flex items-center gap-2 text-xs text-gray-400 mt-1">
        ${item.release_date ? item.release_date.substring(0,4) : 'Data não disponível'}
        ${item.genre_ids && item.genre_ids.length ? ` • ${item.genre_ids.slice(0,2).join(', ')}` : ''}
        • <span class="font-bold ${item.type === 'game' ? 'text-green-400' : 'text-blue-400'}">
            ${item.type === 'game' ? 'Jogo' : 'Filme'}
          </span>
      </div>
    </div>

    ${item.vote_average ? 
      `<div class="flex items-center gap-1 text-xs font-bold text-yellow-400">
         <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
           <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
         </svg>
         ${Number(item.vote_average).toFixed(1)}
       </div>` : ''
    }
  </a>`).join('');
          }

          this.parentElement.appendChild(resultsDiv);

          resultsDiv.style.opacity = '0';
          resultsDiv.style.transform = 'translateY(-10px)';
          requestAnimationFrame(() => {
            resultsDiv.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            resultsDiv.style.opacity = '1';
            resultsDiv.style.transform = 'translateY(0)';
          });

          const closeResults = (e) => {
            if (!resultsDiv.contains(e.target) && e.target !== searchInput) {
              resultsDiv.remove();
              document.removeEventListener('click', closeResults);
            }
          };
          setTimeout(() => document.addEventListener('click', closeResults), 0);

        })
        .catch(error => {
          console.error('Search error:', error);
          this.style.background = '';
        });
    }, 300);
  });

  // Efeitos de foco
  searchInput.addEventListener('focus', () => searchInput.parentElement.style.transform = 'scale(1.02)');
  searchInput.addEventListener('blur', () => searchInput.parentElement.style.transform = 'scale(1)');
}

// Smooth scroll para nav-links
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', function(e) {
    const href = this.getAttribute('href');
    if (href.startsWith('#')) {
      e.preventDefault();
      const target = document.querySelector(href);
      target?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
</script>