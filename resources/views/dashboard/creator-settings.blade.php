<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Planify</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Curseur personnalisé -->
    <div class="custom-cursor"></div>
    <div class="custom-cursor-dot"></div>
    <div class="dashboard-layout">
        @include('dashboard.partials.sidebar')
        
        <main class="main-content">
            <header class="top-bar">
                <div class="top-bar-content">
                    <h2 class="page-title">Paramètres</h2>
                </div>
            </header>
            
            <div class="dashboard-content-wrapper">
                <div class="empty-state-full">
                    <div class="empty-icon-wrapper">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Paramètres</h3>
                    <p>Cette section sera bientôt disponible</p>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Curseur personnalisé
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            const cursor = document.querySelector('.custom-cursor');
            const cursorDot = document.querySelector('.custom-cursor-dot');
            let mouseX = 0, mouseY = 0, cursorX = 0, cursorY = 0, dotX = 0, dotY = 0;
            document.addEventListener('mousemove', (e) => { mouseX = e.clientX; mouseY = e.clientY; });
            function animateCursor() {
                cursorX += (mouseX - cursorX) * 0.1; cursorY += (mouseY - cursorY) * 0.1;
                cursor.style.left = cursorX + 'px'; cursor.style.top = cursorY + 'px';
                dotX += (mouseX - dotX) * 0.2; dotY += (mouseY - dotY) * 0.2;
                cursorDot.style.left = dotX + 'px'; cursorDot.style.top = dotY + 'px';
                requestAnimationFrame(animateCursor);
            }
            animateCursor();
            document.querySelectorAll('a, button, .nav-item, .btn-icon, input[type="submit"], .modal-close, .btn-primary, .btn-secondary').forEach(el => {
                el.addEventListener('mouseenter', () => { cursor.classList.add('hover'); cursorDot.classList.add('hover'); });
                el.addEventListener('mouseleave', () => { cursor.classList.remove('hover'); cursorDot.classList.remove('hover'); });
            });
            document.addEventListener('mousedown', () => { cursor.classList.add('click'); cursorDot.classList.add('click'); });
            document.addEventListener('mouseup', () => { cursor.classList.remove('click'); cursorDot.classList.remove('click'); });
        }
        // Mobile menu toggle
        const sidebar = document.querySelector('.sidebar');
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); });
        }
    </script>
</body>
</html>
