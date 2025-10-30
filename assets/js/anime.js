// Animações específicas inspiradas em anime
class AnimeEffects {
    static init() {
        this.addSparkleEffects();
        this.addHoverGlow();
        this.addPageTransitions();
    }
    
    static addSparkleEffects() {
        // Adicionar efeito de brilho em elementos com a classe 'sparkle'
        document.querySelectorAll('.sparkle').forEach(element => {
            element.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 0 20px rgba(233, 69, 96, 0.7)';
            });
            
            element.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 0 10px rgba(233, 69, 96, 0.3)';
            });
        });
    }
    
    static addHoverGlow() {
        // Efeito de glow nos botões
        document.querySelectorAll('.btn-primary, .btn-control').forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.filter = 'brightness(1.2) drop-shadow(0 0 10px rgba(233, 69, 96, 0.5))';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.filter = 'brightness(1) drop-shadow(0 0 0 rgba(233, 69, 96, 0))';
            });
        });
    }
    
    static addPageTransitions() {
        // Transições suaves entre páginas
        document.querySelectorAll('a').forEach(link => {
            if (link.href && link.href.includes(window.location.hostname) && !link.href.includes('#')) {
                link.addEventListener('click', function(e) {
                    if (!this.getAttribute('target') && !this.href.includes('javascript:')) {
                        e.preventDefault();
                        document.body.style.opacity = '0';
                        document.body.style.transition = 'opacity 0.3s ease';
                        
                        setTimeout(() => {
                            window.location.href = this.href;
                        }, 300);
                    }
                });
            }
        });
        
        // Restaurar opacidade ao carregar a página
        window.addEventListener('load', () => {
            document.body.style.opacity = '1';
        });
    }
    
    static createExplosion(x, y, color = '#e94560') {
        // Criar efeito de explosão (para likes, etc.)
        const explosion = document.createElement('div');
        explosion.style.cssText = `
            position: fixed;
            left: ${x}px;
            top: ${y}px;
            width: 20px;
            height: 20px;
            background: ${color};
            border-radius: 50%;
            pointer-events: none;
            z-index: 10000;
        `;
        
        document.body.appendChild(explosion);
        
        // Animação da explosão
        explosion.animate([
            { transform: 'scale(0) rotate(0deg)', opacity: 1 },
            { transform: 'scale(3) rotate(180deg)', opacity: 0 }
        ], {
            duration: 600,
            easing: 'ease-out'
        });
        
        // Remover após animação
        setTimeout(() => {
            explosion.remove();
        }, 600);
    }
    
    static textWave(element, delay = 100) {
        // Efeito de onda no texto
        const text = element.textContent;
        element.textContent = '';
        
        text.split('').forEach((char, index) => {
            const span = document.createElement('span');
            span.textContent = char;
            span.style.display = 'inline-block';
            span.style.animation = `wave 0.5s ease ${index * delay}ms forwards`;
            element.appendChild(span);
        });
    }
}

// Inicializar efeitos quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', () => {
    AnimeEffects.init();
    
    // Adicionar efeito de onda em títulos especiais
    document.querySelectorAll('.wave-text').forEach(title => {
        AnimeEffects.textWave(title, 50);
    });
    
    // Efeito de digitação
    const typingElements = document.querySelectorAll('.typing-effect');
    typingElements.forEach(element => {
        const text = element.textContent;
        element.textContent = '';
        
        let i = 0;
        const timer = setInterval(() => {
            if (i < text.length) {
                element.textContent += text.charAt(i);
                i++;
            } else {
                clearInterval(timer);
            }
        }, 100);
    });
});

// CSS para animação de onda
const waveStyles = document.createElement('style');
waveStyles.textContent = `
    @keyframes wave {
        0% {
            transform: translateY(0px);
        }
        25% {
            transform: translateY(-10px);
        }
        50% {
            transform: translateY(0px);
        }
        75% {
            transform: translateY(-5px);
        }
        100% {
            transform: translateY(0px);
        }
    }
`;
document.head.appendChild(waveStyles);