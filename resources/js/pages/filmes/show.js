import "../../../css/pages/filmes/show.css"; // CSS da página

document.addEventListener('DOMContentLoaded', () => {
    // ---------------- ENTRADA SUAVE ----------------
    // Anima os elementos principais na hora que a página carrega (usando GSAP)
    gsap.from('.poster-frame', { y: 30, opacity: 0, duration: .8, ease: 'power2.out' });
    gsap.from('.luv-card', { y: 30, opacity: 0, duration: .8, delay: .08, ease: 'power2.out' });
    
    // Para cada tag (chip), aplica animação de entrada em sequência
    gsap.utils.toArray('.tag-first').forEach((el, i) => {
        gsap.from(el, { y: 16, opacity: 0, duration: .5, delay: .15 + i * 0.04, ease: 'power2.out' });
    });

    // ---------------- HOVER SPOTLIGHT BOTÕES ----------------
    // Faz o gradiente interno dos botões seguir o mouse
    document.querySelectorAll('.luv-btn').forEach(btn => {
        btn.addEventListener('mousemove', e => {
            const r = btn.getBoundingClientRect(); // pega posição/tamanho do botão
            // Define variáveis CSS --x e --y com a posição do mouse dentro do botão
            btn.style.setProperty('--x', (e.clientX - r.left) + 'px');
            btn.style.setProperty('--y', (e.clientY - r.top) + 'px');
        });
    });

    // ---------------- AJUSTE DE ALTURA DO POSTER ----------------
    // Garante que a altura da imagem de poster acompanhe a altura do card lateral
    const poster = document.querySelector('.poster-image');
    const detailsContainer = document.querySelector('.luv-card');
    if (poster && detailsContainer && window.innerWidth >= 1024) {
        function adjustPosterHeight() {
            const detailsHeight = detailsContainer.offsetHeight + 140; // altura + margem extra
            const minHeight = 460; // altura mínima
            // Se o card lateral for maior que o minHeight, ajusta o poster
            poster.style.height = detailsHeight > minHeight ? `${detailsHeight}px` : `${minHeight}px`;
        }
        setTimeout(adjustPosterHeight, 350); // espera a renderização
        window.addEventListener('resize', adjustPosterHeight); // recalcula ao redimensionar tela
    }

    // ---------------- SCROLL SUAVE PARA REVIEWS ----------------
    // Função global que rola até a seção de reviews
    window.scrollToReviews = function() {
        const reviewsSection = document.getElementById('reviews-section');
        if (reviewsSection) {
            reviewsSection.scrollIntoView({ behavior: 'smooth' }); // rolagem suave
            setTimeout(() => { 
                document.getElementById('review')?.focus(); // foca no input de review
            }, 500);
        }
    }

    // ---------------- CONFETE QUANDO FAVORITAR ----------------
    const likeForm = document.getElementById('likeForm');
    const likeBtn  = document.getElementById('likeBtn');
    if (likeForm && likeBtn) {
        likeForm.addEventListener('submit', () => {
            setTimeout(() => {
                confetti({
                    particleCount: 80,       // quantidade de partículas
                    spread: 60,             // abertura
                    scalar: .9,             // tamanho
                    origin: { 
                        y: 0.2, 
                        x: likeBtn.getBoundingClientRect().left / window.innerWidth 
                    }
                });
            }, 0);
        });
    }

    // ---------------- REVEAL NOS REVIEWS ----------------
    // Usa IntersectionObserver para revelar reviews ao rolar a página
    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting){ // quando entra na viewport
                gsap.to(entry.target, { y:0, opacity:1, duration:.5, ease:'power2.out' });
                io.unobserve(entry.target); // anima só uma vez
            }
        });
    }, { threshold:.15 }); // dispara quando 15% do elemento está visível
    
    document.querySelectorAll('.review-item').forEach(el => {
        gsap.set(el, { y:20, opacity:0 }); // estado inicial oculto
        io.observe(el); // observa cada review
    });
});

// ---------------- CONFETE WATCHLIST ----------------
// Quando adiciona/remove da lista de desejos, solta confete
const watchlistForm = document.getElementById('watchlistForm');
const watchlistBtn  = document.getElementById('watchlistBtn');
if (watchlistForm && watchlistBtn) {
    watchlistForm.addEventListener('submit', () => {
        setTimeout(() => {
            confetti({
                particleCount: 80,
                spread: 70,
                scalar: 0.9,
                colors: ['#f43f5e', '#f97316', '#facc15'], // rosa, laranja, amarelo
                origin: { y: 0.2, x: watchlistBtn.getBoundingClientRect().left / window.innerWidth }
            });
        }, 0);
    });
}
