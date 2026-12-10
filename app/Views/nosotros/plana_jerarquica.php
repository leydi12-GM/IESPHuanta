<section class="page-section">
    <div class="container">
        <p class="section-intro-center">En el Instituto de Educación Superior Público Huanta, contamos con un equipo comprometido y dedicado que trabaja arduamente para garantizar una educación de calidad. A continuación, presentamos el directorio de la plana jerárquica de nuestra institución, junto con la información básica del personal:</p>

        <?php if ($director): ?>
            <div class="director-card">
                <div class="director-photo">
                    <img src="<?= asset($director['foto_url'] ?: 'assets/images/director.png') ?>" alt="<?= e($director['nombres'] . ' ' . $director['apellidos']) ?>">
                </div>
                <div class="director-info">
                    <span class="role-badge">Director General</span>
                    <h3><?= e(trim(($director['grado_academico'] ?? '') . ' ' . $director['nombres'] . ' ' . $director['apellidos'])) ?></h3>
                    <p><?= e($director['cargo']) ?></p>
                    <?php if (!empty($director['email_institucional'])): ?>
                        <p class="director-contact"><i class="fas fa-envelope"></i> <?= e($director['email_institucional']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="hierarchy-grid">
            <?php foreach ($miembros as $m): ?>
                <div class="hierarchy-card">
                    <div class="hc-header">
                        <i class="fas fa-user-tie"></i>
                        <h4><?= e(mb_strtoupper($m['cargo'])) ?></h4>
                    </div>
                    <ul class="hc-details">
                        <li><strong>Nombre:</strong> <?= e(trim(($m['grado_academico'] ?? '') . ' ' . $m['nombres'] . ' ' . $m['apellidos'])) ?></li>
                        <li><strong>Cargo:</strong> <?= e($m['cargo']) ?></li>
                        <?php if (!empty($m['email_institucional'])): ?>
                            <li><strong>Correo electrónico:</strong> <a href="mailto:<?= e($m['email_institucional']) ?>"><?= e($m['email_institucional']) ?></a></li>
                        <?php endif; ?>
                        <?php if (!empty($m['especialidad']) && preg_match('/^\d{9}$/', trim($m['especialidad']))): ?>
                            <li><strong>Celular:</strong> <?= e($m['especialidad']) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="section-outro-note">En el Instituto de Educación Superior Público Huanta, valoramos el trabajo en equipo y la colaboración para lograr nuestros objetivos institucionales. Si necesitas ponerte en contacto con algún miembro de nuestro equipo, no dudes en utilizar la información proporcionada anteriormente.</p>
    </div>
</section>
