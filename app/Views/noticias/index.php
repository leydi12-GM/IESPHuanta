<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Actualidad Institucional</span></div>
            <h2 class="item-title">IES – HUANTA</h2>
        </div>

        <p>En Noticias del IES Huanta encontrarás los comunicados oficiales, logros académicos, actividades estudiantiles y convocatorias. Mantente al día con lo que ocurre en nuestra comunidad educativa.</p>

        <div class="news-grid mt-4">
            <?php foreach ($noticias as $n): ?>
                <article class="news-card">
                    <a href="<?= url('noticias/' . $n['slug']) ?>" class="news-thumb">
                        <img src="<?= asset($n['imagen_portada_url'] ?: 'assets/images/noticia-1.png') ?>" alt="<?= e($n['titulo']) ?>">
                        <span class="news-cat"><?= e(ucfirst($n['categoria'])) ?></span>
                    </a>
                    <div class="news-body">
                        <ul class="news-meta">
                            <li><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($n['fecha_publicacion'])) ?></li>
                            <li><i class="far fa-user"></i> admin</li>
                        </ul>
                        <h3 class="news-title">
                            <a href="<?= url('noticias/' . $n['slug']) ?>"><?= e($n['titulo']) ?></a>
                        </h3>
                        <?php if (!empty($n['resumen'])): ?>
                            <p class="news-excerpt"><?= e($n['resumen']) ?></p>
                        <?php endif; ?>
                        <a href="<?= url('noticias/' . $n['slug']) ?>" class="btn-readmore">
                            Read more <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
