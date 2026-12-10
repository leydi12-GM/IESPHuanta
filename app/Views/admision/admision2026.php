<section class="page-section">
    <div class="container">
        <div class="ct-heading">
            <div class="item-sub-title"><span>Proceso de Admisión</span></div>
            <h2 class="item-title">ADMISIÓN 2026</h2>
        </div>

        <p>Proceso mediante el cual los estudiantes acceden a una vacante de un Programa de estudios que oferta el IESTP Público “HUANTA”, para lo cual se realiza la respectiva convocatoria y los procedimientos de admisión estipulados en las normas respectivas. En nuestra propuesta se oferta una vez por año, teniendo la posibilidad de hacerlo hasta por dos veces al año, siempre que se cuente con capacidad de infraestructura y presupuesto.</p>

        <div class="career-pills-grid">
            <?php foreach ($programas as $prog): ?>
                <a href="<?= url('service/' . program_route_slug($prog['slug'])) ?>" class="career-pill">
                    <i class="fas fa-graduation-cap"></i>
                    <span><?= e($prog['nombre']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <h3 class="block-title mt-5"><i class="fas fa-clipboard-list"></i> Requisitos de Admisión</h3>
        <div class="admision-reqs-grid">
            <div class="info-panel">
                <h4>Modalidad ordinaria:</h4>
                <ul class="styled-check-list">
                    <li><i class="fas fa-check"></i> Certificado de estudios secundarios.</li>
                    <li><i class="fas fa-check"></i> Copia de DNI.</li>
                    <li><i class="fas fa-check"></i> Pago por derecho de admisión.</li>
                </ul>

                <h4>Modalidad por exoneración:</h4>
                <p><strong>a. Exonerados por primer puesto de educación secundaria:</strong></p>
                <ul class="styled-check-list">
                    <li><i class="fas fa-check"></i> Acta de sesión de adjudicación del primer puesto refrendada por la UGEL.</li>
                    <li><i class="fas fa-check"></i> Certificado de estudios secundarios y copia de DNI.</li>
                </ul>
                <p><strong>b. Exonerados por deportista calificado:</strong></p>
                <ul class="styled-check-list">
                    <li><i class="fas fa-check"></i> Constancia emitida por el IPD que acredite ser deportista destacado.</li>
                    <li><i class="fas fa-check"></i> Certificado de estudios secundarios y copia de DNI.</li>
                </ul>
                <p><strong>c. Exonerados por poseer Títulos y/o grados de nivel Universitario y Superior:</strong></p>
                <ul class="styled-check-list">
                    <li><i class="fas fa-check"></i> Copia legalizada del título o grado, certificado de estudios secundarios y copia de DNI.</li>
                </ul>
            </div>

            <div class="info-panel">
                <h4>Modalidad por ingreso extraordinario:</h4>
                <ul class="styled-check-list">
                    <li><i class="fas fa-check"></i> <strong>a. Extraordinario por discapacidad (Ley Nº 29973):</strong> Certificado de Discapacidad MINSA, certificado de estudios y DNI.</li>
                    <li><i class="fas fa-check"></i> <strong>b. Extraordinario por Plan Integral de Reparaciones (PIR, Ley Nº 28592):</strong> Oficio de la CVR, certificado de estudios y DNI.</li>
                    <li><i class="fas fa-check"></i> <strong>c. Extraordinario por reinserción por embarazo (Ley Nº 29600):</strong> Constancia médica, certificado de estudios y DNI.</li>
                    <li><i class="fas fa-check"></i> <strong>d. Extraordinario por persona adulta mayor (Ley Nº 30490):</strong> 60 años o más, certificado de estudios y DNI.</li>
                    <li><i class="fas fa-check"></i> <strong>e. Extraordinario por discapacidad de FF.AA. y PNP (Ley Nº 29643):</strong> Constancia de discapacidad en servicio, certificado de estudios y DNI.</li>
                </ul>
            </div>
        </div>

        <h3 class="block-title mt-5"><i class="fas fa-coins"></i> Tarifario de Admisión 2026</h3>
        <div class="table-responsive">
            <table class="inst-table">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Costo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Derecho a examen de admisión ordinario</td><td>S/ 200.00</td></tr>
                    <tr><td>Exonerados por primer puesto de educación secundaria</td><td>S/ 230.00</td></tr>
                    <tr><td>Exonerados por poseer Títulos y/o grados de nivel Universitario y Superior</td><td>S/ 280.00</td></tr>
                    <tr><td>Exonerados por deportista calificado</td><td>S/ 250.00</td></tr>
                    <tr><td>Exonerados por servicio militar voluntario en actividad</td><td>S/ 100.00</td></tr>
                    <tr><td>Extraordinario por discapacidad</td><td>S/ 200.00</td></tr>
                    <tr><td>Extraordinario por Plan Integral de Reparaciones</td><td>S/ 0.00</td></tr>
                    <tr><td>Extraordinario por reinserción por embarazo</td><td>S/ 200.00</td></tr>
                    <tr><td>Extraordinario por persona adulta mayor</td><td>S/ 200.00</td></tr>
                    <tr><td>Extraordinario por personas con discapacidad de las FF.AA. y PNP</td><td>S/ 200.00</td></tr>
                </tbody>
            </table>
        </div>

        <h3 class="block-title mt-5"><i class="fas fa-users"></i> Cuadro de Vacantes</h3>
        <div class="table-responsive">
            <table class="inst-table compact">
                <thead>
                    <tr>
                        <th>PROGRAMAS DE ESTUDIO</th>
                        <th>TOTAL METAS</th>
                        <th>Reincorp. y Licencias</th>
                        <th>Primeros Puestos</th>
                        <th>Títulos/Grados Univ. o Sup.</th>
                        <th>Deportista Calificado</th>
                        <th>PIR</th>
                        <th>Nivelación (Convenio)</th>
                        <th>Discapacidad</th>
                        <th>MODALIDAD ORDINARIO</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>DISEÑO Y PROGRAMACIÓN WEB</td><td>30</td><td>2</td><td>1</td><td>1</td><td>1</td><td>1</td><td>2</td><td>1</td><td>21</td></tr>
                    <tr><td>ENFERMERÍA TÉCNICA</td><td>30</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>2</td><td>1</td><td>22</td></tr>
                    <tr><td>INDUSTRIAS DE ALIMENTOS Y BEBIDAS</td><td>30</td><td>2</td><td>2</td><td>1</td><td>1</td><td>1</td><td>3</td><td>1</td><td>20</td></tr>
                    <tr><td>MECATRÓNICA AUTOMOTRIZ</td><td>30</td><td>1</td><td>1</td><td>1</td><td>1</td><td>1</td><td>2</td><td>1</td><td>22</td></tr>
                    <tr><td>PRODUCCIÓN AGROPECUARIA</td><td>30</td><td>0</td><td>0</td><td>1</td><td>1</td><td>1</td><td>3</td><td>1</td><td>22</td></tr>
                </tbody>
                <tfoot>
                    <tr><th>TOTAL</th><th>150</th><th>6</th><th>5</th><th>5</th><th>5</th><th>5</th><th>12</th><th>5</th><th>107</th></tr>
                </tfoot>
            </table>
        </div>

        <h3 class="block-title mt-5"><i class="fas fa-calendar-alt"></i> Cronograma del Proceso de Admisión</h3>
        <div class="table-responsive">
            <table class="inst-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>ACTIVIDAD</th>
                        <th>FECHA</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>Convocatoria Examen de Admisión 2026, en todos los Programas de Estudios</td><td>Del 26 Enero al 02 Abril 2026</td></tr>
                    <tr><td>2</td><td>Inscripción de postulantes Examen de Admisión, ordinarios, extraordinarios 2026</td><td>Del 26 Enero al 02 de Abril del 2026</td></tr>
                    <tr><td>3</td><td>Evaluación Curricular y Competencias para el proceso de Contrata de Docentes Regulares 2026</td><td>Del 26 de Enero al 27 de Febrero 2026</td></tr>
                    <tr><td>4</td><td>Actualización y Revisión de documentos de Gestión Institucional</td><td>Del 02 al 20 de marzo del 2026</td></tr>
                    <tr><td>5</td><td>Inscripción de postulantes Exonerados por diferentes modalidades al Examen de Admisión 2026</td><td>Del 26 de Enero al 13 de Marzo 2026</td></tr>
                    <tr><td>6</td><td>Evaluación de expedientes exonerados por diferentes modalidades Examen de Admisión 2026</td><td>18 de Marzo 2026</td></tr>
                    <tr><td>7</td><td>Publicación de Postulantes Aptos Examen de Admisión 2026</td><td>04 de Abril 2026</td></tr>
                    <tr><td>8</td><td>Examen de Admisión 2026</td><td>05 de Abril 2026</td></tr>
                    <tr><td>9</td><td>Publicación de resultados Examen de Admisión 2026, orden de méritos por programas de estudios</td><td>05 de Abril 2026</td></tr>
                    <tr><td>10</td><td>Matrícula Inicio y Término, en todos los Programas de Estudios Periodo Académico 2026-I</td><td>Del 16 Marzo al 17 de Abril 2026</td></tr>
                    <tr><td>11</td><td>Inicio Periodo Académico 2026-I</td><td>El 23 de Marzo del 2026</td></tr>
                </tbody>
            </table>
        </div>

        <div class="results-banner mt-4">
            <div>
                <h4>Resultados del Proceso de Admisión 2026</h4>
                <p>Consulta los resultados oficiales publicados de la modalidad ordinario.</p>
            </div>
            <a href="<?= url('noticias/resultados-admision-2026-modalidad-ordinario') ?>" class="btn-gradient">Ver Resultados <i class="fas fa-arrow-right"></i></a>
        </div>

        <!-- Formulario Preinscripción Postulantes (Conectado a tabla postulantes) -->
        <div class="form-panel mt-5" id="inscripcion">
            <h3><i class="fas fa-user-plus"></i> Preinscripción en Línea – <?= e($proceso['nombre'] ?? 'Admisión 2026') ?></h3>
            <p>Registra tus datos como postulante para agilizar tu inscripción presencial en Secretaría Académica.</p>

            <?php if (!empty($flash)): ?>
                <div class="alert-box <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= url('admision-2026#inscripcion') ?>" class="inst-form">
                <input type="hidden" name="id_proceso" value="<?= (int)($proceso['id_proceso'] ?? 1) ?>">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="dni">DNI *</label>
                        <input type="text" id="dni" name="dni" maxlength="8" pattern="\d{8}" required placeholder="8 dígitos">
                    </div>
                    <div class="form-group">
                        <label for="nombres">Nombres *</label>
                        <input type="text" id="nombres" name="nombres" required>
                    </div>
                    <div class="form-group">
                        <label for="apellidos">Apellidos *</label>
                        <input type="text" id="apellidos" name="apellidos" required>
                    </div>
                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de Nacimiento *</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Correo Electrónico *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono / Celular *</label>
                        <input type="text" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="id_programa">Programa de Estudios *</label>
                        <select id="id_programa" name="id_programa" required>
                            <option value="">Seleccione un programa...</option>
                            <?php foreach ($programas as $prog): ?>
                                <option value="<?= (int)$prog['id_programa'] ?>"><?= e($prog['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modalidad">Modalidad *</label>
                        <select id="modalidad" name="modalidad" required>
                            <option value="ordinario">Ordinario</option>
                            <option value="exonerado">Exonerado</option>
                            <option value="traslado">Traslado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="colegio_procedencia">Colegio de Procedencia</label>
                        <input type="text" id="colegio_procedencia" name="colegio_procedencia">
                    </div>
                </div>
                <button type="submit" class="btn-gradient mt-3">Registrar Preinscripción <i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>
