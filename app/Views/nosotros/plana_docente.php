<section class="page-section">
    <div class="container">
        <p class="section-intro-center">En el Instituto de Educación Superior Público Huanta, contamos con un equipo de docentes altamente calificados y comprometidos con la formación académica de nuestros estudiantes. A continuación, presentamos el directorio de la plana docente del año en curso:</p>

        <div class="docentes-programs-list">
            <?php foreach ($agrupados as $grupo): ?>
                <?php if (empty($grupo['docentes'])) continue; ?>
                <div class="docente-program-block">
                    <h4 class="program-table-heading"><i class="fas fa-chalkboard-teacher"></i> <?= e(mb_strtoupper($grupo['programa'])) ?></h4>
                    <div class="table-responsive">
                        <table class="inst-table">
                            <thead>
                                <tr>
                                    <th>APELLIDOS Y NOMBRES COMPLETOS</th>
                                    <th>UNIDADES DIDÁCTICAS QUE IMPARTE (PERIODO LECTIVO 2026-II)</th>
                                    <th>GRADO / CONTACTO</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grupo['docentes'] as $doc): ?>
                                    <tr>
                                        <td><strong><?= e($doc['apellidos'] . ', ' . $doc['nombres']) ?></strong></td>
                                        <td><?= e($doc['especialidad'] ?? 'Unidades Didácticas de la Especialidad') ?></td>
                                        <td>
                                            <?php if (!empty($doc['grado_academico'])): ?>
                                                <span class="badge-pill"><?= e($doc['grado_academico']) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($doc['email_institucional'])): ?>
                                                <small class="d-block"><?= e($doc['email_institucional']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
