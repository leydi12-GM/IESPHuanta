<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Sedes e Infraestructura</span></div>
            <h2 class="item-title">Instituto de Educación Superior Público “Huanta”</h2>
        </div>
        <p>Contamos con diversos locales que contribuyen al desarrollo de nuestras actividades educativas y administrativas. A continuación, presentamos la información básica de nuestros locales, incluyendo la dirección actual, ubicación en mapas e imágenes del acceso principal:</p>

        <?php foreach ($locales as $loc): ?>
            <div class="local-card">
                <div class="local-info">
                    <h3><?= e($loc['nombre']) ?></h3>
                    <ul class="styled-check-list">
                        <li><i class="fas fa-map-marker-alt"></i> <strong>Dirección:</strong> <?= e($loc['direccion']) ?></li>
                        <?php if (!empty($loc['referencia'])): ?>
                            <li><i class="fas fa-info-circle"></i> <strong>Referencia:</strong> <?= e($loc['referencia']) ?></li>
                        <?php endif; ?>
                    </ul>
                    <div class="local-photos">
                        <img src="<?= asset($loc['foto_url'] ?: 'assets/images/entrada-principal.jpg') ?>" alt="<?= e($loc['nombre']) ?>">
                        <img src="<?= asset('assets/images/local-mapa.png') ?>" alt="Ubicación IESTP Huanta">
                    </div>
                </div>
                <div class="local-map">
                    <iframe
                        src="https://maps.google.com/maps?q=tecnologico%20huanta&t=m&z=15&output=embed&iwloc=near"
                        title="Mapa de ubicación IESTP Huanta"
                        loading="lazy"
                        allowfullscreen></iframe>
                </div>
            </div>
        <?php endforeach; ?>

        <p class="section-outro-note">En el Instituto de Educación Superior Público Huanta, nos esforzamos por proporcionar una ubicación accesible y adecuada para el desarrollo de nuestras actividades educativas y administrativas. Si necesitas más información sobre alguno de nuestros locales, no dudes en ponerte en contacto con nosotros.</p>
    </div>
</section>
