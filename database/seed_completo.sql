-- ============================================================================
-- DATOS COMPLEMENTARIOS REALES EXTRAÍDOS DE https://iestphuanta.edu.pe/
-- Complementa a d:\Descargas\iesphuanta.sql sin alterar su esquema
-- ============================================================================

USE iesphuanta;

-- Actualizar fotos locales en tablas ya pobladas
UPDATE locales SET
  foto_url = 'assets/images/entrada-principal.jpg',
  latitud = -12.9389000,
  longitud = -74.2481000
WHERE id_local = 1;

UPDATE programas_estudio SET imagen_url = 'assets/images/dpw-banner.jpg' WHERE codigo = 'DPW';
UPDATE programas_estudio SET imagen_url = 'assets/images/et-banner.jpg' WHERE codigo = 'ET';
UPDATE programas_estudio SET imagen_url = 'assets/images/ma-banner.jpg' WHERE codigo = 'MA';
UPDATE programas_estudio SET imagen_url = 'assets/images/gallery-1.jpg' WHERE codigo = 'IAB';
UPDATE programas_estudio SET imagen_url = 'assets/images/gallery-2.jpg' WHERE codigo = 'PA';

UPDATE testimonios SET foto_url = 'assets/images/testimonial-bruno.jpg' WHERE nombre_autor = 'Bruno Perez';
UPDATE testimonios SET foto_url = 'assets/images/testimonial-efrael.jpg' WHERE nombre_autor = 'Efrael Villanueva';
UPDATE testimonios SET foto_url = 'assets/images/testimonial-ever.jpg' WHERE nombre_autor = 'Ever Sanchez';
UPDATE testimonios SET foto_url = 'assets/images/testimonial-zaida.jpg' WHERE nombre_autor = 'Zaida Perez';

-- Actualizar proceso de admisión 2026 con datos oficiales de la página /admision-2026/
UPDATE procesos_admision SET
  fecha_inicio_inscripcion = '2026-01-26',
  fecha_fin_inscripcion = '2026-04-02',
  fecha_examen = '2026-04-05',
  costo_inscripcion = 200.00,
  estado = 'abierto'
WHERE anio = 2026;

-- Enlaces institucionales y de interés (MINEDU + Sistemas Institucionales)
DELETE FROM enlaces_institucionales;
INSERT INTO enlaces_institucionales (titulo, url, categoria, icono_url, orden, activo) VALUES
('MINEDU - Ministerio de Educación', 'https://www.gob.pe/minedu', 'interes', 'assets/images/minedu-logo.png', 1, TRUE),
('TITULA MINEDU', 'https://titula.minedu.gob.pe/', 'interes', 'assets/images/titula-logo.png', 2, TRUE),
('REGISTRA MINEDU', 'https://registra.minedu.gob.pe/#!/', 'interes', 'assets/images/registra-logo.png', 3, TRUE),
('AVANZA MINEDU', 'https://avanza.minedu.gob.pe/', 'interes', 'assets/images/avanza-logo.png', 4, TRUE),
('CONECTA MINEDU', 'https://conecta.minedu.gob.pe/', 'interes', 'assets/images/conecta-logo.png', 5, TRUE),
('SISPA - Sistema Integrado Académico', 'https://sispa.iestphuanta.edu.pe/docente/login/', 'institucional', NULL, 1, TRUE),
('SIGAEST - Sistema de Gestión Académica', 'https://iestphuanta.sistema.edu.pe/login/', 'institucional', NULL, 2, TRUE),
('OFFICE 365 Institucional', 'https://www.office.com/', 'institucional', NULL, 3, TRUE),
('SISTEMA DE CAJA', 'https://w4peru.net/isthta/syscaja/', 'institucional', NULL, 4, TRUE),
('SISTEMA DE ADMISIÓN', 'https://w4peru.net/isthta/admision/', 'institucional', NULL, 5, TRUE),
('Biblioteca Virtual IES HUANTA', 'https://biblioteca.iestphuanta.edu.pe/login/', 'externo', NULL, 1, TRUE),
('Biblioteca DREA Ayacucho', 'https://ayacucho.tubiblioteca.com.pe/login', 'externo', NULL, 2, TRUE),
('Bolsa Laboral IESTP Huanta', 'https://bolsalaboral2024.iestphuanta.edu.pe/', 'externo', NULL, 3, TRUE);

-- Módulos formativos por programa
INSERT IGNORE INTO modulos_formativos (id_programa, numero_modulo, nombre, semestres_asociados, horas_totales, creditos) VALUES
(1, 1, 'Análisis y Diseño de Sistemas Web', 'I - II', 1120, 42),
(1, 2, 'Desarrollo de Aplicaciones Web', 'III - IV', 1120, 42),
(1, 3, 'Diseño de Servicios Web', 'V - VI', 1120, 42),
(2, 1, 'Asistencia en promoción y prevención de la salud', 'I - II', 1104, 41),
(2, 2, 'Asistencia en la atención básica de la salud', 'III - IV', 1104, 41),
(2, 3, 'Asistencia en la atención integral en salud', 'V - VI', 1104, 41),
(3, 1, 'Mantenimiento de vehículos convencionales y con asistencia electrónica', 'I - II', 1120, 42),
(3, 2, 'Mantenimiento de sistemas eléctricos y electrónicos automotrices', 'III', 480, 20),
(3, 3, 'Mantenimiento del sistema de transmisión de vehículos con asistencia electrónica', 'IV', 480, 19),
(3, 4, 'Mantenimiento de motores de combustión interna con asistencia electrónica', 'V - VI', 960, 38),
(4, 1, 'Recepción, acondicionamiento y mezclado de la materia prima e insumos', 'I - II', 840, 32),
(4, 2, 'Tratamiento térmico, operaciones de eliminación de agua y separación en el procesamiento de alimentos', 'III - IV', 840, 32),
(4, 3, 'Biotecnología y envasado en el procesamiento de alimentos', 'V', 480, 19),
(4, 4, 'Aseguramiento de la calidad', 'VI', 480, 19),
(5, 1, 'Preparación del terreno e implementación de infraestructura agropecuaria', 'I - III', 1440, 56),
(5, 2, 'Supervisión y ejecución del plan operativo de los procesos productivos agropecuarios', 'IV - VI', 1440, 56);

-- Plana jerárquica y plana docente real de https://iestphuanta.edu.pe/
INSERT IGNORE INTO personal (dni, nombres, apellidos, tipo_plana, cargo, grado_academico, especialidad, id_programa, email_institucional, foto_url, orden_jerarquico, activo) VALUES
-- Plana Jerárquica
('10000001', 'Esaú', 'VILLANTOY PALOMINO', 'jerarquica', 'Director General', 'Ing.', 'Dirección General', NULL, 'contactos@iestphuanta.edu.pe', 'assets/images/director.png', 1, TRUE),
('10000002', 'Ismael', 'LIRA HUAMÁN', 'jerarquica', 'Jefe de Unidad Académica', 'Lic.', '986162715', NULL, 'lirahuamismael@gmail.com', NULL, 2, TRUE),
('10000003', 'Kevin Vlaes', 'BANDO GÓMEZ', 'jerarquica', 'Jefe de Secretaría Académica', 'Tec.', '995497720', NULL, 'Kev_vls@hotmail.com', NULL, 3, TRUE),
('10000004', 'Gerson Uriel', 'TAYPE MUCHA', 'jerarquica', 'Coordinador de Área de Calidad', 'Ing.', '999171627', NULL, 'gersontaypemucha@gmail.com', NULL, 4, TRUE),
('10000005', 'Maricela Silvia', 'GUERRA LÓPEZ', 'jerarquica', 'Jefe de Unidad Administrativa', 'CPC', '980099744', NULL, 'maricelaguerra@iestphuanta.edu.pe', NULL, 5, TRUE),
('10000006', 'Alfonso Álvaro', 'MORENO MÁRQUEZ', 'jerarquica', 'Jefe de Unidad de Bienestar y Empleabilidad', 'Lic.', '966903518', NULL, 'alfonsoamoreno@hotmail.com', NULL, 6, TRUE),
('10000007', 'Abraham David', 'CRUZ CAPCHA', 'jerarquica', 'Jefe de Unidad de Investigación e Innovación Tecnológica', 'Ing.', '990909525', NULL, 'david.cruz@iestphuanta.edu.pe', NULL, 7, TRUE),
('10000008', 'Nancy Beatriz', 'RODRÍGUEZ LAOS', 'jerarquica', 'Jefe de la Unidad de Formación Continua', 'Ing.', '955956599', NULL, 'nayito.rodriguez@gmail.com', NULL, 8, TRUE),
('10000009', 'Juan Carlos', 'TORRES LOZANO', 'jerarquica', 'Coordinador del Programa de Estudios de Diseño y Programación Web', 'Ing.', '935627200', 1, 'jctorreslozano@gmail.com', NULL, 9, TRUE),
('10000010', 'Jimmy', 'ARANDA ESCALANTE', 'jerarquica', 'Coordinador del Área de Enfermería Técnica', 'Lic.', '979106040', 2, '28295518@iestphuanta.edu.pe', NULL, 10, TRUE),
('10000011', 'Renán', 'LUDEÑA ARANDA', 'jerarquica', 'Coordinador del Área Académica de Mecatrónica Automotriz', 'Lic.', 'Mecatrónica Automotriz', 3, NULL, NULL, 11, TRUE),
('10000012', 'Ernesto', 'ANDÍA OVALLE', 'jerarquica', 'Coordinador del Área Académica de Industrias de Alimentos y Bebidas', 'Ing.', '955956533', 4, 'andiaernesto@gmail.com', NULL, 12, TRUE),
('10000013', 'René Ángel', 'ALEJANDRO SALAZAR', 'jerarquica', 'Coordinador del Área Académica de Producción Agropecuaria', 'Ing.', '966127390', 5, 'isthreal@hotmail.com', NULL, 13, TRUE),

-- Plana Docente: Diseño y Programación Web (id_programa = 1)
('20000001', 'Alfonso Álvaro', 'MORENO MÁRQUEZ', 'docente', 'Docente Reg. DPW', 'Lic.', 'Proyectos de Software', 1, 'alfonsoamoreno@hotmail.com', NULL, 20, TRUE),
('20000002', 'Juan Carlos', 'TORRES LOZANO', 'docente', 'Docente Reg. DPW', 'Ing.', 'Modelamiento de Base de Datos', 1, 'jctorreslozano@gmail.com', NULL, 21, TRUE),
('20000003', 'Kevin Vlaes', 'BANDO GÓMEZ', 'docente', 'Docente Reg. DPW', 'Tec.', 'Comportamiento Ético', 1, 'Kev_vls@hotmail.com', NULL, 22, TRUE),
('20000004', 'Aníbal', 'YUCRA CURO', 'docente', 'Docente Reg. DPW', 'Ing.', 'Programación Orientada a Objetos / Programación de Soluciones Web / Plataforma de Servicios Web', 1, NULL, NULL, 23, TRUE),
('20000005', 'Cristhian', 'ALEGRÍA ÑACCHA', 'docente', 'Docente Reg. DPW', 'Ing.', 'Aplicaciones Sistematizadas / Interpretación y Producción de Textos / Ofimática / Inglés / Administración de Servidores Web', 1, NULL, NULL, 24, TRUE),
('20000006', 'Jenry E.', 'PARIONA AROTINCO', 'docente', 'Docente Reg. DPW', 'Ing.', 'Desarrollo de Entornos Web / Seguridad en Aplicaciones Web / Ilustración y Gráfica Digital', 1, NULL, NULL, 25, TRUE),
('20000007', 'Jorge Luis', 'JARA DÍAZ', 'docente', 'Docente Reg. DPW', 'Ing.', 'Metodología de Desarrollo de Software / Arquitectura de Servidores Web / Comercio Electrónico', 1, NULL, NULL, 26, TRUE),

-- Plana Docente: Enfermería Técnica (id_programa = 2)
('20000008', 'Ismael', 'LIRA HUAMÁN', 'docente', 'Docente Reg. ET', 'Lic.', 'Anatomía y Fisiología Humana', 2, 'lirahuamismael@gmail.com', NULL, 30, TRUE),
('20000009', 'Constancia', 'QUIQUIN CONGA', 'docente', 'Docente Reg. ET', 'Lic.', 'Epidemiología / Atención en Urgencias y Emergencias / Bioestadística en Salud / Atención al Paciente en Estado Crítico', 2, NULL, NULL, 31, TRUE),
('20000010', 'Ketty Shirly', 'CÁRDENAS PÉREZ', 'docente', 'Docente Reg. ET', 'Lic.', 'Salud en Desastres Naturales / Dietas y Nutrición / Atención en Salud Mental / Solución de Problemas o Innovación', 2, NULL, NULL, 32, TRUE),
('20000011', 'Ida René', 'HUAMÁN BARZOLA', 'docente', 'Docente Reg. ET', 'Lic.', 'Prevención en Salud Pública / Fundamentos de Bioseguridad / Procedimientos Invasivos y No Invasivos', 2, NULL, NULL, 33, TRUE),

-- Plana Docente: Mecatrónica Automotriz (id_programa = 3)
('20000012', 'Juan Renán', 'LUDEÑA ARANDA', 'docente', 'Docente Reg. MA', 'Lic.', 'Motores Otto / Sistema de Implementos y Confort', 3, NULL, NULL, 40, TRUE),
('20000013', 'Daniel', 'PALOMINO GONZALES', 'docente', 'Docente Reg. MA', 'Tec.', 'Mantenimiento Automotriz / Sistema de Encendido Automotriz / Inyección Electrónica Otto', 3, NULL, NULL, 41, TRUE),
('20000014', 'José Luis', 'VÍLCHEZ MOLINA', 'docente', 'Docente Reg. MA', 'Tec.', 'Mecánica de Taller Automotriz / Seguridad Laboral / Sistema de Carga y Arranque / Cálculos Aplicados al MCI', 3, NULL, NULL, 42, TRUE),
('20000015', 'Remigio', 'RONDINEL OCHANTE', 'docente', 'Docente Reg. MA', 'Tec.', 'Sistema de Luces / Comunicación Oral', 3, NULL, NULL, 43, TRUE),

-- Plana Docente: Industrias de Alimentos y Bebidas (id_programa = 4)
('20000016', 'Ernesto', 'ANDÍA OVALLE', 'docente', 'Docente Reg. IAB', 'Ing.', 'Acondicionamiento de Materias Primas / Proceso para Mezclado y Homogenizado', 4, 'andiaernesto@gmail.com', NULL, 50, TRUE),
('20000017', 'Wilmer', 'VENTURA CEPIDA', 'docente', 'Docente Reg. IAB', 'Ing.', 'Selección y Clasificación de Materias Primas / Operación de Separación / Control de Parámetros', 4, NULL, NULL, 51, TRUE),
('20000018', 'Eduardo Teodomiro', 'SANTA CRUZ', 'docente', 'Docente Reg. IAB', 'Ing.', 'Bioquímica de los Alimentos / Análisis de Alimentos / Calibración de Equipos de Medida', 4, NULL, NULL, 52, TRUE),
('20000019', 'Leoncio', 'MALLQUI ELME', 'docente', 'Docente Reg. IAB', 'Ing.', 'Interpretación y Producción de Textos / Ofimática / Control de Calidad / Inspección y Muestreo', 4, NULL, NULL, 53, TRUE),
('20000020', 'Nancy Beatriz', 'RODRÍGUEZ LAOS', 'docente', 'Docente Reg. IAB', 'Ing.', 'Higiene en la Industria Alimentaria / Comportamiento Ético / Innovación Tecnológica', 4, 'nayito.rodriguez@gmail.com', NULL, 54, TRUE),

-- Plana Docente: Producción Agropecuaria (id_programa = 5)
('20000021', 'René Ángel', 'ALEJANDRO SALAZAR', 'docente', 'Docente Reg. PA', 'Ing.', 'Producción de Pastos y Forrajes / Plan de Explotación Agropecuaria', 5, 'isthreal@hotmail.com', NULL, 60, TRUE),
('20000022', 'Eder', 'QUISIRUCO GUTIÉRREZ', 'docente', 'Docente Reg. PA', 'Ing.', 'Producción de Cuyes y Conejos / Horticultura / Procesamiento Primario Agrícola y Pecuario', 5, NULL, NULL, 61, TRUE),
('20000023', 'Mérida Luz', 'ANTEZANA CÉSAR', 'docente', 'Docente Reg. PA', 'Ing.', 'Raíces y Tuberosas / Manejo Integrado de Plagas / Fruticultura / Manejo Poscosecha / Marketing', 5, NULL, NULL, 62, TRUE),
('20000024', 'Roxana Silvia', 'VIVANCO ACOSTA', 'docente', 'Docente Reg. PA', 'Ing.', 'Formulación de Raciones / Producción de Vacunos y Porcinos / Control de Enfermedades / Solución de Problemas', 5, NULL, NULL, 63, TRUE);

-- Documentos de Transparencia reales
INSERT IGNORE INTO documentos_transparencia (categoria, titulo, codigo_documento, anio, descripcion, archivo_url, fecha_publicacion, visible) VALUES
('documento_gestion', 'Proyecto Educativo Institucional (PEI)', 'PEI-HUANTA', 2025, 'Documento de planificación estratégica institucional de mediano y largo plazo.', 'https://iestphuanta.edu.pe/wp-content/uploads/2025/09/MV1-PEI-Huanta-1.pdf', '2025-09-01', TRUE),
('documento_gestion', 'Reglamento Interno (RI)', 'RI-HUANTA', 2025, 'Norma interna que establece los deberes, derechos y régimen académico y administrativo.', 'https://drive.google.com/file/d/196KksCmwPt0Jl9cS1eqQOfwRKcmP6qV-/view?usp=sharing', '2025-09-01', TRUE),
('documento_gestion', 'Manual de Procesos Académicos (MPA)', 'MPA-HUANTA', 2025, 'Procedimientos de admisión, matrícula, evaluación, titulación y convalidación.', 'https://drive.google.com/file/d/1ZsvlBSIOzngxgaiy00jMXnTxTCMcSNBP/view?usp=sharing', '2025-09-01', TRUE),
('documento_gestion', 'Manual de Perfil de Puestos (MPP)', 'MPP-HUANTA', 2025, 'Descripción de perfiles, funciones y requisitos de los puestos institucionales.', 'https://iestphuanta.edu.pe/wp-content/uploads/2025/09/MV4-MPP-Huanta-2.pdf', '2025-09-01', TRUE),
('documento_gestion', 'Plan Anual de Trabajo (PAT)', 'PAT-HUANTA', 2025, 'Programación anual de actividades académicas, administrativas e institucionales.', 'https://docs.google.com/document/d/1bHx-Qp3ayb072xUBykghSODMPbNiu2Mt/edit', '2025-09-01', TRUE),
('licenciamiento', 'Resolución Ministerial de Licenciamiento', 'RM-371-2025-MINEDU', 2025, 'Resolución que otorga el licenciamiento institucional del IESTP Público "Huanta" y sus cinco programas de estudios.', 'https://iestphuanta.edu.pe/wp-content/uploads/2025/10/2025082292133RMN3712025MINEDU-1.pdf', '2025-10-01', TRUE),
('normativa', 'Texto Único de Procedimientos Administrativos (TUPA)', 'TUPA-2025', 2025, 'Documento oficial que detalla los requisitos, costos y plazos de los trámites institucionales.', 'https://iestphuanta.edu.pe/wp-content/uploads/2025/04/TUPA.pdf', '2025-04-01', TRUE);

-- Estadísticas institucionales reales (Ingresantes, Matriculados, Egresados)
DELETE FROM estadisticas_institucionales;
INSERT INTO estadisticas_institucionales (anio, indicador, id_programa, cantidad, fuente) VALUES
-- INGRESANTES 2025
(2025, 'ingresantes', 1, 30, 'Secretaría Académica'),
(2025, 'ingresantes', 2, 30, 'Secretaría Académica'),
(2025, 'ingresantes', 4, 23, 'Secretaría Académica'),
(2025, 'ingresantes', 3, 24, 'Secretaría Académica'),
(2025, 'ingresantes', 5, 30, 'Secretaría Académica'),
-- INGRESANTES 2024
(2024, 'ingresantes', 1, 30, 'Secretaría Académica'),
(2024, 'ingresantes', 2, 30, 'Secretaría Académica'),
(2024, 'ingresantes', 4, 30, 'Secretaría Académica'),
(2024, 'ingresantes', 3, 30, 'Secretaría Académica'),
(2024, 'ingresantes', 5, 30, 'Secretaría Académica'),
-- INGRESANTES 2023
(2023, 'ingresantes', 1, 40, 'Secretaría Académica'),
(2023, 'ingresantes', 2, 40, 'Secretaría Académica'),
(2023, 'ingresantes', 4, 40, 'Secretaría Académica'),
(2023, 'ingresantes', 3, 40, 'Secretaría Académica'),
(2023, 'ingresantes', 5, 40, 'Secretaría Académica'),
-- INGRESANTES 2022
(2022, 'ingresantes', 1, 40, 'Secretaría Académica'),
(2022, 'ingresantes', 2, 36, 'Secretaría Académica'),
(2022, 'ingresantes', 4, 22, 'Secretaría Académica'),
(2022, 'ingresantes', 3, 37, 'Secretaría Académica'),
(2022, 'ingresantes', 5, 30, 'Secretaría Académica'),

-- MATRICULADOS 2025
(2025, 'matriculados', 1, 76, 'Secretaría Académica'),
(2025, 'matriculados', 2, 93, 'Secretaría Académica'),
(2025, 'matriculados', 4, 57, 'Secretaría Académica'),
(2025, 'matriculados', 3, 76, 'Secretaría Académica'),
(2025, 'matriculados', 5, 82, 'Secretaría Académica'),
-- MATRICULADOS 2024
(2024, 'matriculados', 1, 78, 'Secretaría Académica'),
(2024, 'matriculados', 2, 93, 'Secretaría Académica'),
(2024, 'matriculados', 4, 55, 'Secretaría Académica'),
(2024, 'matriculados', 3, 87, 'Secretaría Académica'),
(2024, 'matriculados', 5, 79, 'Secretaría Académica'),
-- MATRICULADOS 2023
(2023, 'matriculados', 1, 79, 'Secretaría Académica'),
(2023, 'matriculados', 2, 93, 'Secretaría Académica'),
(2023, 'matriculados', 4, 47, 'Secretaría Académica'),
(2023, 'matriculados', 3, 86, 'Secretaría Académica'),
(2023, 'matriculados', 5, 86, 'Secretaría Académica'),
-- MATRICULADOS 2022
(2022, 'matriculados', 1, 74, 'Secretaría Académica'),
(2022, 'matriculados', 2, 92, 'Secretaría Académica'),
(2022, 'matriculados', 4, 37, 'Secretaría Académica'),
(2022, 'matriculados', 3, 62, 'Secretaría Académica'),
(2022, 'matriculados', 5, 65, 'Secretaría Académica'),

-- EGRESADOS 2024
(2024, 'egresados', 1, 21, 'Secretaría Académica'),
(2024, 'egresados', 2, 24, 'Secretaría Académica'),
(2024, 'egresados', 4, 11, 'Secretaría Académica'),
(2024, 'egresados', 3, 25, 'Secretaría Académica'),
(2024, 'egresados', 5, 17, 'Secretaría Académica'),
-- EGRESADOS 2023
(2023, 'egresados', 1, 15, 'Secretaría Académica'),
(2023, 'egresados', 2, 28, 'Secretaría Académica'),
(2023, 'egresados', 4, 7, 'Secretaría Académica'),
(2023, 'egresados', 3, 19, 'Secretaría Académica'),
(2023, 'egresados', 5, 28, 'Secretaría Académica'),
-- EGRESADOS 2022
(2022, 'egresados', 1, 17, 'Secretaría Académica'),
(2022, 'egresados', 2, 28, 'Secretaría Académica'),
(2022, 'egresados', 4, 6, 'Secretaría Académica'),
(2022, 'egresados', 3, 15, 'Secretaría Académica'),
(2022, 'egresados', 5, 12, 'Secretaría Académica');

-- Noticias y acontecimientos reales
INSERT IGNORE INTO noticias_eventos (titulo, slug, categoria, resumen, contenido, imagen_portada_url, fecha_publicacion, fecha_evento, destacado, estado) VALUES
('CONVOCATORIA SUPLENCIA HUANTA', 'convocatoria-suplencia-huanta', 'comunicado', 'Convocatoria pública para cubrir plaza por suplencia en el IESTP Público Huanta.', '<p>El Instituto de Educación Superior Público "Huanta" convoca al proceso de selección por suplencia para cubrir plaza administrativa/secretarial conforme a la normativa vigente.</p><p>Los postulantes deberán presentar su expediente en Mesa de Partes institucional en el horario establecido.</p>', 'assets/images/noticia-1.png', '2026-10-12 17:55:42', '2026-10-12', TRUE, 'publicado'),
('CONVOCATORIA PARA LA ENCARGATURA DE PUESTO O FUNCIONES DE GESTIÓN PEDAGÓGICA', 'convocatoria-encargatura-gestion-pedagogica', 'comunicado', 'El Comité de Evaluación convoca al proceso de encargatura de puestos o funciones de gestión pedagógica para el año académico 2027.', '<p>El Comité de Evaluación del Proceso de Encargatura de Cargos de Gestión Pedagógica para el Año Académico 2027, en el Instituto de Educación Superior Público “Huanta” en el marco de lo dispuesto mediante Resolución Viceministerial Nº 085-2025-MINEDU, CONVOCA al proceso de encargatura, de puesto o de funciones, de gestores pedagógicos:</p><ul><li>1.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2026/09/Doc001-CRONOG.DEL-PROCESO-DE-ENCARGATURA-DE-PUESTOS-DE-GP-PARA-EL-ANO-2027-1.pdf" target="_blank">Convocatoria y Cronograma</a></li><li>2.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2025/09/DECLARACION-JURADA-1.pdf" target="_blank">Declaración Jurada</a></li><li>3.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2026/09/Doc-005-DECLARACION-JURADA-DE-PARENTESCO-Y-NEPOTISMO.pdf" target="_blank">Declaración Jurada de Parentesco y Nepotismo</a></li><li>4.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2025/09/ficha-del-postulante_-PG-1.pdf" target="_blank">Ficha del Postulante</a></li><li>5.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2026/09/Doc-004-RVM-N°-085-2025-minedu.pdf" target="_blank">RVM Nº 085-2025-MINEDU</a></li><li>6.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2026/09/Resultados-Preliminares.pdf" target="_blank">Resultados Preliminares</a></li><li>7.- <a href="https://iestphuanta.edu.pe/wp-content/uploads/2026/10/RESULTADO-FINAL-DE-PROCESO-DE-ENCARGATURA-2027.pdf" target="_blank">Resultado Final de Proceso de Encargatura 2027</a></li></ul>', 'assets/images/noticia-2.jpg', '2026-09-15 11:06:04', '2026-09-15', TRUE, 'publicado'),
('CONVOCATORIA PARA EL CONCURSO PÚBLICO', 'convocatoria-concurso-publico', 'noticia', 'Convocatoria docente – Etapa de Invitación 2026 para Docente de Empleabilidad.', '<p>El Instituto de Educación Superior Público “Huanta” informa al público en general que, habiendo quedado desierta la plaza de Docente de Empleabilidad, se invita a profesionales que cumplan con los requisitos a participar en el proceso de contratación para el periodo 2026.</p><ul><li><strong>Plaza disponible:</strong> Docente de Empleabilidad (40 horas, S/ 3,374.00)</li><li><strong>Requisitos principales:</strong> Título de Contador Público Colegiado y mínimo 3 años de experiencia docente en educación superior.</li><li><strong>Presentación de CV:</strong> Mesa de Partes del IESP “Huanta”, Jr. Córdova N.° 650 – Huanta.</li><li><strong>Consultas:</strong> 999 600 770</li></ul>', 'assets/images/noticia-3.jpg', '2026-08-12 18:00:33', '2026-08-12', TRUE, 'publicado'),
('RESULTADOS ADMISIÓN 2026 MODALIDAD ORDINARIO', 'resultados-admision-2026-modalidad-ordinario', 'noticia', 'Ya se encuentran disponibles los resultados del Examen de Admisión 2026 – Modalidad Ordinario.', '<p>Ya se encuentran disponibles los resultados del Examen de Admisión 2026. Los postulantes pueden consultar su condición ingresando a la plataforma oficial de la institución.</p><p>Felicitaciones a los ingresantes. Inicio de clases: 6 de abril, sin uniforme.</p>', 'assets/images/noticia-4.jpg', '2026-04-05 14:17:14', '2026-04-05', TRUE, 'publicado'),
('Ceremonia Institucional y Actividades Académicas IESTP Huanta', 'acontecimiento-institucional-1', 'acontecimiento', 'Celebración de eventos académicos e institucionales con participación de la comunidad educativa.', '<p>Mostramos los eventos más importantes y significativos, organizados con dedicación y entusiasmo para inspirar a nuestra comunidad académica y profesional.</p>', 'assets/images/gallery-1.jpg', '2026-03-10 10:00:00', '2026-03-10', FALSE, 'publicado'),
('Feria Tecnológica y Proyectos de Innovación', 'acontecimiento-institucional-2', 'acontecimiento', 'Exposición de proyectos aplicados desarrollados por los cinco programas de estudios.', '<p>Estudiantes de los cinco programas de estudios presentaron soluciones tecnológicas, agropecuarias, alimentarias, automotrices y de salud ante la comunidad huantina.</p>', 'assets/images/gallery-2.jpg', '2026-03-05 10:00:00', '2026-03-05', FALSE, 'publicado'),
('Jornadas de Integración y Prácticas en Laboratorios', 'acontecimiento-institucional-3', 'acontecimiento', 'Actividades formativas en situaciones reales de trabajo y talleres especializados.', '<p>Fortaleciendo las competencias prácticas en nuestros laboratorios equipados y en convenio con empresas e instituciones de la región.</p>', 'assets/images/gallery-3.jpg', '2026-02-25 10:00:00', '2026-02-25', FALSE, 'publicado');
