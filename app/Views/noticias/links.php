<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Acceso a Sistemas</span></div>
            <h2 class="item-title">Sistemas del MINEDU</h2>
        </div>

        <p>En el Instituto de Educación Superior Tecnológico Público Huanta, nos comprometemos a facilitar el acceso de nuestros estudiantes a las plataformas y sistemas proporcionados por el Ministerio de Educación del Perú (MINEDU), con el fin de garantizar una experiencia educativa integral y de calidad. A continuación, te proporcionamos información sobre los principales sistemas del MINEDU y cómo acceder a ellos:</p>

        <div class="minedu-carousel mt-4 mb-5">
            <?php foreach ($enlacesMinedu as $enlace): ?>
                <a href="<?= e($enlace['url']) ?>" target="_blank" rel="noopener" class="minedu-logo-card" title="<?= e($enlace['titulo']) ?>">
                    <?php if (!empty($enlace['icono_url'])): ?>
                        <img src="<?= asset($enlace['icono_url']) ?>" alt="<?= e($enlace['titulo']) ?>">
                    <?php else: ?>
                        <span><?= e($enlace['titulo']) ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="ct-heading mt-5">
            <div class="item-sub-title"><span>Plataformas Propias</span></div>
            <h2 class="item-title">Sistemas Institucionales</h2>
        </div>

        <p>En el Instituto de Educación Superior Tecnológico Público Huanta, utilizamos una variedad de sistemas institucionales para facilitar la gestión académica, administrativa y de servicios a nuestra comunidad educativa:</p>

        <div class="sistemas-grid mt-4">
            <?php foreach ($sistemasInstitucionales as $sis): ?>
                <a href="<?= e($sis['url']) ?>" target="_blank" rel="noopener" class="portal-access-card">
                    <div class="pa-icon"><i class="fas fa-desktop"></i></div>
                    <div>
                        <h4><?= e($sis['titulo']) ?></h4>
                        <p>Acceder al sistema institucional</p>
                    </div>
                    <i class="fas fa-external-link-alt pa-ext"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
