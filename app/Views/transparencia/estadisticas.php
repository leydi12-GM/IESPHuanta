<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Transparencia Académica</span></div>
            <h2 class="item-title">Ingresantes, matriculados, egresados por año y programa de estudios</h2>
        </div>

        <p>En el Instituto de Educación Superior Tecnológico Público Huanta, nos enorgullece compartir con nuestra comunidad los logros y avances de nuestra institución en el ámbito educativo. A continuación, presentamos los datos sobre el número de ingresantes, matriculados y egresados por año y programa de estudios:</p>

        <?php
        $bloques = [
            ['titulo' => 'INGRESANTES', 'icono' => 'fas fa-user-plus', 'col' => 'INGRESANTES', 'datos' => $ingresantes],
            ['titulo' => 'MATRICULADOS', 'icono' => 'fas fa-user-check', 'col' => 'MATRICULADOS', 'datos' => $matriculados],
            ['titulo' => 'EGRESADOS', 'icono' => 'fas fa-user-graduate', 'col' => 'EGRESADOS', 'datos' => $egresados],
        ];
        foreach ($bloques as $b):
        ?>
            <h4 class="program-table-heading mt-5"><i class="<?= e($b['icono']) ?>"></i> <?= e($b['titulo']) ?></h4>
            <div class="table-responsive">
                <table class="inst-table">
                    <thead>
                        <tr>
                            <th>AÑO</th>
                            <th>PROGRAMA DE ESTUDIOS</th>
                            <th class="text-center"><?= e($b['col']) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($b['datos'] as $anio => $filas): ?>
                            <?php $totalAnio = 0; foreach ($filas as $idx => $f): $totalAnio += (int)$f['cantidad']; ?>
                                <tr>
                                    <?php if ($idx === 0): ?>
                                        <td rowspan="<?= count($filas) ?>"><strong><?= e((string)$anio) ?></strong></td>
                                    <?php endif; ?>
                                    <td><?= e(mb_strtoupper($f['programa_nombre'] ?? 'General')) ?></td>
                                    <td class="text-center"><strong><?= (int)$f['cantidad'] ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</section>
