<?php
$iconMap = [
    'DPW' => ['icon' => 'fas fa-laptop-code', 'color' => 'gradient-purple'],
    'ET'  => ['icon' => 'fas fa-ambulance', 'color' => 'cyan-blue'],
    'MA'  => ['icon' => 'fas fa-car', 'color' => 'gradient-purple'],
    'IAB' => ['icon' => 'fas fa-flask', 'color' => 'gold'],
    'PA'  => ['icon' => 'fas fa-tree', 'color' => 'green'],
];

$destacadosIcons = [
    'fas fa-award',
    'fas fa-user-graduate',
    'fas fa-briefcase',
    'fas fa-sync-alt',
];
?>

<!-- 1. HERO SLIDER (Revolution Slider Equivalent) -->
<section class="hero-slider-section" id="heroSlider">
    <div class="hero-slides">
        <div class="hero-slide active" style="background-image: url('<?= asset('assets/images/hero-slide-1.jpg') ?>');">
            <div class="hero-overlay" style="background-image: url('<?= asset('assets/images/hero-overlay.png') ?>');"></div>
            <div class="container hero-content-wrap">
                <div class="hero-content">
                    <span class="hero-eyebrow text-gradient">INSTITUTO DE EDUCACIÓN SUPERIOR PÚBLICO “HUANTA”</span>
                    <h1 class="hero-title">Construye tu futuro con<br>formación de calidad</h1>
                    <p class="hero-desc">El Instituto de Educación Superior Público Huanta se enorgullece de ser un instituto licenciado, lo que garantiza que nuestros programas académicos cumplen con los más altos estándares de calidad establecidos por las autoridades educativas.</p>
                    <div class="hero-actions">
                        <a href="<?= url('admision-2026') ?>" class="btn-gradient">Admisión 2026 <i class="fas fa-arrow-right"></i></a>
                        <a href="<?= url('presentacion') ?>" class="btn-outline-light">Conócenos <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-slide" style="background-image: url('<?= asset('assets/images/hero-slide-2.jpg') ?>');">
            <div class="hero-overlay" style="background-image: url('<?= asset('assets/images/hero-overlay.png') ?>');"></div>
            <div class="container hero-content-wrap">
                <div class="hero-content">
                    <span class="hero-eyebrow text-gradient">Somos una institución educativa de excelencia ~</span>
                    <h2 class="hero-title">Piensa en grande. ¡Hacemos lo imposible posible!</h2>
                    <p class="hero-desc">Nuestro compromiso es brindarte una educación de calidad que te prepare para enfrentar los desafíos del mercado laboral actual.</p>
                    <div class="hero-actions">
                        <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="hero-arrow hero-prev" id="heroPrev" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button>
    <button class="hero-arrow hero-next" id="heroNext" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button>
    <div class="hero-dots" id="heroDots">
        <button class="active" data-slide="0" aria-label="Slide 1"></button>
        <button data-slide="1" aria-label="Slide 2"></button>
    </div>
</section>

<!-- 2. PROGRAMAS DE ESTUDIO (5 FANCY BOXES) + ENLACES DE INTERÉS -->
<section class="programs-and-links-section">
    <div class="container">
        <div class="career-boxes-grid">
            <?php foreach ($programas as $prog):
                $meta = $iconMap[$prog['codigo']] ?? ['icon' => 'fas fa-graduation-cap', 'color' => 'gradient-purple'];
                $progUrl = url('service/' . program_route_slug($prog['slug']));
            ?>
                <a href="<?= $progUrl ?>" class="ct-fancy-box-card">
                    <div class="item-overlay"></div>
                    <div class="item-icon <?= e($meta['color']) ?>">
                        <i class="<?= e($meta['icon']) ?>"></i>
                    </div>
                    <h3 class="item-title"><?= e($prog['nombre']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="interest-links-block">
            <div class="interest-header">
                <h2 class="interest-title">Enlaces de interés.</h2>
                <div class="interest-divider"><span></span></div>
            </div>
            <div class="minedu-carousel">
                <?php foreach ($enlacesInteres as $enlace): ?>
                    <a href="<?= e($enlace['url']) ?>" target="_blank" rel="noopener" class="minedu-logo-card" title="<?= e($enlace['titulo']) ?>">
                        <?php if (!empty($enlace['icono_url'])): ?>
                            <img src="<?= asset($enlace['icono_url']) ?>" alt="<?= e($enlace['titulo']) ?>">
                        <?php else: ?>
                            <span><?= e($enlace['titulo']) ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- 3. SOBRE NUESTRO INSTITUTO -->
<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-left">
                <div class="ct-heading">
                    <div class="item-sub-title"><span>Sobre Nuestro Instituto</span></div>
                    <h2 class="item-title">Comprometidos con la <cite>Excelencia</cite> en Educación</h2>
                </div>
                <p class="about-lead">Un instituto educativo dedicado a ofrecer una formación técnica y profesional de alta calidad. Nuestra variada oferta de programas está diseñada para satisfacer las demandas del mercado laboral moderno y dotar a nuestros estudiantes con las competencias necesarias para su éxito.</p>

                <div class="about-highlight-box">
                    <div class="ah-icon"><i class="fas fa-book-reader"></i></div>
                    <div class="ah-body">
                        <h4>¡Transforma tu Futuro en 3 solo Años!</h4>
                        <p>En el Instituto de Educación Superior Tecnológico Huanta, te ofrecemos la oportunidad de convertirte en un profesional técnico altamente capacitado en solo 3 años.</p>
                    </div>
                </div>

                <div class="about-contact-box">
                    <div class="ac-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="ac-body">
                        <span>Contactos:</span>
                        <a href="tel:066322296"><?= e($institucion['telefono']) ?></a>
                    </div>
                </div>
            </div>

            <div class="about-right">
                <div class="ct-banner-card">
                    <img src="<?= asset('assets/images/about-banner.jpg') ?>" alt="<?= e($institucion['nombre_oficial']) ?>">
                    <div class="ct-banner-counter">
                        <div class="bc-number"><span class="counter-num" data-to="39">39</span></div>
                        <div class="bc-label">
                            <strong>Años</strong>
                            <span>INSTITUTO LICENCIADO</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. VIDEO INSTITUCIONAL CTA -->
<section class="video-cta-section">
    <div class="video-cta-bg"></div>
    <div class="container">
        <div class="video-cta-grid">
            <div class="video-play-col">
                <button type="button" class="ct-video-button" id="openVideoModal" aria-label="Reproducir Video Institucional">
                    <i class="fas fa-play"></i>
                </button>
            </div>
            <div class="video-text-col">
                <div class="ct-heading light">
                    <div class="item-sub-title"><span>Preparándote para tu Éxito</span></div>
                    <h2 class="item-title">Ofrecemos las Mejores Soluciones Educativas</h2>
                </div>
                <p class="video-desc">Alineamos nuestros programas educativos a tus necesidades específicas, facilitando tu camino hacia una formación técnica de calidad en solo 3 años.</p>
                <a href="<?= url('presentacion') ?>" class="btn-gradient">Conocenos <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- 5. CONTADORES ANIMADOS -->
<section class="counters-section">
    <div class="container">
        <div class="counters-grid">
            <div class="ct-counter-card">
                <div class="counter-hexagon"><i class="fas fa-comments"></i></div>
                <div class="counter-value"><span class="counter-num" data-to="3000">3000</span><span class="suffix">+</span></div>
                <div class="counter-title">Estudiantes Egresados</div>
            </div>
            <div class="ct-counter-card">
                <div class="counter-hexagon"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="counter-value"><span class="counter-num" data-to="50">50</span><span class="suffix">+</span></div>
                <div class="counter-title">Docentes Especializados</div>
            </div>
            <div class="ct-counter-card">
                <div class="counter-hexagon"><i class="fas fa-medal"></i></div>
                <div class="counter-value"><span class="counter-num" data-to="5">5</span></div>
                <div class="counter-title">Programas de Estudio</div>
            </div>
            <div class="ct-counter-card">
                <div class="counter-hexagon"><i class="fas fa-graduation-cap"></i></div>
                <div class="counter-value"><span class="counter-num" data-to="3">3</span></div>
                <div class="counter-title">Profesional Técnico en solo 3 Años</div>
            </div>
        </div>
    </div>
</section>

<!-- 6. NUESTROS SERVICIOS DESTACADOS -->
<section class="services-external-section">
    <div class="container">
        <div class="ct-heading text-center">
            <div class="item-sub-title"><span>~ Nuestros Servicios Destacados ~</span></div>
            <h2 class="item-title">Nuestros Servicios Destacados</h2>
        </div>

        <div class="services-external-grid">
            <?php foreach ($serviciosDestacados as $idx => $serv):
                $iconClass = $destacadosIcons[$idx % count($destacadosIcons)];
            ?>
                <div class="service-ext-card">
                    <div class="se-overlay"></div>
                    <div class="se-icon"><i class="<?= e($iconClass) ?>"></i></div>
                    <h3 class="se-title"><?= e($serv['nombre']) ?></h3>
                    <p class="se-desc"><?= e($serv['descripcion']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. ¿POR QUÉ ELEGIRNOS? (TABS: MISIÓN, VISIÓN, VALORES) -->
<section class="why-choose-section">
    <div class="container">
        <div class="why-header-row">
            <div class="ct-heading">
                <div class="item-sub-title"><span>~ ¿Por qué elegirnos? ~</span></div>
                <h2 class="item-title">Ofrecemos Educación<br><cite>Técnica de Alta Calidad</cite></h2>
            </div>
            <p class="why-intro">A continuación, te presentamos una pequeña muestra de algunas de las áreas en las que nos especializamos.</p>
        </div>

        <div class="ct-tabs-wrapper" id="identityTabs">
            <div class="ct-tabs-nav">
                <button type="button" class="ct-tab-btn active" data-tab="tab-mision">Nuestra Misión</button>
                <button type="button" class="ct-tab-btn" data-tab="tab-vision">Nuestra Visión</button>
                <button type="button" class="ct-tab-btn" data-tab="tab-valores">Valores Institucionales</button>
            </div>

            <div class="ct-tabs-content">
                <div class="ct-tab-pane active" id="tab-mision">
                    <div class="tab-grid">
                        <div class="tab-media">
                            <img src="<?= asset('assets/images/mision.jpg') ?>" alt="Misión IESTP Huanta" class="tab-photo">
                            <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                        </div>
                        <div class="tab-text">
                            <h3>Misión</h3>
                            <p><?= e($institucion['mision']) ?></p>
                            <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="ct-tab-pane" id="tab-vision">
                    <div class="tab-grid">
                        <div class="tab-media">
                            <img src="<?= asset('assets/images/vision.png') ?>" alt="Visión IESTP Huanta" class="tab-photo">
                            <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                        </div>
                        <div class="tab-text">
                            <h3>Visión</h3>
                            <p><?= e($institucion['vision']) ?></p>
                            <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="ct-tab-pane" id="tab-valores">
                    <div class="tab-grid">
                        <div class="tab-media">
                            <img src="<?= asset('assets/images/valores.jpg') ?>" alt="Valores Institucionales IESTP Huanta" class="tab-photo">
                            <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                        </div>
                        <div class="tab-text">
                            <h3>Valores Institucionales</h3>
                            <ul class="valores-list">
                                <?php foreach ($valores as $val): ?>
                                    <li><i class="fas fa-check-circle"></i> <?= e($val['nombre']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. SERVICIOS ACADÉMICOS INTERNOS -->
<section class="pricing-services-section">
    <div class="container">
        <div class="ct-heading text-center">
            <div class="item-sub-title"><span>~ Servicios ~</span></div>
            <h2 class="item-title">Académicos Internos</h2>
        </div>

        <div class="pricing-cards-grid">
            <div class="ct-pricing-card">
                <div class="pricing-head">
                    <h3>Laboratorios</h3>
                    <p>Debidamente equipados y de última generación donde los estudiantes realizan trabajos de experimentación en los diferentes programas de estudios.</p>
                </div>
                <div class="ct-pricing-meta">
                    <span class="pm-val">5</span>
                    <span class="pm-unit">/ Laboratorios</span>
                </div>
                <ul class="pricing-features">
                    <?php foreach ($laboratorios as $lab): ?>
                        <li><i class="fas fa-check"></i> <?= e($lab['nombre']) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="pricing-footer">
                    <a href="<?= url('contactanos') ?>" class="btn-gradient">Más información</a>
                </div>
            </div>

            <div class="ct-pricing-card featured">
                <div class="pricing-head">
                    <h3>Biblioteca</h3>
                    <p>Se encuentra remodelado ofreciendo un ambiente apropiado, de tal manera que el estudiante se sienta en un ambiente cómodo y confortable.</p>
                </div>
                <div class="ct-pricing-meta">
                    <span class="pm-val">+500</span>
                    <span class="pm-unit">/ Libros</span>
                </div>
                <ul class="pricing-features">
                    <?php foreach ($programas as $prog): ?>
                        <li><i class="fas fa-check"></i> <?= e($prog['nombre']) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="pricing-footer">
                    <a href="<?= url('biblioteca') ?>" class="btn-gradient">Ir a Biblioteca</a>
                </div>
            </div>

            <div class="ct-pricing-card">
                <div class="pricing-head">
                    <h3>Red Telemática</h3>
                    <p>Debidamente equipados de última generación, con servicios de internet, video y teleconferencias, retroproyector interconectados.</p>
                </div>
                <div class="ct-pricing-meta">
                    <span class="pm-val">+40</span>
                    <span class="pm-unit">/ Equipos Tecnológicos</span>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Uso amplio e intensivo de las TIC.</li>
                    <li><i class="fas fa-check"></i> Equipos de última generación.</li>
                    <li><i class="fas fa-check"></i> Actividades centradas en el alumno.</li>
                    <li><i class="fas fa-check"></i> Aprendizaje guiado por un especialista.</li>
                    <li><i class="fas fa-check"></i> Aprendizaje Dinámico.</li>
                </ul>
                <div class="pricing-footer">
                    <a href="<?= url('contactanos') ?>" class="btn-gradient">Más información</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. ACONTECIMIENTOS (GALLERY CAROUSEL) -->
<section class="gallery-section">
    <div class="container">
        <div class="why-header-row">
            <div class="ct-heading">
                <div class="item-sub-title"><span>Acontecimientos</span></div>
                <h2 class="item-title">Algunos de Nuestros Acontecimientos Resaltantes</h2>
            </div>
            <p class="why-intro">Mostramos solo los eventos más importantes y significativos, organizados con dedicación y entusiasmo. Nuestro equipo ha llevado a cabo eventos que inspiran y educan a nuestra comunidad académica y profesional.</p>
        </div>

        <div class="gallery-grid">
            <?php
            $galleryImgs = ['assets/images/gallery-1.jpg', 'assets/images/gallery-3.jpg', 'assets/images/gallery-2.jpg'];
            foreach ($galleryImgs as $idx => $img):
                $titulo = $acontecimientos[$idx]['titulo'] ?? ('Acontecimiento Institucional ' . ($idx + 1));
            ?>
                <div class="gallery-card" data-lightbox="<?= asset($img) ?>" data-caption="<?= e($titulo) ?>">
                    <img src="<?= asset($img) ?>" alt="<?= e($titulo) ?>">
                    <div class="gallery-hover">
                        <span class="gallery-zoom"><i class="fas fa-search-plus"></i></span>
                        <span class="gallery-caption"><?= e($titulo) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 10. TESTIMONIOS -->
<section class="testimonials-section">
    <div class="container">
        <div class="why-header-row">
            <div class="ct-heading">
                <div class="item-sub-title"><span>Testimonios</span></div>
                <h2 class="item-title">Lo que Dicen Nuestros Estudiantes y Egresados sobre Nosotros</h2>
            </div>
            <p class="why-intro">Valoramos la experimentación, la reforma del mensaje y los incentivos inteligentes. Ofrecemos una variedad de servicios y soluciones educativas que impactan vidas y carreras, y esto es el corazón de cómo abordamos nuestra misión.</p>
        </div>

        <div class="testimonials-slider-wrap">
            <div class="testimonials-grid" id="testimonialsTrack">
                <?php foreach ($testimonios as $t): ?>
                    <div class="testimonial-card">
                        <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                        <p class="t-text">“<?= e($t['comentario']) ?>”</p>
                        <div class="t-author">
                            <div class="t-avatar">
                                <img src="<?= asset($t['foto_url'] ?: 'assets/images/testimonial-bruno.jpg') ?>" alt="<?= e($t['nombre_autor']) ?>">
                            </div>
                            <div class="t-meta">
                                <h4><?= e($t['nombre_autor']) ?></h4>
                                <span class="t-role"><?= e(ucfirst($t['condicion'])) ?><?= !empty($t['programa_nombre']) ? ' · ' . e($t['programa_nombre']) : '' ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- MODAL VIDEO INSTITUCIONAL -->
<div class="ct-modal" id="videoModal" aria-hidden="true">
    <div class="ct-modal-backdrop" data-close-modal="videoModal"></div>
    <div class="ct-modal-dialog video-dialog">
        <button type="button" class="ct-modal-close" data-close-modal="videoModal" aria-label="Cerrar">&times;</button>
        <video id="institucionalVideo" controls preload="none" poster="<?= asset('assets/images/entrada-principal.jpg') ?>">
            <source src="https://iestphuanta.edu.pe/wp-content/uploads/2024/08/FBDownloader.to_An9si1NBjNlVmW4a0ukUzfTs7jNedomWGKflND3xGdd4ROdJt2df-kX8B_3FKbR3T7s5m-VECAKoFQwBAiBDmUz8_720p_HD-1.mp4" type="video/mp4">
            Tu navegador no soporta la reproducción de video HTML5.
        </video>
    </div>
</div>

<!-- MODAL LIGHTBOX GALERÍA -->
<div class="ct-modal" id="lightboxModal" aria-hidden="true">
    <div class="ct-modal-backdrop" data-close-modal="lightboxModal"></div>
    <div class="ct-modal-dialog image-dialog">
        <button type="button" class="ct-modal-close" data-close-modal="lightboxModal" aria-label="Cerrar">&times;</button>
        <img id="lightboxImg" src="" alt="">
        <p id="lightboxCaption"></p>
    </div>
</div>

<!-- POPUP DE CONVOCATORIA / BIENVENIDA -->
<div class="ct-modal" id="convocatoriaPopup" aria-hidden="true">
    <div class="ct-modal-backdrop" data-close-modal="convocatoriaPopup"></div>
    <div class="ct-modal-dialog popup-dialog">
        <a href="<?= url('noticias-3') ?>">
            <img src="<?= asset('assets/images/convocatoria-popup.png') ?>" alt="Convocatoria IESTP Huanta">
        </a>
        <button type="button" class="popup-close-btn" data-close-modal="convocatoriaPopup">Close &times;</button>
    </div>
</div>
