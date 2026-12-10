<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Ley N° 29571</span></div>
            <h2 class="item-title">Libro de reclamaciones</h2>
        </div>

        <p>Conforme a lo establecido en el Código de Protección y Defensa del Consumidor (Ley N° 29571), nuestra Institución cuenta con el libro de reclamaciones virtual a su disposición.</p>

        <div class="reclamos-info-grid mt-4">
            <div class="info-panel">
                <h5><i class="fas fa-exclamation-circle"></i> ¿Qué es un Reclamo?</h5>
                <p>Se realiza cuando el consumidor no se encuentra conforme con el producto adquirido o con el servicio recibido.</p>
            </div>
            <div class="info-panel">
                <h5><i class="fas fa-comment-dots"></i> ¿Qué es una Queja?</h5>
                <p>Malestar o descontento por algo que está relacionado directamente al producto o servicio comprado o se refiere a una mala atención al público.</p>
            </div>
            <div class="info-panel">
                <h5><i class="far fa-clock"></i> Horario de atención</h5>
                <p>Puedes registrarlo las 24 horas del día, los 7 días de la semana. Si es fuera de horario laboral (Lunes a viernes: <?= e($institucion['horario_atencion']) ?>), se tramitará al día hábil siguiente.</p>
            </div>
            <div class="info-panel">
                <h5><i class="fas fa-envelope-open-text"></i> ¿Cómo Presentarlo?</h5>
                <p>Completa la Hoja de Reclamación Virtual abajo o escríbanos al correo electrónico: <a href="mailto:<?= e($institucion['email_contacto']) ?>"><?= e($institucion['email_contacto']) ?></a></p>
            </div>
        </div>

        <!-- Consulta de estado por código -->
        <div class="search-bar-panel mt-4">
            <form method="GET" action="<?= url('libro-de-reclamaciones') ?>" class="inline-search-form">
                <input type="text" name="codigo" placeholder="Consultar estado por código de hoja (ej: LR-2026-0001)" value="<?= e($_GET['codigo'] ?? '') ?>">
                <button type="submit" class="btn-gradient">Consultar Estado</button>
            </form>
            <?php if (!empty($consultaResultado)): ?>
                <div class="alert-box info mt-3">
                    <strong>Código <?= e($consultaResultado['codigo_hoja']) ?></strong> (<?= e(strtoupper($consultaResultado['tipo_registro'])) ?>) —
                    Estado: <strong><?= e(strtoupper($consultaResultado['estado'])) ?></strong> |
                    Servicio: <?= e($consultaResultado['servicio_relacionado']) ?>
                    <?php if (!empty($consultaResultado['respuesta_institucional'])): ?>
                        <br>Respuesta: <?= e($consultaResultado['respuesta_institucional']) ?>
                    <?php endif; ?>
                </div>
            <?php elseif (!empty($_GET['codigo'])): ?>
                <div class="alert-box error mt-3">No se encontró ninguna hoja de reclamación con ese código.</div>
            <?php endif; ?>
        </div>

        <!-- Formulario Libro de Reclamaciones (conectado a tabla libro_reclamaciones) -->
        <div class="form-panel mt-4">
            <h3><i class="fas fa-book"></i> Hoja de Reclamación Virtual</h3>

            <?php if (!empty($flash)): ?>
                <div class="alert-box <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= url('libro-de-reclamaciones') ?>" class="inst-form">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="tipo_documento">Tipo de Documento *</label>
                        <select id="tipo_documento" name="tipo_documento" required>
                            <option value="DNI">DNI</option>
                            <option value="CE">Carné de Extranjería</option>
                            <option value="Pasaporte">Pasaporte</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="numero_documento">Número de Documento *</label>
                        <input type="text" id="numero_documento" name="numero_documento" maxlength="15" required>
                    </div>
                    <div class="form-group">
                        <label for="nombres_apellidos">Nombres y Apellidos *</label>
                        <input type="text" id="nombres_apellidos" name="nombres_apellidos" required>
                    </div>
                    <div class="form-group">
                        <label for="domicilio">Domicilio *</label>
                        <input type="text" id="domicilio" name="domicilio" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono / Celular *</label>
                        <input type="text" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electrónico *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="tipo_registro">Tipo de Registro *</label>
                        <select id="tipo_registro" name="tipo_registro" required>
                            <option value="reclamo">Reclamo</option>
                            <option value="queja">Queja</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="id_programa">Programa de Estudios (opcional)</label>
                        <select id="id_programa" name="id_programa">
                            <option value="">No aplica / General</option>
                            <?php foreach ($programas as $prog): ?>
                                <option value="<?= (int)$prog['id_programa'] ?>"><?= e($prog['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="servicio_relacionado">Servicio / Área Relacionada *</label>
                        <input type="text" id="servicio_relacionado" name="servicio_relacionado" placeholder="Ej: Secretaría Académica, Matrícula..." required>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label class="checkbox-inline">
                        <input type="checkbox" name="es_menor_edad" value="1" id="esMenorCheck"> Soy menor de edad
                    </label>
                </div>
                <div class="form-group mt-2" id="apoderadoWrap" style="display:none;">
                    <label for="nombre_apoderado">Nombre del Padre o Apoderado</label>
                    <input type="text" id="nombre_apoderado" name="nombre_apoderado">
                </div>

                <div class="form-grid-2 mt-3">
                    <div class="form-group">
                        <label for="detalle">Detalle del Reclamo o Queja *</label>
                        <textarea id="detalle" name="detalle" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="pedido">Pedido del Consumidor *</label>
                        <textarea id="pedido" name="pedido" rows="4" required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-gradient mt-3">Enviar Hoja de Reclamación <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>
