<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Empleabilidad</span></div>
            <h2 class="item-title">Bolsa Laboral</h2>
        </div>

        <p>La Bolsa Laboral del Instituto de Educación Superior Público Huanta es una plataforma diseñada para ayudar a conectar a sus estudiantes y egresados con oportunidades de empleo en el mercado laboral. Esta plataforma cumple un papel fundamental en la formación y desarrollo profesional de los estudiantes, facilitando su transición al mundo laboral y apoyando a las empresas y empleadores a encontrar candidatos calificados para sus vacantes.</p>

        <div class="mt-4 mb-5">
            <a href="https://bolsalaboral2024.iestphuanta.edu.pe/" target="_blank" rel="noopener" class="btn-gradient">
                <i class="fas fa-briefcase"></i> Acceder a la Plataforma Bolsa Laboral
            </a>
        </div>

        <?php if (!empty($ofertas)): ?>
            <h3 class="block-title"><i class="fas fa-clipboard-check"></i> Convocatorias Laborales Vigentes</h3>
            <div class="bolsa-grid">
                <?php foreach ($ofertas as $of): ?>
                    <div class="info-panel">
                        <span class="badge-pill"><?= e($of['programa_objetivo']) ?></span>
                        <h4 class="mt-2"><?= e($of['puesto']) ?></h4>
                        <p><strong>Empresa:</strong> <?= e($of['empresa']) ?></p>
                        <p><strong>Modalidad:</strong> <?= e(ucfirst($of['modalidad'])) ?> · <?= e($of['ubicacion']) ?></p>
                        <p><strong>Vence:</strong> <?= e($of['fecha_vencimiento']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
