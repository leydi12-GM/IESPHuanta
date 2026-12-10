<?php
$route = current_route();
$docTitle = $pageTitle ? ($pageTitle . ' - ' . ($institucion['nombre_corto'] ?? 'IESTP "Huanta"')) : 'Iestp"Huanta"';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($docTitle) ?></title>
    <link rel="icon" href="<?= asset('assets/images/logo-mobile.png') ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700;800&family=Nunito:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Playfair+Display:ital,wght@0,700;1,700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body class="<?= $isHome ? 'home-page' : 'inner-page' ?>">

<header id="ct-header-elementor" class="site-header">
    <!-- Top Info Bar -->
    <div class="header-topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <div class="topbar-item">
                    <span class="ct-contact-icon"><i class="fas fa-phone-volume"></i></span>
                    <span class="ct-contact-content"><?= e($institucion['telefono']) ?></span>
                </div>
                <span class="topbar-divider"></span>
                <div class="topbar-item">
                    <span class="ct-contact-icon"><i class="fas fa-map-marker-alt"></i></span>
                    <span class="ct-contact-content"><?= e($institucion['direccion_principal']) ?></span>
                </div>
                <span class="topbar-divider"></span>
                <div class="topbar-item">
                    <span class="ct-contact-icon"><i class="fas fa-envelope-open-text"></i></span>
                    <span class="ct-contact-content"><a href="mailto:<?= e($institucion['email_contacto']) ?>"><?= e($institucion['email_contacto']) ?></a></span>
                </div>
            </div>
            <div class="topbar-right">
                <a class="topbar-social" href="<?= e($institucion['url_facebook'] ?: 'https://www.facebook.com/profile.php?id=61557665334329') ?>" target="_blank" rel="noopener" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="header-main" id="stickyHeader">
        <div class="container header-main-inner">
            <div class="header-logo">
                <a href="<?= url('') ?>" class="logo-link">
                    <img src="<?= asset('assets/images/logo.png') ?>" alt="<?= e($institucion['nombre_corto']) ?>" class="logo-desktop">
                </a>
            </div>

            <nav class="main-nav" aria-label="Menú principal">
                <ul class="ct-main-menu">
                    <li class="menu-item has-dropdown <?= in_array($route, ['presentacion','vision-mision-y-valores','organizacion-institucional','plana-jerarquica','plana-docente','local'], true) ? 'current-menu-item' : '' ?>">
                        <a href="#">Nosotros <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('presentacion') ?>">Presentación</a></li>
                            <li><a href="<?= url('vision-mision-y-valores') ?>">Visión, Misión y Valores</a></li>
                            <li><a href="<?= url('organizacion-institucional') ?>">Organización Institucional</a></li>
                            <li><a href="<?= url('plana-jerarquica') ?>">Plana jerárquica</a></li>
                            <li><a href="<?= url('plana-docente') ?>">Plana docente</a></li>
                            <li><a href="<?= url('local') ?>">Local</a></li>
                        </ul>
                    </li>

                    <li class="menu-item has-dropdown <?= strpos($route, 'service/') === 0 ? 'current-menu-item' : '' ?>">
                        <a href="#">Programas de estudios <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <?php foreach ($menuProgramas as $prog): ?>
                                <li><a href="<?= url('service/' . program_route_slug($prog['slug'])) ?>"><?= e($prog['nombre']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>

                    <li class="menu-item has-dropdown <?= in_array($route, ['admision-2026','matricula','becas-y-creditos'], true) ? 'current-menu-item' : '' ?>">
                        <a href="#">Admisión y Matricula <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('admision-2026') ?>">Admisión 2026</a></li>
                            <li><a href="<?= url('matricula') ?>">Matricula</a></li>
                            <li><a href="<?= url('becas-y-creditos') ?>">Becas y Créditos</a></li>
                        </ul>
                    </li>

                    <li class="menu-item has-dropdown <?= in_array($route, ['documentos-de-gestion','estadisticas','inversiones-y-recursos-economicos','libro-de-reclamaciones','licenciamiento'], true) ? 'current-menu-item' : '' ?>">
                        <a href="#">Transparencia <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('documentos-de-gestion') ?>">Documentos de Gestión</a></li>
                            <li><a href="<?= url('estadisticas') ?>">Estadísticas</a></li>
                            <li><a href="<?= url('inversiones-y-recursos-economicos') ?>">Inversiones y Recursos Económicos</a></li>
                            <li><a href="<?= url('libro-de-reclamaciones') ?>">Libro de reclamaciones</a></li>
                            <li><a href="<?= url('licenciamiento') ?>">Licenciamiento</a></li>
                        </ul>
                    </li>

                    <li class="menu-item has-dropdown <?= $route === 'tupa' ? 'current-menu-item' : '' ?>">
                        <a href="#">Tramite <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('tupa') ?>">Tupa</a></li>
                        </ul>
                    </li>

                    <li class="menu-item <?= $route === 'contactanos' ? 'current-menu-item' : '' ?>">
                        <a href="<?= url('contactanos') ?>">Contáctanos</a>
                    </li>

                    <li class="menu-item has-dropdown <?= in_array($route, ['biblioteca','servicios-complementarios','bolsa-laboral'], true) ? 'current-menu-item' : '' ?>">
                        <a href="#">Servicios <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('biblioteca') ?>">Biblioteca</a></li>
                            <li><a href="<?= url('servicios-complementarios') ?>">Servicios complementarios</a></li>
                            <li><a href="<?= url('bolsa-laboral') ?>">Bolsa Laboral</a></li>
                        </ul>
                    </li>

                    <li class="menu-item has-dropdown <?= in_array($route, ['links-institucionales','noticias-3','noticias'], true) ? 'current-menu-item' : '' ?>">
                        <a href="#">Otras páginas <i class="fas fa-chevron-down menu-arrow"></i></a>
                        <ul class="sub-menu">
                            <li><a href="<?= url('links-institucionales') ?>">Links Institucionales</a></li>
                            <li><a href="<?= url('noticias-3') ?>">Noticias</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <button class="mobile-menu-toggle" id="mobileMenuOpen" aria-label="Abrir menú">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="mobile-drawer-overlay" id="mobileOverlay"></div>
<aside class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer-header">
        <a href="<?= url('') ?>">
            <img src="<?= asset('assets/images/logo-mobile.png') ?>" alt="<?= e($institucion['nombre_corto']) ?>">
        </a>
        <button class="mobile-drawer-close" id="mobileMenuClose" aria-label="Cerrar menú">&times;</button>
    </div>
    <ul class="mobile-nav-list">
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Nosotros <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('presentacion') ?>">Presentación</a></li>
                <li><a href="<?= url('vision-mision-y-valores') ?>">Visión, Misión y Valores</a></li>
                <li><a href="<?= url('organizacion-institucional') ?>">Organización Institucional</a></li>
                <li><a href="<?= url('plana-jerarquica') ?>">Plana jerárquica</a></li>
                <li><a href="<?= url('plana-docente') ?>">Plana docente</a></li>
                <li><a href="<?= url('local') ?>">Local</a></li>
            </ul>
        </li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Programas de estudios <i class="fas fa-plus"></i></button>
            <ul>
                <?php foreach ($menuProgramas as $prog): ?>
                    <li><a href="<?= url('service/' . program_route_slug($prog['slug'])) ?>"><?= e($prog['nombre']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Admisión y Matricula <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('admision-2026') ?>">Admisión 2026</a></li>
                <li><a href="<?= url('matricula') ?>">Matricula</a></li>
                <li><a href="<?= url('becas-y-creditos') ?>">Becas y Créditos</a></li>
            </ul>
        </li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Transparencia <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('documentos-de-gestion') ?>">Documentos de Gestión</a></li>
                <li><a href="<?= url('estadisticas') ?>">Estadísticas</a></li>
                <li><a href="<?= url('inversiones-y-recursos-economicos') ?>">Inversiones y Recursos Económicos</a></li>
                <li><a href="<?= url('libro-de-reclamaciones') ?>">Libro de reclamaciones</a></li>
                <li><a href="<?= url('licenciamiento') ?>">Licenciamiento</a></li>
            </ul>
        </li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Tramite <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('tupa') ?>">Tupa</a></li>
            </ul>
        </li>
        <li><a href="<?= url('contactanos') ?>" class="mobile-direct-link">Contáctanos</a></li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Servicios <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('biblioteca') ?>">Biblioteca</a></li>
                <li><a href="<?= url('servicios-complementarios') ?>">Servicios complementarios</a></li>
                <li><a href="<?= url('bolsa-laboral') ?>">Bolsa Laboral</a></li>
            </ul>
        </li>
        <li class="mobile-has-sub">
            <button type="button" class="mobile-sub-toggle">Otras páginas <i class="fas fa-plus"></i></button>
            <ul>
                <li><a href="<?= url('links-institucionales') ?>">Links Institucionales</a></li>
                <li><a href="<?= url('noticias-3') ?>">Noticias</a></li>
            </ul>
        </li>
    </ul>
</aside>

<main id="ct-main" class="site-main">
