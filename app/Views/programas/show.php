<section class="page-section">
    <div class="container">
        <!-- Hero del Programa -->
        <div class="program-hero-grid">
            <div class="program-hero-media">
                <img src="<?= asset($detalle['banner_img']) ?>" alt="<?= e($programa['nombre']) ?>" class="program-main-img">
                <?php if (!empty($detalle['icono_img'])): ?>
                    <img src="<?= asset($detalle['icono_img']) ?>" alt="Logo <?= e($programa['nombre']) ?>" class="program-badge-img">
                <?php endif; ?>
            </div>
            <div class="program-hero-info">
                <div class="ct-heading">
                    <div class="item-sub-title"><span>IESTP "HUANTA"</span></div>
                    <h2 class="item-title"><?= e($programa['nombre']) ?></h2>
                </div>
                <p><?= e($programa['descripcion']) ?></p>

                <div class="program-specs-box">
                    <div class="spec-item">
                        <i class="fas fa-certificate"></i>
                        <div>
                            <h4>Titulación</h4>
                            <p><?= e($programa['titulo_otorgado']) ?></p>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Duración</h4>
                            <p><?= (int)$programa['duracion_anios'] ?> años (<?= (int)$programa['semestres'] ?> semestres académicos)</p>
                        </div>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-university"></i>
                        <div>
                            <h4>Modalidad</h4>
                            <p>Presencial</p>
                        </div>
                    </div>
                </div>

                <div class="program-actions">
                    <a href="<?= url('admision-2026') ?>" class="btn-gradient">Postular a Admisión 2026 <i class="fas fa-arrow-right"></i></a>
                    <?php if (!empty($detalle['horario_pdf'])): ?>
                        <a href="<?= e($detalle['horario_pdf']) ?>" target="_blank" rel="noopener" class="btn-outline-primary"><i class="fas fa-file-pdf"></i> Ver Horario</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Descripción Extendida -->
        <div class="program-block">
            <p><?= e($detalle['intro_2']) ?></p>
        </div>

        <!-- Módulos Profesionales (desde BD) -->
        <div class="program-block">
            <h3 class="block-title"><i class="fas fa-cubes"></i> Módulos Profesionales</h3>
            <div class="modules-grid">
                <?php foreach ($modulos as $mod): ?>
                    <div class="module-card">
                        <span class="mod-num">Módulo <?= (int)$mod['numero_modulo'] ?></span>
                        <h4><?= e($mod['nombre']) ?></h4>
                        <div class="mod-meta">
                            <?php if (!empty($mod['semestres_asociados'])): ?>
                                <span><i class="far fa-calendar-alt"></i> Semestres: <?= e($mod['semestres_asociados']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($mod['creditos'])): ?>
                                <span><i class="fas fa-star"></i> <?= (int)$mod['creditos'] ?> Créditos</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Perfil del Egresado y Campos Laborales -->
        <div class="program-two-col">
            <div class="info-panel">
                <h3><i class="fas fa-user-check"></i> Perfil del Egresado y Competencias</h3>
                <p><?= e($detalle['perfil']) ?></p>
                <ul class="styled-check-list">
                    <?php foreach ($detalle['competencias'] as $comp): ?>
                        <li><i class="fas fa-check-circle"></i> <?= e($comp) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="info-panel">
                <h3><i class="fas fa-briefcase"></i> Ámbito de Desempeño Laboral</h3>
                <ul class="styled-check-list">
                    <?php foreach ($detalle['campos'] as $campo): ?>
                        <li><i class="fas fa-check-circle"></i> <?= e($campo) ?></li>
                    <?php endforeach; ?>
                </ul>

                <?php if (!empty($laboratorios)): ?>
                    <h4 class="mt-4"><i class="fas fa-flask"></i> Laboratorio Especializado</h4>
                    <?php foreach ($laboratorios as $lab): ?>
                        <p class="mb-1"><strong><?= e($lab['nombre']) ?>:</strong> <?= e($lab['descripcion']) ?></p>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Plan de Estudios -->
        <div class="program-block">
            <h3 class="block-title"><i class="fas fa-book-open"></i> Plan de Estudios</h3>
            <div class="plan-grid">
                <?php foreach ($detalle['plan'] as $semestre => $unidades): ?>
                    <div class="plan-semester-card">
                        <div class="plan-sem-header"><?= e($semestre) ?></div>
                        <table class="inst-table compact">
                            <thead>
                                <tr>
                                    <th>UNIDAD DIDÁCTICA</th>
                                    <th>CRÉDITOS</th>
                                    <th>HORAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($unidades as $ud): ?>
                                    <tr>
                                        <td><?= e($ud[0]) ?></td>
                                        <td class="text-center"><?= (int)$ud[1] ?></td>
                                        <td class="text-center"><?= (int)$ud[2] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Plana Docente del Programa (desde BD) -->
        <?php if (!empty($docentes)): ?>
            <div class="program-block">
                <h3 class="block-title"><i class="fas fa-chalkboard-teacher"></i> Plana Docente del Programa</h3>
                <div class="table-responsive">
                    <table class="inst-table">
                        <thead>
                            <tr>
                                <th>Docente</th>
                                <th>Unidades Didácticas / Especialidad</th>
                                <th>Grado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($docentes as $doc): ?>
                                <tr>
                                    <td><strong><?= e($doc['apellidos'] . ', ' . $doc['nombres']) ?></strong></td>
                                    <td><?= e($doc['especialidad']) ?></td>
                                    <td><span class="badge-pill"><?= e($doc['grado_academico']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- Testimonios del Programa -->
        <?php if (!empty($detalle['testimonios_programa'])): ?>
            <div class="program-block">
                <h3 class="block-title">Lo que Dicen Nuestros Estudiantes y Egresados</h3>
                <div class="mini-testimonials-grid">
                    <?php foreach ($detalle['testimonios_programa'] as $tp): ?>
                        <div class="testimonial-card">
                            <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                            <p class="t-text">“<?= e($tp['texto']) ?>”</p>
                            <h4><?= e($tp['nombre']) ?></h4>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
