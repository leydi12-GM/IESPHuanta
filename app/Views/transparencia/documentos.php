<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Transparencia Institucional</span></div>
            <h2 class="item-title">Documentos de Gestión</h2>
        </div>

        <p>Los documentos de gestión del Instituto de Educación Superior Tecnológico Público Huanta son un conjunto de registros escritos y planificados que sirven para administrar y dirigir eficazmente esta institución educativa. Estos documentos son esenciales para establecer políticas, procedimientos, metas y estrategias que permiten el adecuado funcionamiento y desarrollo de la institución.</p>

        <div class="docs-cards-grid mt-4">
            <?php foreach ($documentos as $doc): ?>
                <div class="doc-card">
                    <div class="doc-icon"><i class="fas fa-file-pdf"></i></div>
                    <div class="doc-body">
                        <span class="doc-code"><?= e($doc['codigo_documento'] ?: 'DOC') ?> · <?= e((string)$doc['anio']) ?></span>
                        <h4><?= e($doc['titulo']) ?></h4>
                        <?php if (!empty($doc['descripcion'])): ?>
                            <p><?= e($doc['descripcion']) ?></p>
                        <?php endif; ?>
                        <a href="<?= e($doc['archivo_url']) ?>" target="_blank" rel="noopener" class="btn-gradient btn-sm">
                            Ver Documento <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
