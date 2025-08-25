<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrabajAR Joven - Tu Primera Oportunidad Laboral</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .hero {
            background: linear-gradient(rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9)), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 600"><rect fill="%23667eea" width="1000" height="600"/><circle fill="%23764ba2" cx="200" cy="150" r="80" opacity="0.3"/><circle fill="%23667eea" cx="800" cy="400" r="100" opacity="0.2"/></svg>');
            color: white;
            padding: 8rem 2rem 4rem;
            text-align: center;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #28a745;
            color: white;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .stats {
            background: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .stat-item {
            padding: 2rem;
            border-radius: 15px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            transform: translateY(0);
            transition: transform 0.3s;
        }

        .stat-item:hover {
            transform: translateY(-10px);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .how-it-works {
            padding: 4rem 2rem;
            background: #f8f9fa;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #333;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .step {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .step:hover {
            transform: translateY(-5px);
        }

        .step-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .featured-jobs {
            padding: 4rem 2rem;
            background: white;
        }

        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 2rem auto 0;
        }

        .job-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            border-left: 5px solid #667eea;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .job-card:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .job-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .job-location {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .job-description {
            margin-bottom: 1rem;
            color: #555;
        }

        .job-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .tag {
            background: #667eea;
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .footer {
            background: #333;
            color: white;
            padding: 3rem 2rem 1rem;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
        }

        .footer-section a:hover {
            color: white;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav">
            <div class="logo">TrabajAR Joven</div>
            <ul class="nav-links">
                <li><a href="#inicio">Inicio</a></li>
                <li><a href="trabajos.php">Trabajos</a></li>
                <li><a href="#como-funciona">¿Cómo funciona?</a></li>
                <li><a href="#registrarse">Registrarse</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="hero-content">
            <h1>Tu Primera Oportunidad Te Está Esperando</h1>
            <p>Conectamos jóvenes con su primer trabajo y empleadores locales que necesitan ayuda. Simple, cercano, confiable.</p>
            <div class="cta-buttons">
                <a href="#buscar-trabajo" class="btn btn-primary">Buscar Trabajo</a>
                <a href="#publicar-trabajo" class="btn btn-secondary">Publicar Trabajo</a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">150+</div>
                <div>Trabajos Publicados</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">89</div>
                <div>Jóvenes Contratados</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">45</div>
                <div>Empleadores Activos</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">95%</div>
                <div>Satisfacción</div>
            </div>
        </div>
    </section>

    <!-- How it Works -->
    <section class="how-it-works" id="como-funciona">
        <h2 class="section-title">¿Cómo Funciona?</h2>
        <div class="steps">
            <div class="step">
                <div class="step-icon">👤</div>
                <h3>Registrate Gratis</h3>
                <p>Crea tu perfil en menos de 2 minutos. Solo necesitas tu nombre, edad y zona donde vivís.</p>
            </div>
            <div class="step">
                <div class="step-icon">🔍</div>
                <h3>Encuentra Trabajos</h3>
                <p>Busca ofertas cerca de tu casa: limpieza, cuidados, deliveries, ayuda en comercios y más.</p>
            </div>
            <div class="step">
                <div class="step-icon">🤝</div>
                <h3>Conecta y Trabaja</h3>
                <p>Contacta directamente con el empleador, acordá condiciones y empezá tu primera experiencia laboral.</p>
            </div>
        </div>
    </section>

    <!-- Featured Jobs -->
    <section class="featured-jobs" id="trabajos">
        <h2 class="section-title">Trabajos Destacados</h2>
        <div class="jobs-grid">
            <div class="job-card">
                <div class="job-title">Ayudante de Almacén</div>
                <div class="job-location">📍 Barrio Centro - San Clemente</div>
                <div class="job-description">
                    Necesitamos joven para ayudar con reposición de productos los fines de semana. 4 horas por día.
                </div>
                <div class="job-tags">
                    <span class="tag">Medio tiempo</span>
                    <span class="tag">Fines de semana</span>
                    <span class="tag">$15.000</span>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-title">Cuidado de Niños</div>
                <div class="job-location">📍 Barrio Norte - San Clemente</div>
                <div class="job-description">
                    Familia busca joven responsable para cuidar dos niños (8 y 10 años) después del colegio.
                </div>
                <div class="job-tags">
                    <span class="tag">Tardes</span>
                    <span class="tag">Lun-Vie</span>
                    <span class="tag">$20.000</span>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-title">Delivery en Bicicleta</div>
                <div class="job-location">📍 Centro Comercial - San Clemente</div>
                <div class="job-description">
                    Restaurante busca repartidor en bicicleta para zona céntrica. Turnos flexibles.
                </div>
                <div class="job-tags">
                    <span class="tag">Flexible</span>
                    <span class="tag">Por entrega</span>
                    <span class="tag">$800/envío</span>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-title">Limpieza Semanal</div>
                <div class="job-location">📍 Barrio Residencial - San Clemente</div>
                <div class="job-description">
                    Señora mayor necesita ayuda con limpieza general de casa una vez por semana.
                </div>
                <div class="job-tags">
                    <span class="tag">Semanal</span>
                    <span class="tag">3 horas</span>
                    <span class="tag">$12.000</span>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-title">Asistente de Peluquería</div>
                <div class="job-location">📍 Avenida Principal - San Clemente</div>
                <div class="job-description">
                    Peluquería busca asistente para fines de semana. Atención al cliente y tareas básicas.
                </div>
                <div class="job-tags">
                    <span class="tag">Fines de semana</span>
                    <span class="tag">Aprendiz</span>
                    <span class="tag">$18.000</span>
                </div>
            </div>
            
            <div class="job-card">
                <div class="job-title">Ayuda con Compras</div>
                <div class="job-location">📍 Barrio Sur - San Clemente</div>
                <div class="job-description">
                    Adulto mayor necesita acompañamiento para hacer compras en supermercado 2 veces por semana.
                </div>
                <div class="job-tags">
                    <span class="tag">Acompañamiento</span>
                    <span class="tag">2 veces/semana</span>
                    <span class="tag">$8.000</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Para Jóvenes</h3>
                <a href="#">Buscar Trabajos</a>
                <a href="#">Crear Perfil</a>
                <a href="#">Tips para Entrevistas</a>
                <a href="#">Derechos Laborales</a>
            </div>
            <div class="footer-section">
                <h3>Para Empleadores</h3>
                <a href="#">Publicar Trabajo</a>
                <a href="#">Encontrar Candidatos</a>
                <a href="#">Cómo Contratar</a>
                <a href="#">Precios</a>
            </div>
            <div class="footer-section">
                <h3>Soporte</h3>
                <a href="#">Centro de Ayuda</a>
                <a href="#">Contacto</a>
                <a href="#">Términos de Uso</a>
                <a href="#">Privacidad</a>
            </div>
            <div class="footer-section">
                <h3>Comunidad</h3>
                <a href="#">Testimonios</a>
                <a href="#">Blog</a>
                <a href="#">Estadísticas</a>
                <a href="#">Partners</a>
            </div>
        </div>
        <div style="border-top: 1px solid #555; padding-top: 1rem; margin-top: 2rem;">
            © 2025 TrabajAR Joven. Conectando generaciones a través del trabajo.
        </div>
    </footer>

    <script>
        // Smooth scrolling para los enlaces del nav
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animación de números en las estadísticas
        function animateNumbers() {
            const statNumbers = document.querySelectorAll('.stat-number');
            
            statNumbers.forEach(stat => {
                const target = parseInt(stat.textContent);
                const increment = target / 50; // 50 pasos para la animación
                let current = 0;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        stat.textContent = target + (stat.textContent.includes('%') ? '%' : stat.textContent.includes('+') ? '+' : '');
                        clearInterval(timer);
                    } else {
                        stat.textContent = Math.floor(current) + (stat.textContent.includes('%') ? '%' : stat.textContent.includes('+') ? '+' : '');
                    }
                }, 40);
            });
        }

        // Intersection Observer para activar animaciones cuando sea visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.target.classList.contains('stats')) {
                    animateNumbers();
                    observer.unobserve(entry.target);
                }
            });
        });

        observer.observe(document.querySelector('.stats'));

        // Simulación de interactividad para los botones CTA
        document.querySelector('.btn-primary').addEventListener('click', function(e) {
            e.preventDefault();
            alert('¡Funcionalidad próximamente! Aquí podrás buscar entre todos los trabajos disponibles.');
        });

        document.querySelector('.btn-secondary').addEventListener('click', function(e) {
            e.preventDefault();
            alert('¡Funcionalidad próximamente! Aquí los empleadores podrán publicar sus ofertas de trabajo.');
        });
    </script>
</body>
</html>