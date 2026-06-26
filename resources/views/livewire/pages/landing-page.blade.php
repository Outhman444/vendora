<div class="min-h-screen bg-gray-100">
  <!-- Header -->
  <header class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center">
          <img src="{{ asset('assets/logo/image.png') }}" class="h-10 w-auto" alt="Vendora Logo">
          <span class="ml-3 text-2xl font-bold text-gray-900">Vendora</span>
        </div>
        <div class="hidden md:flex space-x-8 items-center">
          <a href="#features" class="text-gray-600 hover:text-gray-900 transition-colors">Fonctionnalités</a>
          <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 transition-colors">Comment ça marche</a>
          <a href="/member/login" class="bg-vendora-primary text-white px-6 py-2 rounded-full font-medium hover:bg-opacity-90 transition-all">Connexion</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
      <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
        <div class="mb-12 lg:mb-0">
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight">
            Simplifiez votre gestion avec
            <span class="text-vendora-primary">Vendora</span>
          </h1>
          <p class="mt-6 text-xl text-gray-600 leading-relaxed">
            La solution de Point de Vente gratuite conçue pour tous types de commerces. 
            Optimisez votre inventaire, accélérez vos ventes et développez votre activité avec une interface intuitive et des fonctionnalités puissantes.
          </p>
          <div class="mt-8 flex flex-col sm:flex-row gap-4">
            <a href="/auth/register" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-full text-white bg-vendora-primary hover:bg-opacity-90 transition-all shadow-lg hover:shadow-xl">
              Commencer gratuitement
            </a>
            <a href="/member/login" class="inline-flex items-center justify-center px-8 py-4 border border-gray-300 text-lg font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 transition-all">
              Connexion
            </a>
          </div>
        </div>
        <div class="relative" id="carousel-container">
          <div class="absolute inset-0 bg-gradient-to-r from-vendora-primary to-blue-500 rounded-2xl transform rotate-3 opacity-10"></div>
          <div class="relative bg-white rounded-2xl shadow-2xl p-8 border border-gray-100">
            <div class="flex items-center justify-center mb-6 relative h-96 overflow-hidden perspective-1000" id="carousel-slides">
              <div class="carousel-book relative w-full h-full cursor-pointer" id="carousel-book">
                <div class="book-page absolute inset-0 transition-all duration-700 ease-in-out transform-style-3d" data-index="0">
                  <img src="/assets/images/cashier-transaction-1.png" class="w-full h-auto max-h-96 object-contain rounded-lg backface-hidden" alt="Vendora screenshot 1" />
                </div>
                <div class="book-page absolute inset-0 transition-all duration-700 ease-in-out transform-style-3d rotate-y-180 opacity-0" data-index="1">
                  <img src="/assets/images/dashboard.png" class="w-full h-auto max-h-96 object-contain rounded-lg backface-hidden" alt="Vendora screenshot 2" />
                </div>
                <div class="book-page absolute inset-0 transition-all duration-700 ease-in-out transform-style-3d rotate-y-180 opacity-0" data-index="2">
                  <img src="/assets/images/stock-management.png" class="w-full h-auto max-h-96 object-contain rounded-lg backface-hidden" alt="Vendora screenshot 3" />
                </div>
                <div class="book-page absolute inset-0 transition-all duration-700 ease-in-out transform-style-3d rotate-y-180 opacity-0" data-index="3">
                  <img src="/assets/images/calculator-payment.png" class="w-full h-auto max-h-96 object-contain rounded-lg backface-hidden" alt="Vendora screenshot 4" />
                </div>
              </div>
            </div>

            <!-- Navigation Dots -->
            <div class="flex justify-center space-x-2 mt-4" id="carousel-dots">
              <button data-index="0" class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-vendora-primary w-8"></button>
              <button data-index="1" class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400"></button>
              <button data-index="2" class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400"></button>
              <button data-index="3" class="carousel-dot w-3 h-3 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400"></button>
            </div>
          </div>
        </div>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const pages = document.querySelectorAll('.book-page');
            const dots = document.querySelectorAll('.carousel-dot');
            const book = document.getElementById('carousel-book');
            const container = document.getElementById('carousel-container');
            
            if (pages.length === 0) {
              return;
            }
            
            let currentPage = 0;
            let autoPlayInterval;
            let isFlipping = false;
            
            function updateBook() {
              pages.forEach((page, index) => {
                page.classList.remove('rotate-y-0', 'rotate-y-180', 'rotate-y-90', 'rotate-y--90', 'opacity-100', 'opacity-0');
                
                if (index === currentPage) {
                  page.classList.add('rotate-y-0', 'opacity-100');
                } else if (index > currentPage) {
                  page.classList.add('rotate-y-90', 'opacity-0');
                } else {
                  page.classList.add('rotate-y--90', 'opacity-0');
                }
              });
              
              dots.forEach((dot, index) => {
                dot.classList.remove('bg-vendora-primary', 'w-8', 'bg-gray-300');
                if (index === currentPage) {
                  dot.classList.add('bg-vendora-primary', 'w-8');
                } else {
                  dot.classList.add('bg-gray-300');
                }
              });
            }
            
            function flipToNext() {
              if (isFlipping) return;
              isFlipping = true;
              
              const currentPageEl = pages[currentPage];
              const nextPageIndex = (currentPage + 1) % pages.length;
              const nextPageEl = pages[nextPageIndex];
              
              // Animate current page flipping out
              currentPageEl.classList.remove('rotate-y-0');
              currentPageEl.classList.add('rotate-y-180');
              
              setTimeout(() => {
                currentPage = nextPageIndex;
                updateBook();
                isFlipping = false;
              }, 700);
            }
            
            function flipToPrev() {
              if (isFlipping) return;
              isFlipping = true;
              
              const currentPageEl = pages[currentPage];
              const prevPageIndex = (currentPage - 1 + pages.length) % pages.length;
              const prevPageEl = pages[prevPageIndex];
              
              // Animate current page flipping back
              currentPageEl.classList.remove('rotate-y-0');
              currentPageEl.classList.add('rotate-y--180');
              
              setTimeout(() => {
                currentPage = prevPageIndex;
                updateBook();
                isFlipping = false;
              }, 700);
            }
            
            function goToPage(index) {
              if (isFlipping || index === currentPage) return;
              isFlipping = true;
              
              const direction = index > currentPage ? 1 : -1;
              const currentPageEl = pages[currentPage];
              
              if (direction === 1) {
                currentPageEl.classList.remove('rotate-y-0');
                currentPageEl.classList.add('rotate-y-180');
              } else {
                currentPageEl.classList.remove('rotate-y-0');
                currentPageEl.classList.add('rotate-y--180');
              }
              
              setTimeout(() => {
                currentPage = index;
                updateBook();
                isFlipping = false;
              }, 700);
            }
            
            function startAutoPlay() {
              autoPlayInterval = setInterval(() => {
                flipToNext();
              }, 5000);
            }
            
            function stopAutoPlay() {
              clearInterval(autoPlayInterval);
            }
            
            // Click on book to flip
            book.addEventListener('click', () => {
              stopAutoPlay();
              flipToNext();
              startAutoPlay();
            });
            
            // Dots navigation
            dots.forEach((dot, index) => {
              dot.addEventListener('click', (e) => {
                e.stopPropagation();
                stopAutoPlay();
                goToPage(index);
                startAutoPlay();
              });
            });
            
            // Touch support
            let touchStartX = 0;
            container.addEventListener('touchstart', (e) => {
              stopAutoPlay();
              touchStartX = e.touches[0].clientX;
            });
            
            container.addEventListener('touchend', (e) => {
              const touchEndX = e.changedTouches[0].clientX;
              const diff = touchStartX - touchEndX;
              
              if (Math.abs(diff) > 50) {
                if (diff > 0) {
                  flipToNext();
                } else {
                  flipToPrev();
                }
              }
              startAutoPlay();
            });
            
            container.addEventListener('mouseenter', stopAutoPlay);
            container.addEventListener('mouseleave', startAutoPlay);
            
            // Initialize
            updateBook();
            startAutoPlay();
          });
        </script>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
          Tout ce dont vous avez besoin pour gérer votre entreprise
        </h2>
        <p class="mt-4 text-xl text-gray-600">
          Des fonctionnalités puissantes conçues pour vous aider à gérer et développer votre activité
        </p>
      </div>
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
          <div class="w-12 h-12 bg-vendora-primary rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Gestion des stocks</h3>
          <p class="text-gray-600">Suivez les niveaux de stock, gérez les produits et optimisez votre inventaire sans effort.</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
          <div class="w-12 h-12 bg-vendora-primary rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Analyse des ventes</h3>
          <p class="text-gray-600">Obtenez des informations en temps réel sur vos performances de vente et vos indicateurs d'entreprise.</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
          <div class="w-12 h-12 bg-vendora-primary rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Multi-plateforme</h3>
          <p class="text-gray-600">Accédez à votre entreprise de n'importe où - web, mobile ou ordinateur.</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow">
          <div class="w-12 h-12 bg-vendora-primary rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Personnalisable</h3>
          <p class="text-gray-600">Configurez le système pour correspondre aux besoins uniques de votre entreprise.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section id="how-it-works" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
          Commencez en quelques minutes
        </h2>
        <p class="mt-4 text-xl text-gray-600">
          Processus simple en trois étapes pour transformer votre entreprise
        </p>
      </div>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="text-center">
          <div class="w-16 h-16 bg-vendora-primary rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-2xl font-bold text-white">1</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Inscrivez-vous</h3>
          <p class="text-gray-600">Créez votre compte gratuit en quelques secondes. Aucune carte de crédit requise.</p>
        </div>
        <div class="text-center">
          <div class="w-16 h-16 bg-vendora-primary rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-2xl font-bold text-white">2</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Configurez votre boutique</h3>
          <p class="text-gray-600">Configurez les détails de votre magasin, ajoutez des produits et personnalisez les paramètres.</p>
        </div>
        <div class="text-center">
          <div class="w-16 h-16 bg-vendora-primary rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-2xl font-bold text-white">3</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Commencez à vendre</h3>
          <p class="text-gray-600">Commencez à traiter les transactions et gérez votre entreprise efficacement.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-20 bg-gradient-to-r from-vendora-primary to-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
        Prêt à transformer votre entreprise ?
      </h2>
      <p class="text-xl text-white opacity-90 mb-8">
        Rejoignez des milliers d'entreprises qui utilisent déjà Vendora pour rationaliser leurs opérations.
      </p>
      <a href="/auth/register" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-full text-white bg-orange-500 hover:bg-orange-600 transition-all shadow-lg hover:shadow-xl">
        Commencer gratuitement aujourd'hui
      </a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row justify-between items-center">
        <div class="flex items-center mb-4 md:mb-0">
          <span class="text-xl font-bold">Vendora</span>
          <img src="{{ asset('assets/logo/image.png') }}" class="h-8 w-auto ml-3" alt="Vendora Logo">
        </div>
        <div class="flex space-x-6">
          <a href="https://github.com/Outhman444" target="_blank" class="text-gray-400 hover:text-white transition-colors">
            GitHub
          </a>
          <a href="#" class="text-gray-400 hover:text-white transition-colors">
            Privacy
          </a>
          <a href="#" class="text-gray-400 hover:text-white transition-colors">
            Terms
          </a>
        </div>
      </div>
      <div class="mt-8 pt-8 border-t border-gray-800 text-center text-gray-400">
        <p>&copy; {{ date('Y') }} Vendora. Free forever.</p>
      </div>
    </div>
  </footer>
</div>
