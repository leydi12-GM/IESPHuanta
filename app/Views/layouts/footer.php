</main>

<footer id="colophon" class="site-footer-custom">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col footer-brand">
                    <a href="<?= url('') ?>" class="footer-logo-link">
                        <img src="<?= asset('assets/images/logo.png') ?>" alt="<?= e($institucion['nombre_corto']) ?>">
                    </a>
                    <p class="footer-desc"><?= e($institucion['nombre_oficial']) ?></p>
                </div>

                <div class="footer-col">
                    <h3 class="footer-widget-title">Facebook</h3>
                    <div class="footer-title-divider"><span></span></div>
                    <div class="footer-social-box">
                        <a href="<?= e($institucion['url_facebook'] ?: 'https://www.facebook.com/profile.php?id=61557665334329') ?>" target="_blank" rel="noopener" class="footer-fb-btn" aria-label="Facebook IESTP Huanta">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-col footer-info-col">
                    <h3 class="footer-widget-title">Información</h3>
                    <div class="footer-title-divider"><span></span></div>
                    <ul class="footer-contact-list">
                        <li>
                            <span class="fc-icon"><i class="fas fa-map-marker-alt"></i></span>
                            <span><?= e($institucion['direccion_principal']) ?></span>
                        </li>
                        <li>
                            <span class="fc-icon"><i class="fas fa-phone-alt"></i></span>
                            <span>Teléfono: <?= e($institucion['telefono']) ?></span>
                        </li>
                        <li>
                            <span class="fc-icon"><i class="far fa-clock"></i></span>
                            <span>Horario de atención<br><?= e($institucion['horario_atencion']) ?></span>
                        </li>
                    </ul>
                </div>

                <div class="footer-col footer-links-col">
                    <h3 class="footer-widget-title">Accesos Directos</h3>
                    <div class="footer-title-divider"><span></span></div>
                    <ul class="footer-quick-links">
                        <li><a href="<?= url('admision-2026') ?>"><i class="fas fa-angle-right"></i> Admisión 2026</a></li>
                        <li><a href="<?= url('licenciamiento') ?>"><i class="fas fa-angle-right"></i> Licenciamiento</a></li>
                        <li><a href="<?= url('documentos-de-gestion') ?>"><i class="fas fa-angle-right"></i> Transparencia</a></li>
                        <li><a href="<?= url('libro-de-reclamaciones') ?>"><i class="fas fa-angle-right"></i> Libro de Reclamaciones</a></li>
                        <li><a href="<?= url('tupa') ?>"><i class="fas fa-angle-right"></i> TUPA</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e($institucion['nombre_oficial']) ?></p>
        </div>
    </div>
</footer>

<button id="scrollTopBtn" class="scroll-top" aria-label="Volver arriba">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="<?= asset('assets/js/main.js') ?>"></script>
</body>
</html>
