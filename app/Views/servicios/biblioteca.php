<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Servicios Académicos</span></div>
            <h2 class="item-title">Biblioteca Virtual</h2>
        </div>

        <p>La Biblioteca del Instituto de Educación Superior Público Huanta es un espacio destinado a facilitar el acceso a recursos y conocimientos que enriquecen la formación académica y profesional de sus estudiantes y egresados. Esta biblioteca desempeña un papel esencial en el aprendizaje y desarrollo de los alumnos, brindando recursos para investigaciones, estudios y proyectos, y contribuyendo a la difusión de la información y el conocimiento.</p>

        <div class="library-portals-grid mt-4">
            <a href="https://biblioteca.iestphuanta.edu.pe/login/" target="_blank" rel="noopener" class="portal-access-card">
                <div class="pa-icon"><i class="fas fa-book-reader"></i></div>
                <div>
                    <h4>Biblioteca IES HUANTA</h4>
                    <p>Acceso a la plataforma bibliográfica institucional</p>
                </div>
                <i class="fas fa-external-link-alt pa-ext"></i>
            </a>
            <a href="https://ayacucho.tubiblioteca.com.pe/login" target="_blank" rel="noopener" class="portal-access-card">
                <div class="pa-icon"><i class="fas fa-globe"></i></div>
                <div>
                    <h4>Biblioteca DREA</h4>
                    <p>Acceso a la biblioteca digital regional de Ayacucho</p>
                </div>
                <i class="fas fa-external-link-alt pa-ext"></i>
            </a>
        </div>

        <!-- Catálogo de biblioteca desde MySQL -->
        <div class="search-bar-panel mt-5">
            <h3 class="mb-3"><i class="fas fa-search"></i> Catálogo Bibliográfico Institucional</h3>
            <form method="GET" action="<?= url('biblioteca') ?>" class="inline-search-form">
                <input type="text" name="q" placeholder="Buscar por título, autor o código..." value="<?= e($busqueda) ?>">
                <select name="programa">
                    <option value="">Todos los programas</option>
                    <?php foreach ($programas as $prog): ?>
                        <option value="<?= (int)$prog['id_programa'] ?>" <?= $idProgramaFiltro === (int)$prog['id_programa'] ? 'selected' : '' ?>>
                            <?= e($prog['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-gradient">Buscar</button>
            </form>

            <?php if (!empty($libros)): ?>
                <div class="table-responsive mt-4">
                    <table class="inst-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Programa</th>
                                <th>Formato</th>
                                <th>Disponibles</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($libros as $l): ?>
                                <tr>
                                    <td><span class="badge-pill"><?= e($l['codigo_catalogo']) ?></span></td>
                                    <td><strong><?= e($l['titulo']) ?></strong></td>
                                    <td><?= e($l['autor']) ?></td>
                                    <td><?= e($l['programa_nombre'] ?? 'General') ?></td>
                                    <td><?= e(ucfirst($l['formato'])) ?></td>
                                    <td class="text-center"><?= (int)$l['ejemplares_disponibles'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="mt-3 text-muted">Utiliza las plataformas externas arriba o consulta en biblioteca central (+500 libros disponibles por programa de estudios).</p>
            <?php endif; ?>
        </div>
    </div>
</section>
