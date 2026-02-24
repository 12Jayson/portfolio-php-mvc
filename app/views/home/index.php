<section id="home" class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="badge">Full-Stack PHP Developer | Backend Specialist</span>
            <h1>Sistemas de Alto Impacto para Negocios Reales</h1>
            <p class="summary">
                Soy **Jayson A. Rojas Serrano**. Diseñé y desplegué un ecosistema ERP para **10 sucursales** de Shahs of Kabob. Me especializo en arquitecturas robustas: desde pagos con **Stripe** hasta sistemas de gestión de propiedades y reclutamiento masivo.
            </p>
            <div class="hero-cta">
                <a href="#contact" class="btn btn-primary">Cotizar un proyecto</a>
                <a href="https://github.com/12Jayson" class="btn btn-outline" target="_blank" rel="noopener">
                    <i class="fab fa-github"></i> Explorar GitHub
                </a>
            </div>
        </div>
    </div>
</section>

<section id="projects" class="projects">
    <div class="container">
        <h2 class="section-title">Soluciones Desarrolladas</h2>
        <div class="projects-grid">
            <div class="project-card featured">
                <div class="project-content">
                    <div class="project-header">
                        <span class="project-tag">Enterprise Solution</span>
                        <span class="tech-main">MVC Architecture</span>
                    </div>
                    <h3>Recruitment Management System</h3>
                    <p>Aplicación de alto volumen para reclutamiento masivo. Implementé **Transacciones SQL** para asegurar la integridad de datos y manejo seguro de CVs. Gestión multi-sede aislada para Super Admins y Managers.</p>
                    <div class="tech-stack">
                        <span>PHP (OOP)</span> <span>MySQL</span> <span>SASS</span> <span>SQL Transactions</span>
                    </div>
                    <a href="https://github.com/12Jayson" class="project-link" target="_blank">Ver repositorio →</a>
                </div>
            </div>

            <div class="project-card">
                <div class="project-content">
                    <span class="project-tag">Fintech & SaaS</span>
                    <h3>Meal Delivery Subscription</h3>
                    <p>Plataforma SaaS con integración completa de **Stripe API** para pagos recurrentes y facturación automática, optimizando el flujo de caja operativo.</p>
                    <div class="tech-stack">
                        <span>Stripe API</span> <span>PHP</span> <span>SQL Schema</span>
                    </div>
                    <a href="https://github.com/12Jayson" class="project-link" target="_blank">Ver implementación →</a>
                </div>
            </div>

            <div class="project-card">
                <div class="project-content">
                    <span class="project-tag">PropTech</span>
                    <h3>FixItProp Management</h3>
                    <p>Sistema centralizado de mantenimiento inmobiliario. Tracking de tickets por unidad y edificio, proporcionando un historial técnico auditable por propiedad.</p>
                    <div class="tech-stack">
                        <span>PHP 8.x</span> <span>MVC</span> <span>Responsive UI</span>
                    </div>
                    <a href="https://github.com/12Jayson" class="project-link" target="_blank">Explorar FixItProp →</a>
                </div>
            </div>

            <div class="project-card">
                <div class="project-content">
                    <span class="project-tag">CRM & Multi-Branch</span>
                    <h3>EatKabob CRM & Loyalty</h3>
                    <p>Fidelización para 11 sucursales. Motor de cupones con sistema **RBAC** estricto: los usuarios ven su dashboard y órdenes, mientras el Admin supervisa todo.</p>
                    <div class="tech-stack">
                        <span>AJAX</span> <span>RBAC</span> <span>Multi-site</span>
                    </div>
                    <a href="https://github.com/12Jayson" class="project-link" target="_blank">Ver CRM →</a>
                </div>
            </div>

            <div class="project-card">
                <div class="project-content">
                    <span class="project-tag">Retail / POS</span>
                    <h3>Smart POS & Inventory</h3>
                    <p>Punto de venta optimizado para hardware (lectores de barras). Alertas de stock en tiempo real y atajos de teclado para eficiencia en mostrador.</p>
                    <div class="tech-stack">
                        <span>Barcode</span> <span>Inventory</span> <span>JS ES6</span>
                    </div>
                    <a href="https://github.com/12Jayson" class="project-link" target="_blank">Ver POS →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="contact">
    <div class="container">
        <h2 class="section-title">¿Tienes un reto técnico? Hablemos.</h2>
        <div class="contact-wrapper">
            <form id="contactForm" action="send_contact.php" method="POST" class="contact-form">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Tu nombre o empresa" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email de contacto" required>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="4" placeholder="Describe el sistema que necesitas..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enviar Propuesta</button>
            </form>
        </div>
    </div>
</section>