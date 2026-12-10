<section class="page-section">
    <div class="container">
        <div class="presentacion-grid">
            <div>
                <div class="ct-heading">
                    <div class="item-sub-title"><span>Calidad Educativa</span></div>
                    <h2 class="item-title">Licenciamiento Institucional</h2>
                </div>

                <p>El Instituto de Educación Superior Público Huanta reafirma su compromiso con la mejora continua de la calidad educativa que ofrecemos. Actualmente, nuestro instituto se encuentra licenciado, garantizando que todos nuestros programas académicos cumplen con los estándares y requisitos establecidos por las autoridades educativas competentes.</p>

                <p>Este licenciamiento abarca nuestros cinco programas de estudios:</p>
                <ul class="styled-check-list">
                    <?php foreach ($programas as $prog): ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <a href="<?= url('service/' . program_route_slug($prog['slug'])) ?>"><?= e($prog['nombre']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p>Gracias a este reconocimiento, aseguramos que nuestros estudiantes reciben una formación de calidad, con programas actualizados y con instalaciones acordes a las exigencias del sector educativo y profesional.</p>

                <?php foreach ($documentos as $doc): ?>
                    <div class="mt-4">
                        <a href="<?= e($doc['archivo_url']) ?>" target="_blank" rel="noopener" class="btn-gradient">
                            <i class="fas fa-file-pdf"></i> RESOLUCIÓN DE LICENCIAMIENTO
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="presentacion-media">
                <div class="info-panel text-center">
                    <img src="<?= asset('assets/images/logo.png') ?>" alt="IESTP Huanta Licenciado" style="max-width: 280px; margin: 0 auto 15px;">
                    <h4><?= e($institucion['estado_licenciamiento']) ?></h4>
                    <p>Resolución Ministerial Nº 371-2025-MINEDU</p>
                </div>
            </div>
        </div>
    </div>
</section>
