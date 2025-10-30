// Funções principais do site
class ManhwaHub {
    constructor() {
        this.init();
    }

    init() {
        this.initParticles();
        this.initHoverEffects();
        this.initScrollAnimations();
        this.initSearch();
        this.initNotifications();
        this.initImageHandling();
        this.initMobileMenu();
    }

    initParticles() {
        const particlesContainer = document.createElement('div');
        particlesContainer.className = 'particles';
        document.body.appendChild(particlesContainer);
        
        for (let i = 0; i < 30; i++) {
            this.createParticle(particlesContainer);
        }
    }

    createParticle(container) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        
        const size = Math.random() * 4 + 1;
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;
        const delay = Math.random() * 10;
        const duration = Math.random() * 8 + 8;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${posX}%`;
        particle.style.top = `${posY}%`;
        particle.style.animationDelay = `${delay}s`;
        particle.style.animationDuration = `${duration}s`;
        particle.style.opacity = Math.random() * 0.6 + 0.2;
        
        container.appendChild(particle);
    }

    initHoverEffects() {
        // Efeito de brilho nos cards
        const cards = document.querySelectorAll('.manga-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px) scale(1.02)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Efeito de onda nos botões
        const buttons = document.querySelectorAll('.btn-primary, .btn-control');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                this.classList.add('anime-pulse');
                setTimeout(() => {
                    this.classList.remove('anime-pulse');
                }, 600);
            });
        });
    }

    initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observar elementos com classes de animação
        document.querySelectorAll('.anime-slide-up, .anime-fade-in, .anime-bounce-in').forEach(el => {
            observer.observe(el);
        });
    }

    initSearch() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            let timeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    if (this.value.length >= 2) {
                        this.closest('form').submit();
                    }
                }, 800);
            });
        }
    }

    initNotifications() {
        this.notificationContainer = document.createElement('div');
        this.notificationContainer.className = 'notifications-container';
        this.notificationContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            max-width: 400px;
        `;
        document.body.appendChild(this.notificationContainer);
    }

    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type} anime-slide-down`;
        
        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };
        
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-icon">${icons[type]}</span>
                <span class="notification-message">${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `;
        
        notification.style.cssText = `
            background: ${this.getNotificationColor(type)};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-left: 4px solid ${this.getNotificationBorderColor(type)};
            transform: translateX(100%);
            transition: transform 0.3s ease;
        `;
        
        this.notificationContainer.appendChild(notification);
        
        // Animar entrada
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Botão de fechar
        const closeBtn = notification.querySelector('.notification-close');
        closeBtn.addEventListener('click', () => {
            this.hideNotification(notification);
        });
        
        // Auto-remover
        if (duration > 0) {
            setTimeout(() => {
                this.hideNotification(notification);
            }, duration);
        }
        
        return notification;
    }

    hideNotification(notification) {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }

    getNotificationColor(type) {
        const colors = {
            success: '#4CAF50',
            error: '#e94560',
            warning: '#ff9800',
            info: '#2196F3'
        };
        return colors[type] || colors.info;
    }

    getNotificationBorderColor(type) {
        const colors = {
            success: '#66bb6a',
            error: '#ff6b81',
            warning: '#ffb74d',
            info: '#64b5f6'
        };
        return colors[type] || colors.info;
    }

    initImageHandling() {
        // Lidar com imagens quebradas
        document.addEventListener('error', (e) => {
            if (e.target.tagName === 'IMG') {
                const defaultImages = {
                    'avatar': 'assets/images/default-avatar.png',
                    'cover': 'assets/images/default-cover.jpg',
                    'banner': 'assets/images/default-banner.jpg'
                };
                
                const src = e.target.src.toLowerCase();
                if (src.includes('avatar')) {
                    e.target.src = defaultImages.avatar;
                } else if (src.includes('cover')) {
                    e.target.src = defaultImages.cover;
                } else if (src.includes('banner')) {
                    e.target.src = defaultImages.banner;
                } else {
                    e.target.src = defaultImages.cover;
                }
                
                e.target.style.opacity = '0.7';
            }
        }, true);
    }

    initMobileMenu() {
        const menuToggle = document.createElement('button');
        menuToggle.innerHTML = '☰';
        menuToggle.className = 'mobile-menu-toggle';
        menuToggle.style.cssText = `
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        `;
        
        const header = document.querySelector('.anime-header .container');
        if (header && window.innerWidth <= 768) {
            const nav = header.querySelector('.main-nav');
            header.insertBefore(menuToggle, nav);
            
            menuToggle.addEventListener('click', () => {
                nav.classList.toggle('mobile-open');
                menuToggle.innerHTML = nav.classList.contains('mobile-open') ? '✕' : '☰';
            });
            
            // CSS para menu mobile
            const style = document.createElement('style');
            style.textContent = `
                @media (max-width: 768px) {
                    .mobile-menu-toggle {
                        display: block !important;
                    }
                    .main-nav ul {
                        display: none;
                        position: absolute;
                        top: 100%;
                        left: 0;
                        right: 0;
                        background: rgba(0, 0, 0, 0.95);
                        flex-direction: column;
                        padding: 1rem;
                        border-top: 2px solid #e94560;
                    }
                    .main-nav.mobile-open ul {
                        display: flex;
                    }
                    .main-nav a {
                        display: block;
                        text-align: center;
                        margin: 0.5rem 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    // Função para carregar mais conteúdo
    loadMoreContent(containerId, url, page = 1) {
        const container = document.getElementById(containerId);
        const loading = document.createElement('div');
        loading.className = 'loading-spinner';
        container.appendChild(loading);
        
        fetch(`${url}&page=${page}`)
            .then(response => response.json())
            .then(data => {
                loading.remove();
                if (data.data && data.data.length > 0) {
                    this.renderContent(container, data.data);
                    
                    if (data.totalPages > page) {
                        const loadMoreBtn = document.createElement('button');
                        loadMoreBtn.textContent = 'Carregar Mais';
                        loadMoreBtn.className = 'btn-primary';
                        loadMoreBtn.onclick = () => this.loadMoreContent(containerId, url, page + 1);
                        container.appendChild(loadMoreBtn);
                    }
                }
            })
            .catch(error => {
                console.error('Erro ao carregar conteúdo:', error);
                loading.remove();
                this.showNotification('Erro ao carregar mais conteúdo', 'error');
            });
    }

    renderContent(container, items) {
        items.forEach(item => {
            const element = this.createContentElement(item);
            container.appendChild(element);
        });
    }

    createContentElement(item) {
        const div = document.createElement('div');
        div.className = 'content-item anime-fade-in';
        div.innerHTML = `
            <div class="manga-card">
                <a href="manga.php?id=${item.id}">
                    <div class="manga-cover">
                        <img src="${item.coverUrl || 'assets/images/default-cover.jpg'}" alt="${item.title}">
                    </div>
                    <div class="manga-info">
                        <h3>${item.title}</h3>
                        <p>${item.description || 'No description available'}</p>
                    </div>
                </a>
            </div>
        `;
        return div;
    }

    // Função para favoritar mangá
    toggleFavorite(mangaId) {
        if (!window.userId) {
            this.showNotification('Faça login para favoritar mangás', 'warning');
            return;
        }

        fetch(`api/user.php?action=toggle_favorite&manga=${mangaId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showNotification(data.message, 'success');
                // Atualizar UI se necessário
            } else {
                this.showNotification(data.error, 'error');
            }
        })
        .catch(error => {
            console.error('Erro ao favoritar:', error);
            this.showNotification('Erro ao favoritar mangá', 'error');
        });
    }

    // Função para buscar em tempo real
    initLiveSearch() {
        const searchInput = document.querySelector('#live-search');
        if (!searchInput) return;

        let timeout;
        const resultsContainer = document.createElement('div');
        resultsContainer.className = 'live-search-results';
        resultsContainer.style.cssText = `
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(26, 26, 46, 0.95);
            border-radius: 10px;
            margin-top: 5px;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        `;
        
        searchInput.parentNode.appendChild(resultsContainer);

        searchInput.addEventListener('input', (e) => {
            clearTimeout(timeout);
            const query = e.target.value.trim();
            
            if (query.length < 2) {
                resultsContainer.style.display = 'none';
                return;
            }

            timeout = setTimeout(() => {
                this.performLiveSearch(query, resultsContainer);
            }, 500);
        });

        // Fechar resultados ao clicar fora
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
                resultsContainer.style.display = 'none';
            }
        });
    }

    performLiveSearch(query, container) {
        fetch(`api/manga.php?action=search&q=${encodeURIComponent(query)}&limit=5`)
            .then(response => response.json())
            .then(data => {
                container.innerHTML = '';
                
                if (data.data && data.data.length > 0) {
                    data.data.forEach(manga => {
                        const resultItem = document.createElement('a');
                        resultItem.href = `manga.php?id=${manga.id}`;
                        resultItem.className = 'live-search-item';
                        resultItem.style.cssText = `
                            display: flex;
                            align-items: center;
                            padding: 10px;
                            color: white;
                            text-decoration: none;
                            border-bottom: 1px solid rgba(255,255,255,0.1);
                            transition: background 0.3s ease;
                        `;
                        resultItem.innerHTML = `
                            <img src="${this.getCoverUrl(manga)}" 
                                 alt="${manga.attributes.title.en}" 
                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px; margin-right: 10px;">
                            <span>${manga.attributes.title.en}</span>
                        `;
                        resultItem.addEventListener('mouseenter', () => {
                            resultItem.style.background = 'rgba(233, 69, 96, 0.3)';
                        });
                        resultItem.addEventListener('mouseleave', () => {
                            resultItem.style.background = 'transparent';
                        });
                        container.appendChild(resultItem);
                    });
                    container.style.display = 'block';
                } else {
                    container.innerHTML = '<div style="padding: 20px; text-align: center; color: #999;">Nenhum resultado encontrado</div>';
                    container.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Erro na busca:', error);
                container.innerHTML = '<div style="padding: 20px; text-align: center; color: #e94560;">Erro na busca</div>';
                container.style.display = 'block';
            });
    }

    getCoverUrl(mangaData) {
        // Implementação similar à do PHP
        if (!mangaData.relationships) return 'assets/images/default-cover.jpg';
        
        const coverArt = mangaData.relationships.find(rel => rel.type === 'cover_art');
        if (coverArt) {
            return `https://uploads.mangadex.org/covers/${mangaData.id}/${coverArt.attributes.fileName}.256.jpg`;
        }
        
        return 'assets/images/default-cover.jpg';
    }
}

// Inicializar quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', () => {
    window.manhwaHub = new ManhwaHub();
    
    // Adicionar efeitos especiais em elementos
    document.querySelectorAll('.logo h1').forEach(logo => {
        logo.classList.add('glow-text', 'breathing');
    });

    // Inicializar tooltips
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: rgba(0,0,0,0.8);
                color: white;
                padding: 5px 10px;
                border-radius: 5px;
                font-size: 0.8rem;
                z-index: 1000;
                white-space: nowrap;
            `;
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
            
            this.tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this.tooltip) {
                this.tooltip.remove();
                this.tooltip = null;
            }
        });
    });

    // Efeito de digitação em elementos especiais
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
        }, 50);
    });
});

// Utilitários globais
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}