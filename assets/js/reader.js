// Controlador do leitor de mangá
class MangaReader {
    constructor() {
        this.currentPage = 1;
        this.totalPages = typeof totalPages !== 'undefined' ? totalPages : 0;
        this.zoomLevel = 'auto';
        this.isFullscreen = false;
        this.isHeaderVisible = true;
        this.readingDirection = 'ltr'; // ltr ou rtl
        this.theme = 'dark';
        this.autoScroll = false;
        this.autoScrollSpeed = 50;
        this.autoScrollInterval = null;
        
        this.pages = document.querySelectorAll('.manga-page');
        this.pagesContainer = document.getElementById('pages-container');
        this.readerContainer = document.querySelector('.reader-container');
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.updatePageIndicator();
        this.preloadImages();
        this.createNavigationOverlay();
        this.createProgressBar();
        this.createSettingsMenu();
        this.hideHeaderAfterDelay();
        
        // Mostrar dica de navegação
        this.showNavigationHint();
    }
    
    setupEventListeners() {
        // Navegação por botões
        document.getElementById('prev-page').addEventListener('click', () => this.previousPage());
        document.getElementById('next-page').addEventListener('click', () => this.nextPage());
        
        // Navegação por teclado
        document.addEventListener('keydown', (e) => this.handleKeyPress(e));
        
        // Controles de zoom
        document.getElementById('zoom-level').addEventListener('change', (e) => {
            this.setZoomLevel(e.target.value);
        });
        
        // Tela cheia
        document.getElementById('toggle-fullscreen').addEventListener('click', () => {
            this.toggleFullscreen();
        });
        
        // Navegação por clique nas páginas
        this.pagesContainer.addEventListener('click', (e) => {
            if (e.target.classList.contains('manga-page')) {
                const rect = e.target.getBoundingClientRect();
                const clickX = e.clientX - rect.left;
                
                if (this.readingDirection === 'ltr') {
                    if (clickX < rect.width / 2) {
                        this.previousPage();
                    } else {
                        this.nextPage();
                    }
                } else {
                    if (clickX < rect.width / 2) {
                        this.nextPage();
                    } else {
                        this.previousPage();
                    }
                }
            }
        });
        
        // Swipe para mobile
        this.setupSwipe();
        
        // Scroll para navegação
        document.addEventListener('wheel', (e) => this.handleWheel(e));
        
        // Detectar mudanças de visibilidade da página
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.pauseAutoScroll();
            }
        });
        
        // Resize handler
        window.addEventListener('resize', () => this.handleResize());
    }
    
    handleKeyPress(e) {
        // Ignorar se o usuário estiver digitando em um input
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT' || e.target.tagName === 'TEXTAREA') {
            return;
        }
        
        switch(e.key) {
            case 'ArrowLeft':
            case 'a':
            case 'A':
                e.preventDefault();
                this.previousPage();
                break;
            case 'ArrowRight':
            case 'd':
            case 'D':
                e.preventDefault();
                this.nextPage();
                break;
            case 'ArrowUp':
            case 'w':
            case 'W':
                e.preventDefault();
                this.scrollUp();
                break;
            case 'ArrowDown':
            case 's':
            case 'S':
                e.preventDefault();
                this.scrollDown();
                break;
            case 'f':
            case 'F':
                e.preventDefault();
                this.toggleFullscreen();
                break;
            case ' ':
            case 'Spacebar':
                e.preventDefault();
                this.toggleAutoScroll();
                break;
            case 'Escape':
                if (this.isFullscreen) {
                    this.exitFullscreen();
                }
                if (this.autoScroll) {
                    this.pauseAutoScroll();
                }
                break;
            case 'h':
            case 'H':
                e.preventDefault();
                this.toggleHeader();
                break;
            case 'r':
            case 'R':
                e.preventDefault();
                this.toggleReadingDirection();
                break;
            case '+':
            case '=':
                e.preventDefault();
                this.increaseZoom();
                break;
            case '-':
            case '_':
                e.preventDefault();
                this.decreaseZoom();
                break;
            case '0':
                e.preventDefault();
                this.resetZoom();
                break;
        }
    }
    
    setupSwipe() {
        let startX = 0;
        let startY = 0;
        let startTime = 0;
        
        document.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            startTime = Date.now();
        });
        
        document.addEventListener('touchend', (e) => {
            if (!startX || !startY) return;
            
            const endX = e.changedTouches[0].clientX;
            const endY = e.changedTouches[0].clientY;
            const endTime = Date.now();
            
            const diffX = startX - endX;
            const diffY = startY - endY;
            const diffTime = endTime - startTime;
            
            const absDiffX = Math.abs(diffX);
            const absDiffY = Math.abs(diffY);
            
            // Verificar se é um swipe rápido e horizontal
            if (diffTime < 300 && absDiffX > 50 && absDiffX > absDiffY) {
                if (this.readingDirection === 'ltr') {
                    if (diffX > 0) {
                        this.nextPage();
                    } else {
                        this.previousPage();
                    }
                } else {
                    if (diffX > 0) {
                        this.previousPage();
                    } else {
                        this.nextPage();
                    }
                }
            }
            
            // Reset
            startX = 0;
            startY = 0;
            startTime = 0;
        });
    }
    
    handleWheel(e) {
        // Navegação por scroll vertical
        if (e.deltaY > 0) {
            this.scrollDown();
        } else if (e.deltaY < 0) {
            this.scrollUp();
        }
    }
    
    handleResize() {
        // Reaplicar zoom quando a tela for redimensionada
        this.setZoomLevel(this.zoomLevel);
    }
    
    previousPage() {
        if (this.currentPage > 1) {
            this.currentPage--;
            this.scrollToPage(this.currentPage);
            this.updatePageIndicator();
            this.updateProgressBar();
            this.recordReadingProgress();
            this.showPageTransition('previous');
        } else {
            this.showNotification('Primeira página', 'info', 1000);
        }
    }
    
    nextPage() {
        if (this.currentPage < this.totalPages) {
            this.currentPage++;
            this.scrollToPage(this.currentPage);
            this.updatePageIndicator();
            this.updateProgressBar();
            this.recordReadingProgress();
            this.showPageTransition('next');
        } else {
            this.showNotification('Última página', 'info', 1000);
        }
    }
    
    scrollToPage(pageNumber) {
        const pageElement = document.querySelector(`[data-page="${pageNumber}"]`);
        if (pageElement) {
            pageElement.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center',
                inline: 'center'
            });
        }
    }
    
    scrollUp() {
        window.scrollBy({ top: -window.innerHeight * 0.8, behavior: 'smooth' });
    }
    
    scrollDown() {
        window.scrollBy({ top: window.innerHeight * 0.8, behavior: 'smooth' });
    }
    
    updatePageIndicator() {
        document.getElementById('current-page').textContent = this.currentPage;
        document.getElementById('total-pages').textContent = this.totalPages;
        
        // Atualizar estado dos botões
        document.getElementById('prev-page').disabled = this.currentPage === 1;
        document.getElementById('next-page').disabled = this.currentPage === this.totalPages;
    }
    
    setZoomLevel(level) {
        this.zoomLevel = level;
        this.pages.forEach(page => {
            page.className = 'manga-page';
            if (level !== 'auto') {
                page.classList.add(`zoom-${level}`);
            }
        });
        
        // Scroll para a página atual após o zoom
        setTimeout(() => {
            this.scrollToPage(this.currentPage);
        }, 100);
    }
    
    increaseZoom() {
        const zoomLevels = ['auto', 'width', 'height', '100', '150'];
        const currentIndex = zoomLevels.indexOf(this.zoomLevel);
        if (currentIndex < zoomLevels.length - 1) {
            this.setZoomLevel(zoomLevels[currentIndex + 1]);
        }
    }
    
    decreaseZoom() {
        const zoomLevels = ['auto', 'width', 'height', '100', '150'];
        const currentIndex = zoomLevels.indexOf(this.zoomLevel);
        if (currentIndex > 0) {
            this.setZoomLevel(zoomLevels[currentIndex - 1]);
        }
    }
    
    resetZoom() {
        this.setZoomLevel('auto');
    }
    
    toggleFullscreen() {
        if (!this.isFullscreen) {
            this.enterFullscreen();
        } else {
            this.exitFullscreen();
        }
    }
    
    enterFullscreen() {
        const elem = document.documentElement;
        
        if (elem.requestFullscreen) {
            elem.requestFullscreen();
        } else if (elem.webkitRequestFullscreen) {
            elem.webkitRequestFullscreen();
        } else if (elem.msRequestFullscreen) {
            elem.msRequestFullscreen();
        }
        
        document.body.classList.add('fullscreen');
        this.isFullscreen = true;
        this.showNotification('Modo tela cheia ativado', 'success', 1000);
    }
    
    exitFullscreen() {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
        
        document.body.classList.remove('fullscreen');
        this.isFullscreen = false;
        this.showNotification('Modo tela cheia desativado', 'info', 1000);
    }
    
    toggleAutoScroll() {
        if (this.autoScroll) {
            this.pauseAutoScroll();
        } else {
            this.startAutoScroll();
        }
    }
    
    startAutoScroll() {
        this.autoScroll = true;
        this.autoScrollInterval = setInterval(() => {
            this.scrollDown();
            
            // Verificar se chegou ao final da página
            if ((window.innerHeight + window.pageYOffset) >= document.body.offsetHeight - 100) {
                this.nextPage();
            }
        }, 1000 - (this.autoScrollSpeed * 10));
        
        this.showNotification('Scroll automático ativado', 'success', 1000);
    }
    
    pauseAutoScroll() {
        this.autoScroll = false;
        if (this.autoScrollInterval) {
            clearInterval(this.autoScrollInterval);
            this.autoScrollInterval = null;
        }
        this.showNotification('Scroll automático pausado', 'info', 1000);
    }
    
    toggleHeader() {
        this.isHeaderVisible = !this.isHeaderVisible;
        const header = document.querySelector('.reader-header');
        
        if (this.isHeaderVisible) {
            header.classList.remove('hidden');
        } else {
            header.classList.add('hidden');
        }
        
        this.hideHeaderAfterDelay();
    }
    
    hideHeaderAfterDelay() {
        if (this.isFullscreen) {
            setTimeout(() => {
                if (this.isHeaderVisible && !document.querySelector('.reader-header:hover')) {
                    this.toggleHeader();
                }
            }, 3000);
        }
    }
    
    toggleReadingDirection() {
        this.readingDirection = this.readingDirection === 'ltr' ? 'rtl' : 'ltr';
        document.body.style.direction = this.readingDirection;
        this.showNotification(`Direção: ${this.readingDirection.toUpperCase()}`, 'info', 1000);
    }
    
    preloadImages() {
        // Pré-carregar imagens adjacentes
        for (let i = Math.max(1, this.currentPage - 2); i <= Math.min(this.totalPages, this.currentPage + 2); i++) {
            const img = document.querySelector(`[data-page="${i}"] img`);
            if (img) {
                img.loading = 'eager';
            }
        }
    }
    
    recordReadingProgress() {
        if (userId) {
            fetch(`api/user.php?action=record_reading&manga=${mangaId}&chapter=${chapterId}&page=${this.currentPage}`, {
                method: 'POST'
            }).catch(error => console.error('Erro ao registrar leitura:', error));
        }
    }
    
    createNavigationOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'reader-nav-overlay';
        overlay.innerHTML = `
            <div class="reader-nav-area left">
                <div class="nav-arrow">←</div>
            </div>
            <div class="reader-nav-area right">
                <div class="nav-arrow">→</div>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        // Adicionar event listeners
        overlay.querySelector('.reader-nav-area.left').addEventListener('click', () => {
            this.previousPage();
        });
        
        overlay.querySelector('.reader-nav-area.right').addEventListener('click', () => {
            this.nextPage();
        });
    }
    
    createProgressBar() {
        const progressBar = document.createElement('div');
        progressBar.className = 'reader-progress';
        progressBar.innerHTML = '<div class="reader-progress-bar"></div>';
        document.body.appendChild(progressBar);
        this.updateProgressBar();
    }
    
    updateProgressBar() {
        const progress = (this.currentPage / this.totalPages) * 100;
        const progressBar = document.querySelector('.reader-progress-bar');
        if (progressBar) {
            progressBar.style.width = `${progress}%`;
        }
    }
    
    createSettingsMenu() {
        const settingsBtn = document.createElement('button');
        settingsBtn.className = 'btn-control';
        settingsBtn.innerHTML = '⚙️ Configurações';
        settingsBtn.addEventListener('click', () => this.toggleSettingsMenu());
        
        document.querySelector('.reader-options').appendChild(settingsBtn);
        
        const settingsMenu = document.createElement('div');
        settingsMenu.className = 'reader-settings';
        settingsMenu.innerHTML = `
            <h3>Configurações</h3>
            <div class="setting-group">
                <label>Direção de leitura:</label>
                <select id="reading-direction">
                    <option value="ltr">Esquerda para Direita</option>
                    <option value="rtl">Direita para Esquerda</option>
                </select>
            </div>
            <div class="setting-group">
                <label>Tema:</label>
                <select id="reader-theme">
                    <option value="dark">Escuro</option>
                    <option value="light">Claro</option>
                    <option value="sepia">Sépia</option>
                </select>
            </div>
            <div class="setting-group">
                <label>Velocidade do Scroll Auto:</label>
                <input type="range" id="scroll-speed" min="10" max="100" value="50">
            </div>
        `;
        
        document.body.appendChild(settingsMenu);
        
        // Event listeners para configurações
        document.getElementById('reading-direction').addEventListener('change', (e) => {
            this.readingDirection = e.target.value;
            document.body.style.direction = this.readingDirection;
        });
        
        document.getElementById('reader-theme').addEventListener('change', (e) => {
            this.setTheme(e.target.value);
        });
        
        document.getElementById('scroll-speed').addEventListener('input', (e) => {
            this.autoScrollSpeed = parseInt(e.target.value);
            if (this.autoScroll) {
                this.pauseAutoScroll();
                this.startAutoScroll();
            }
        });
    }
    
    toggleSettingsMenu() {
        const settingsMenu = document.querySelector('.reader-settings');
        settingsMenu.classList.toggle('show');
    }
    
    setTheme(theme) {
        this.theme = theme;
        document.body.className = `reader-mode ${theme}-theme`;
    }
    
    showPageTransition(direction) {
        const currentPage = document.querySelector(`[data-page="${this.currentPage}"]`);
        if (currentPage) {
            currentPage.style.animation = `slideIn${direction === 'next' ? 'Right' : 'Left'} 0.3s ease`;
        }
    }
    
    showNavigationHint() {
        const hint = document.createElement('div');
        hint.className = 'reader-hint';
        hint.innerHTML = `
            <strong>Dicas de Navegação:</strong><br>
            <kbd>←</kbd><kbd>→</kbd> Navegar • <kbd>Espaço</kbd> Scroll Auto • <kbd>F</kbd> Tela Cheia<br>
            <kbd>+</kbd><kbd>-</kbd> Zoom • <kbd>H</kbd> Ocultar Menu • <kbd>R</kbd> Direção
        `;
        
        document.body.appendChild(hint);
        
        setTimeout(() => {
            hint.classList.add('show');
        }, 1000);
        
        setTimeout(() => {
            hint.classList.remove('show');
            setTimeout(() => {
                if (hint.parentNode) {
                    hint.parentNode.removeChild(hint);
                }
            }, 300);
        }, 5000);
    }
    
    showNotification(message, type = 'info', duration = 3000) {
        if (window.manhwaHub && window.manhwaHub.showNotification) {
            window.manhwaHub.showNotification(message, type, duration);
        } else {
            // Fallback simples
            console.log(`${type}: ${message}`);
        }
    }
}

// Inicializar leitor quando o DOM estiver carregado
document.addEventListener('DOMContentLoaded', () => {
    if (typeof totalPages !== 'undefined' && totalPages > 0) {
        window.mangaReader = new MangaReader();
        
        // Adicionar CSS para animações
        if (!document.querySelector('#reader-animations')) {
            const style = document.createElement('style');
            style.id = 'reader-animations';
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(50px); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideInLeft {
                    from { transform: translateX(-50px); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }
    } else {
        console.error('Leitor: Nenhuma página encontrada para carregar');
    }
});

// Detectar mudança de tela cheia
document.addEventListener('fullscreenchange', () => {
    if (window.mangaReader) {
        window.mangaReader.isFullscreen = !!document.fullscreenElement;
        window.mangaReader.hideHeaderAfterDelay();
    }
});

// Prevenir ações padrão em alguns casos
document.addEventListener('keydown', (e) => {
    if (e.key === ' ' && e.target === document.body) {
        e.preventDefault();
    }
});