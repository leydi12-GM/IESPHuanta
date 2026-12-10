<section class="page-section">
    <div class="container">
        <div class="identity-blocks">
            <!-- Misión -->
            <div class="identity-row">
                <div class="tab-media">
                    <img src="<?= asset('assets/images/mision.jpg') ?>" alt="Misión" class="tab-photo">
                    <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                </div>
                <div class="tab-text">
                    <div class="ct-heading">
                        <div class="item-sub-title"><span>Identidad Institucional</span></div>
                        <h2 class="item-title">Misión</h2>
                    </div>
                    <p><?= e($institucion['mision']) ?></p>
                    <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Visión -->
            <div class="identity-row reverse">
                <div class="tab-media">
                    <img src="<?= asset('assets/images/vision.png') ?>" alt="Visión" class="tab-photo">
                    <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                </div>
                <div class="tab-text">
                    <div class="ct-heading">
                        <div class="item-sub-title"><span>Proyección al Futuro</span></div>
                        <h2 class="item-title">Visión</h2>
                    </div>
                    <p><?= e($institucion['vision']) ?></p>
                    <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Valores -->
            <div class="identity-row">
                <div class="tab-media">
                    <img src="<?= asset('assets/images/valores.jpg') ?>" alt="Valores Institucionales" class="tab-photo">
                    <img src="<?= asset('assets/images/h2-shape2.png') ?>" alt="" class="tab-shape">
                </div>
                <div class="tab-text">
                    <div class="ct-heading">
                        <div class="item-sub-title"><span>Principios</span></div>
                        <h2 class="item-title">Valores Institucionales</h2>
                    </div>
                    <ul class="valores-list">
                        <?php foreach ($valores as $val): ?>
                            <li><i class="fas fa-check-circle"></i> <?= e($val['nombre']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= url('presentacion') ?>" class="btn-gradient">Sobre Nosotros <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
