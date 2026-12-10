<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Trámite Documentario</span></div>
            <h2 class="item-title">Texto Único de Procedimientos Administrativos</h2>
        </div>

        <p>El Instituto de Educación Superior Tecnológico Público Huanta, nos esforzamos por brindar transparencia y eficiencia en nuestros procesos administrativos. Por eso, te invitamos a conocer nuestro TUPA, un documento que detalla los procedimientos que seguimos para ofrecerte un servicio de calidad.</p>

        <div class="mt-3 mb-4">
            <?php $tupaUrl = $normativas[0]['archivo_url'] ?? 'https://iestphuanta.edu.pe/wp-content/uploads/2025/04/TUPA.pdf'; ?>
            <a href="<?= e($tupaUrl) ?>" target="_blank" rel="noopener" class="btn-gradient">
                <i class="fas fa-file-pdf"></i> VER TUPA
            </a>
        </div>

        <?php if (!empty($tramites)): ?>
            <h3 class="block-title mt-5"><i class="fas fa-tasks"></i> Procedimientos Administrativos Frecuentes</h3>
            <div class="table-responsive">
                <table class="inst-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Denominación del Procedimiento</th>
                            <th>Requisitos</th>
                            <th>Costo</th>
                            <th>Plazo</th>
                            <th>Área Responsable</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tramites as $t): ?>
                            <tr>
                                <td><span class="badge-pill"><?= e($t['codigo_tupa']) ?></span></td>
                                <td><strong><?= e($t['denominacion']) ?></strong></td>
                                <td><?= e($t['requisitos']) ?></td>
                                <td>S/ <?= number_format((float)$t['costo_soles'], 2) ?></td>
                                <td><?= (int)$t['plazo_dias_habiles'] ?> días hábiles</td>
                                <td><?= e($t['area_responsable']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
