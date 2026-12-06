<section class="about-section" id="acerca-de" aria-labelledby="about-title">
    <header class="catalog-heading">
        <p class="eyebrow"><span></span> NUESTRO EQUIPO</p>
        <h1 id="about-title">Acerca de</h1>
        <p>Conoce al equipo detrás de EnsamblaStore.</p>
    </header>
    <?php
    $integrantes = [
        ['nombre' => 'Cristian Kaled Amador Ibarra', 'cargo' => 'Gerente de ventas', 'foto' => 'cristian-kaled-amador-ibarra.webp'],
        ['nombre' => 'Alexis Carbajal Espinoza', 'cargo' => 'Responsable de sistemas y plataforma digital', 'foto' => 'alexis-carbajal-espinoza.webp', 'portafolio' => true],
        ['nombre' => 'Dereck Alejandro Estrada Morales', 'cargo' => 'Especialista de producto y ensamble', 'foto' => 'dereck-alejandro-estrada-morales.webp'],
        ['nombre' => 'Merino Vazquez Jose Miguel', 'cargo' => 'Coordinador de marketing digital', 'foto' => 'merino-vazquez-jose-miguel.webp'],
        ['nombre' => 'Rodriguez Dominguez Juan Omar', 'cargo' => 'Soporte de sistemas y operaciones digitales', 'foto' => 'rodriguez-dominguez-juan-omar.webp'],
    ];
    ?>
    <ul class="team-list">
        <?php foreach ($integrantes as $integrante): ?>
            <li class="team-member">
                <div class="team-photo">
                    <?php if (is_file(__DIR__ . '/../assets/equipo/' . $integrante['foto'])): ?>
                        <img src="<?= $h($baseSitio) ?>/assets/equipo/<?= $h($integrante['foto']) ?>" alt="Fotografía de <?= $h($integrante['nombre']) ?>" loading="lazy">
                    <?php else: ?>
                        <span>Foto 1:1<br>320 × 320 px</span>
                    <?php endif; ?>
                </div>
                <div class="team-member-copy">
                    <h2>
                        <?php if (!empty($integrante['portafolio'])): ?>
                            <a href="https://alexis-ce.github.io/" target="_blank" rel="noopener noreferrer"><?= $h($integrante['nombre']) ?> <span aria-hidden="true">↗</span></a>
                        <?php else: ?>
                            <?= $h($integrante['nombre']) ?>
                        <?php endif; ?>
                    </h2>
                    <p><?= $h($integrante['cargo']) ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <aside class="online-business-note">
        <h2>Atención en línea</h2>
        <p>EnsamblaStore es un proyecto escolar de demostración. No contamos con local físico ni ofrecemos atención presencial.</p>
        <p>Para consultas, visita <a href="seccion.php?vista=soporte">soporte técnico</a> o explora el <a href="https://alexis-ce.github.io/" target="_blank" rel="noopener noreferrer">portafolio de Alexis Carbajal</a>.</p>
    </aside>
    <section class="portfolio-section" aria-labelledby="portfolio-title">
        <button class="quiz-toggle" type="button" data-projects-toggle aria-expanded="false" aria-controls="portfolio-content">
            <span data-projects-toggle-label>Ver proyectos seleccionados</span>
            <span class="quiz-toggle-icon" aria-hidden="true">+</span>
        </button>
        <div class="disclosure-panel" id="portfolio-content" hidden>
            <header class="portfolio-heading">
                <p class="eyebrow"><span></span> PROYECTOS</p>
                <h2 id="portfolio-title">Proyectos seleccionados</h2>
                <p>Desarrollos presentados en el portafolio público de Alexis Carbajal.</p>
            </header>
            <div class="portfolio-grid">
                <article class="portfolio-card">
                    <p class="portfolio-index">01 / COMERCIO DIGITAL</p>
                    <h3>Barja's Menu</h3>
                    <p>Menú digital para un negocio local de comida y bebidas, con navegación por categorías, carrito, personalización de pedidos y opciones de pago.</p>
                    <p class="portfolio-stack">JavaScript · Diseño adaptable</p>
                    <a href="https://barjas-menu.pages.dev" target="_blank" rel="noopener noreferrer">Visitar proyecto <span aria-hidden="true">↗</span></a>
                </article>
                <article class="portfolio-card">
                    <p class="portfolio-index">02 / FORO FULL-STACK</p>
                    <h3>CodeLab</h3>
                    <p>Foro de programación creado con Laravel y Livewire, con base de datos MariaDB y despliegue integrado.</p>
                    <p class="portfolio-stack">Laravel 12 · Livewire 3 · MariaDB</p>
                    <a href="https://laravel-web-2f0e.onrender.com" target="_blank" rel="noopener noreferrer">Visitar proyecto <span aria-hidden="true">↗</span></a>
                </article>
                <article class="portfolio-card">
                    <p class="portfolio-index">03 / FINANZAS PERSONALES</p>
                    <h3>Finzn</h3>
                    <p>Herramienta bilingüe de finanzas personales con datos en el navegador y funciones asistidas por IA.</p>
                    <p class="portfolio-stack">JavaScript · Cloudflare Workers</p>
                    <a href="https://finzn.pages.dev" target="_blank" rel="noopener noreferrer">Visitar proyecto <span aria-hidden="true">↗</span></a>
                </article>
            </div>
            <p class="portfolio-disclaimer">Descripciones basadas en el portafolio público; no se muestran métricas de resultados no verificadas.</p>
        </div>
    </section>
</section>
