<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Planify - La solution professionnelle pour gérer tous vos événements. Planifiez, organisez et suivez vos événements en toute simplicité.">
    <link rel="stylesheet" href="{{ asset('css/landingPage.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Planify - Gestion Professionnelle d'Événements</title>
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h1 class="logo">PLANIFY</h1>
                <ul class="linkList">
                    <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                    <li><a href="#a-propos">À propos</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="btn-group">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout">Déconnexion</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-login">Se connecter</a>
                        <a href="{{ route('register') }}" class="btn-subscribe">S'inscrire</a>
                    @endauth
                </div>
                <div class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="accueil" class="hero-section">
        <div class="hero-background">
            <img src="{{ asset('images/image1.jpg') }}" alt="Événement professionnel" class="hero-img">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title">
                <span>L'AVENIR DE LA</span>
                <span>GESTION D'ÉVÉNEMENTS</span>
                <span>EST ICI</span>
            </h1>
            <p class="hero-subtitle">Expérimentez la gestion d'événements la plus intuitive avec Planify.</p>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- About Section -->
    <section id="a-propos" class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2 class="section-title">Révolutionnez votre façon d'organiser des événements</h2>
                    <p class="section-description">
                        Planify transforme la gestion d'événements en une expérience fluide et intuitive. 
                        Que vous organisiez une conférence, un séminaire ou un événement d'entreprise, 
                        notre plateforme vous offre tous les outils nécessaires pour réussir.
                    </p>
                    <div class="about-details">
                        <div class="about-detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <h3>Innovation constante</h3>
                            <p>Nous développons continuellement de nouvelles fonctionnalités pour répondre à vos besoins évolutifs.</p>
                        </div>
                        <div class="about-detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Sécurité garantie</h3>
                            <p>Vos données sont protégées par des systèmes de sécurité de niveau entreprise.</p>
                        </div>
                        <div class="about-detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3>Support 24/7</h3>
                            <p>Notre équipe est disponible à tout moment pour vous accompagner dans votre réussite.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fonctionnalites" class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-number">01</div>
                    <h3 class="feature-title">Planification intuitive</h3>
                    <p class="feature-description">Créez et gérez vos événements avec une interface simple et intuitive. Planifiez chaque détail en quelques clics.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">02</div>
                    <h3 class="feature-title">Gestion des participants</h3>
                    <p class="feature-description">Suivez les inscriptions, envoyez des invitations personnalisées et gérez facilement votre liste d'invités.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">03</div>
                    <h3 class="feature-title">Billetterie intégrée</h3>
                    <p class="feature-description">Système de billetterie complet avec paiement sécurisé et génération automatique de billets.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-number">04</div>
                    <h3 class="feature-title">Analytics & Rapports</h3>
                    <p class="feature-description">Analysez les performances de vos événements avec des statistiques détaillées et des rapports personnalisés.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Événements créés</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">5K+</div>
                    <div class="stat-label">Utilisateurs actifs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction client</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Pays desservis</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Comment ça marche ?</h2>
                <p class="section-subtitle">Trois étapes simples pour transformer vos événements</p>
            </div>
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3 class="step-title">Créez votre compte</h3>
                    <p class="step-description">Inscrivez-vous en quelques secondes et accédez à votre tableau de bord personnalisé.</p>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <h3 class="step-title">Créez votre événement</h3>
                    <p class="step-description">Ajoutez tous les détails de votre événement : date, lieu, description et tarifs.</p>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <h3 class="step-title">Partagez et gérez</h3>
                    <p class="step-description">Partagez votre événement et gérez les inscriptions en temps réel depuis votre dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Pourquoi choisir Planify ?</h2>
                <p class="section-subtitle">La solution complète pour tous vos événements</p>
            </div>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Rapidité</h3>
                    <p>Créez et publiez vos événements en quelques minutes seulement.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Multi-plateforme</h3>
                    <p>Accédez à votre compte depuis n'importe quel appareil, à tout moment.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Analytics avancés</h3>
                    <p>Suivez les performances de vos événements avec des statistiques détaillées.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Paiements sécurisés</h3>
                    <p>Gérez les paiements en toute sécurité avec notre système intégré.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Gestion des participants</h3>
                    <p>Suivez et gérez facilement tous vos participants en un seul endroit.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifications automatiques</h3>
                    <p>Envoyez des notifications automatiques à vos participants.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Ce que disent nos clients</h2>
                <p class="section-subtitle">Découvrez les témoignages de nos utilisateurs satisfaits</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"Planify a complètement transformé la façon dont j'organise mes événements. L'interface est intuitive et les fonctionnalités sont impressionnantes."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Sarah Martin</h4>
                            <p>Organisatrice d'événements</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"La gestion des participants est devenue un jeu d'enfant. Je recommande Planify à tous les organisateurs d'événements."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Marc Dubois</h4>
                            <p>Directeur Marketing</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"Les analytics sont incroyables ! Je peux maintenant prendre des décisions basées sur des données réelles."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Emma Laurent</h4>
                            <p>Entrepreneuse</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Tarifs simples et transparents</h2>
                <p class="section-subtitle">Choisissez le plan qui correspond à vos besoins</p>
            </div>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3 class="pricing-name">Starter</h3>
                        <div class="pricing-price">
                            <span class="price-amount">Gratuit</span>
                        </div>
                        <p class="pricing-description">Parfait pour commencer</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Jusqu'à 3 événements par mois</li>
                        <li><i class="fas fa-check"></i> Jusqu'à 50 participants par événement</li>
                        <li><i class="fas fa-check"></i> Support par email</li>
                        <li><i class="fas fa-check"></i> Statistiques de base</li>
                    </ul>
                    <a href="{{ route('register') }}" class="pricing-btn">Commencer</a>
                </div>
                <div class="pricing-card featured">
                    <div class="pricing-badge">Populaire</div>
                    <div class="pricing-header">
                        <h3 class="pricing-name">Pro</h3>
                        <div class="pricing-price">
                            <span class="price-amount">99</span>
                            <span class="price-currency">DH</span>
                            <span class="price-period">/mois</span>
                        </div>
                        <p class="pricing-description">Pour les professionnels</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Événements illimités</li>
                        <li><i class="fas fa-check"></i> Participants illimités</li>
                        <li><i class="fas fa-check"></i> Support prioritaire</li>
                        <li><i class="fas fa-check"></i> Analytics avancés</li>
                        <li><i class="fas fa-check"></i> Personnalisation de la marque</li>
                    </ul>
                    <a href="{{ route('register') }}" class="pricing-btn">Commencer</a>
                </div>
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3 class="pricing-name">Enterprise</h3>
                        <div class="pricing-price">
                            <span class="price-amount">Sur mesure</span>
                        </div>
                        <p class="pricing-description">Pour les grandes organisations</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Tout du plan Pro</li>
                        <li><i class="fas fa-check"></i> API personnalisée</li>
                        <li><i class="fas fa-check"></i> Support dédié 24/7</li>
                        <li><i class="fas fa-check"></i> Formation de l'équipe</li>
                        <li><i class="fas fa-check"></i> SLA garanti</li>
                    </ul>
                    <a href="#contact" class="pricing-btn">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Questions fréquentes</h2>
                <p class="section-subtitle">Trouvez les réponses à vos questions</p>
            </div>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Comment puis-je créer mon premier événement ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Créer un événement est très simple ! Après vous être inscrit, cliquez sur "Créer un événement" dans votre tableau de bord, remplissez les informations nécessaires (titre, date, lieu, description, prix) et publiez votre événement. C'est tout !</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Les paiements sont-ils sécurisés ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolument ! Nous utilisons des systèmes de paiement sécurisés et conformes aux normes internationales. Toutes les transactions sont cryptées et protégées.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Puis-je annuler ou modifier un événement ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Oui, vous pouvez modifier ou annuler vos événements à tout moment depuis votre tableau de bord. Les participants seront automatiquement notifiés de tout changement.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Y a-t-il des frais de transaction ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Les frais de transaction dépendent de votre plan. Le plan Starter inclut des frais de 5%, le plan Pro de 3%, et le plan Enterprise peut être personnalisé selon vos besoins.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Puis-je personnaliser l'apparence de mes événements ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Oui ! Les plans Pro et Enterprise vous permettent de personnaliser l'apparence de vos événements avec votre logo, vos couleurs et votre style de marque.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Prêt à transformer vos événements ?</h2>
                <p class="cta-subtitle">Rejoignez des milliers d'organisateurs qui font confiance à Planify</p>
                <a href="{{ route('register') }}" class="btn-cta">Commencer maintenant</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3 class="footer-logo">PLANIFY</h3>
                    <p>La solution professionnelle pour gérer tous vos événements.</p>
                </div>
                <div class="footer-links">
                    <div class="footer-column">
                        <h4>Produit</h4>
                        <ul>
                            <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                            <li><a href="#">Tarifs</a></li>
                            <li><a href="#">Sécurité</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Entreprise</h4>
                        <ul>
                            <li><a href="#a-propos">À propos</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Carrières</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="#contact">Contact</a></li>
                            <li><a href="#">Documentation</a></li>
                            <li><a href="#">Aide</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Planify. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        // Curseur personnalisé - Desktop seulement
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            
            if (cursor && cursorDot) {
                let mouseX = 0;
                let mouseY = 0;
                let cursorX = 0;
                let cursorY = 0;
                let dotX = 0;
                let dotY = 0;
                
                document.addEventListener('mousemove', (e) => {
                    mouseX = e.clientX;
                    mouseY = e.clientY;
                });
                
                function animateCursor() {
                    // Animation fluide pour le cercle extérieur
                    cursorX += (mouseX - cursorX) * 0.1;
                    cursorY += (mouseY - cursorY) * 0.1;
                    cursor.style.left = cursorX + 'px';
                    cursor.style.top = cursorY + 'px';
                    
                    // Animation plus rapide pour le point central
                    dotX += (mouseX - dotX) * 0.3;
                    dotY += (mouseY - dotY) * 0.3;
                    cursorDot.style.left = dotX + 'px';
                    cursorDot.style.top = dotY + 'px';
                    
                    requestAnimationFrame(animateCursor);
                }
                
                animateCursor();
                
                // Effets hover
                const hoverElements = document.querySelectorAll('a, button, .feature-item, .stat-item, .btn-cta, .btn-subscribe, .logo, .step-item, .benefit-item, .testimonial-item, .pricing-card');
                
                hoverElements.forEach(el => {
                    el.addEventListener('mouseenter', () => {
                        cursor.classList.add('hover');
                        cursorDot.classList.add('hover');
                    });
                    
                    el.addEventListener('mouseleave', () => {
                        cursor.classList.remove('hover');
                        cursorDot.classList.remove('hover');
                    });
                });
                
                // Effet click
                document.addEventListener('mousedown', () => {
                    cursor.classList.add('click');
                    cursorDot.classList.add('click');
                });
                
                document.addEventListener('mouseup', () => {
                    cursor.classList.remove('click');
                    cursorDot.classList.remove('click');
                });
            }
        }
        
        // Navbar scroll effect
        const navbar = document.querySelector('.navbar');
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
                const linkList = document.querySelector('.linkList');
                linkList.classList.remove('active');
            });
        });

        // Mobile menu toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const linkList = document.querySelector('.linkList');
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', () => {
                linkList.classList.toggle('active');
            });
        }

        // Scroll indicator
        const scrollIndicator = document.querySelector('.scroll-indicator');
        if (scrollIndicator) {
            scrollIndicator.addEventListener('click', () => {
                window.scrollTo({
                    top: window.innerHeight,
                    behavior: 'smooth'
                });
            });
        }

        // Initialiser les éléments avec état initial
        document.querySelectorAll('.feature-item, .stat-item, .step-item, .benefit-item, .testimonial-item, .pricing-card, .about-detail-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(40px) scale(0.9)';
            item.style.transition = 'opacity 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
        });

        // Animations au scroll avec Intersection Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0) scale(1)';
                        entry.target.classList.add('animated');
                    }, index * 100);
                }
            });
        }, observerOptions);

        // Observer les éléments avec animations
        document.querySelectorAll('.feature-item, .stat-item, .step-item, .benefit-item, .testimonial-item, .pricing-card, .about-detail-item').forEach(item => {
            if (!item.classList.contains('animated')) {
                observer.observe(item);
            }
        });

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const isActive = faqItem.classList.contains('active');
                
                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Animation des nombres au scroll
        const animateNumbers = (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    const target = entry.target;
                    const text = target.textContent;
                    const number = parseInt(text.replace(/\D/g, ''));
                    const suffix = text.replace(/\d/g, '');
                    
                    if (number) {
                        target.classList.add('counted');
                        let current = 0;
                        const increment = number / 50;
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= number) {
                                current = number;
                                clearInterval(timer);
                            }
                            target.textContent = Math.floor(current) + suffix;
                        }, 30);
                    }
                }
            });
        };

        const numberObserver = new IntersectionObserver(animateNumbers, {
            threshold: 0.5
        });

        document.querySelectorAll('.stat-number').forEach(stat => {
            numberObserver.observe(stat);
        });

        // Parallax léger pour la hero section
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            const heroContent = document.querySelector('.hero-content');
            
            if (heroContent && currentScroll < window.innerHeight) {
                const parallax = currentScroll * 0.5;
                heroContent.style.transform = `translateY(${parallax}px)`;
                heroContent.style.opacity = 1 - (currentScroll / window.innerHeight) * 0.5;
            }
            
            lastScroll = currentScroll;
        });
    </script>
</body>
</html>
