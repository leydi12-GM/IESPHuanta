<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Estímulo a la Excelencia</span></div>
            <h2 class="item-title">Becas y Créditos</h2>
        </div>

        <p>En reconocimiento al esfuerzo, dedicación y sobresaliente desempeño académico, tenemos el placer de anunciar una iniciativa especial dirigida a nuestros estudiantes más destacados. Para aquellos que han alcanzado el primer puesto en los semestres II, IV y VI, durante el periodo lectivo, se otorga becas del 50% de descuento en la matrícula para el próximo periodo académico.</p>
        <p>Esta beca es una muestra de nuestro compromiso con la excelencia educativa y nuestro deseo de apoyar a los estudiantes que, con su esfuerzo y dedicación, se han distinguido académicamente.</p>

        <?php if (!empty($becas)): ?>
            <div class="becas-cards-grid mt-4">
                <?php foreach ($becas as $b): ?>
                    <div class="info-panel">
                        <span class="badge-pill"><?= e(strtoupper($b['tipo'])) ?></span>
                        <h4 class="mt-2"><?= e($b['nombre']) ?></h4>
                        <p><strong>Entidad:</strong> <?= e($b['entidad_otorgante']) ?></p>
                        <p><strong>Cobertura:</strong> <?= e($b['cobertura']) ?></p>
                        <p><strong>Requisitos:</strong> <?= e($b['requisitos']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h3 class="block-title mt-5"><i class="fas fa-trophy"></i> Cuadro de Mérito – Primeros Puestos</h3>
        <div class="becas-tables-grid">
            <div class="plan-semester-card">
                <div class="plan-sem-header">DISEÑO Y PROGRAMACIÓN WEB</div>
                <table class="inst-table compact">
                    <thead><tr><th>Estudiante</th><th>Periodo académico</th></tr></thead>
                    <tbody>
                        <tr><td>LAMILLA PARIONA, Roy Antony</td><td class="text-center">II</td></tr>
                        <tr><td>VALDIVIA TRUCIOS, Alexis Gabriel</td><td class="text-center">IV</td></tr>
                        <tr><td>IGNACIO QUISPE, Luis Fernando</td><td class="text-center">VI</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="plan-semester-card">
                <div class="plan-sem-header">ENFERMERÍA TÉCNICA</div>
                <table class="inst-table compact">
                    <thead><tr><th>Estudiante</th><th>Periodo académico</th></tr></thead>
                    <tbody>
                        <tr><td>SUAREZ PAREJA, Sandra Alison</td><td class="text-center">II</td></tr>
                        <tr><td>QUISPE CONTRERAS, Mayli Yurico</td><td class="text-center">IV</td></tr>
                        <tr><td>YURA CCAMA, Rosmery</td><td class="text-center">VI</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="plan-semester-card">
                <div class="plan-sem-header">INDUSTRIAS DE ALIMENTOS Y BEBIDAS</div>
                <table class="inst-table compact">
                    <thead><tr><th>Estudiante</th><th>Periodo académico</th></tr></thead>
                    <tbody>
                        <tr><td>ORÉ POTOSIONO, Sarina Sarita</td><td class="text-center">II</td></tr>
                        <tr><td>PALOMINO CHACCERI, Shiomara Dania</td><td class="text-center">IV</td></tr>
                        <tr><td>CURO MIGUEL, Lourdes</td><td class="text-center">VI</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="plan-semester-card">
                <div class="plan-sem-header">MECATRÓNICA AUTOMOTRIZ</div>
                <table class="inst-table compact">
                    <thead><tr><th>Estudiante</th><th>Periodo académico</th></tr></thead>
                    <tbody>
                        <tr><td>BENDEZÚ QUISPE, Yampier Huharo</td><td class="text-center">II</td></tr>
                        <tr><td>AGAMA CERAS, Kevin Alejandro</td><td class="text-center">IV</td></tr>
                        <tr><td>MUÑOZ GUTIÉRREZ, José Luis</td><td class="text-center">VI</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="plan-semester-card">
                <div class="plan-sem-header">PRODUCCIÓN AGROPECUARIA</div>
                <table class="inst-table compact">
                    <thead><tr><th>Estudiante</th><th>Periodo académico</th></tr></thead>
                    <tbody>
                        <tr><td>CASAMONA GAVILÁN, Erika Noemí</td><td class="text-center">II</td></tr>
                        <tr><td>OSORIO PAREDES, Magali</td><td class="text-center">IV</td></tr>
                        <tr><td>CASAMONA GAVILÁN, Mari Luz</td><td class="text-center">VI</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
