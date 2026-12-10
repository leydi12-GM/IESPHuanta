<section class="page-section">
    <div class="container">
        <div class="news-detail-grid">
            <article class="news-article">
                <?php if (!empty($noticia['imagen_portada_url'])): ?>
                    <img src="<?= asset($noticia['imagen_portada_url']) ?>" alt="<?= e($noticia['titulo']) ?>" class="news-article-cover">
                <?php endif; ?>

                <ul class="news-meta mb-3">
                    <li><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($noticia['fecha_publicacion'])) ?></li>
                    <li><i class="fas fa-tag"></i> <?= e(ucfirst($noticia['categoria'])) ?></li>
                    <li><i class="far fa-user"></i> admin</li>
                </ul>

                <h2 class="mb-3"><?= e($noticia['titulo']) ?></h2>

                <div class="news-article-content">
                    <?= $noticia['contenido'] ?>
                </div>

                <div class="mt-4">
                    <a href="<?= url('noticias-3') ?>" class="btn-outline-primary"><i class="fas fa-arrow-left"></i> Volver a Noticias</a>
                </div>
            </article>

            <aside class="news-sidebar">
                <div class="info-panel">
                    <h4>Publicaciones Recientes</h4>
                    <ul class="sidebar-news-list">
                        <?php foreach ($recientes as $rec): ?>
                            <li>
                                <a href="<?= url('noticias/' . $rec['slug']) ?>">
                                    <strong><?= e($rec['titulo']) ?></strong>
                                    <span><?= date('d/m/Y', strtotime($rec['fecha_publicacion'])) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>
