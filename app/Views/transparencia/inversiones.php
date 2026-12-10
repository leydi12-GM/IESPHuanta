<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Transparencia Económica</span></div>
            <h2 class="item-title">Inversiones y Recursos Económicos</h2>
        </div>

        <p>En el Instituto de Educación Superior Tecnológico Público Huanta, estamos comprometidos con el crecimiento y desarrollo continuo para ofrecer una educación de calidad a nuestra comunidad estudiantil.</p>

        <?php if (empty($inversiones)): ?>
            <div class="info-panel mt-4">
                <ul class="styled-check-list">
                    <li><i class="fas fa-info-circle"></i> No se cuenta con donaciones en los últimos años.</li>
                    <li><i class="fas fa-info-circle"></i> No se cuenta con inversiones y reinversiones en los últimos años.</li>
                    <li><i class="fas fa-info-circle"></i> No se cuenta con obras de infraestructura en los últimos años.</li>
                </ul>
            </div>
        <?php else: ?>
            <div class="table-responsive mt-4">
                <table class="inst-table">
                    <thead>
                        <tr>
                            <th>Año / Periodo</th>
                            <th>Concepto</th>
                            <th>Tipo</th>
                            <th>Presupuestado</th>
                            <th>Ejecutado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inversiones as $inv): ?>
                            <tr>
                                <td><?= e((string)$inv['anio']) ?> - <?= e($inv['periodo']) ?></td>
                                <td><?= e($inv['concepto']) ?></td>
                                <td><?= e($inv['tipo_recurso']) ?></td>
                                <td>S/ <?= number_format((float)$inv['monto_presupuestado'], 2) ?></td>
                                <td>S/ <?= number_format((float)$inv['monto_ejecutado'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
