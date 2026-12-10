<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProgramaModel;
use App\Models\PersonalModel;

class ProgramaController extends Controller
{
    public function show(string $slug): void
    {
        $programaModel = new ProgramaModel();
        $personalModel = new PersonalModel();

        $programa = $programaModel->findBySlug($slug);
        if (!$programa) {
            http_response_code(404);
            $this->view(
                'errors/404',
                [],
                'Programa no encontrado',
                [['label' => 'Home', 'url' => url('')], ['label' => '404', 'url' => null]]
            );
            return;
        }

        $modulos = $programaModel->getModulos((int)$programa['id_programa']);
        $laboratorios = $programaModel->getLaboratorios((int)$programa['id_programa']);
        $docentes = $personalModel->getDocentesPorPrograma((int)$programa['id_programa']);
        $detalle = $this->getDetalleCurricular($programa['codigo']);

        $this->view(
            'programas/show',
            [
                'programa' => $programa,
                'modulos' => $modulos,
                'laboratorios' => $laboratorios,
                'docentes' => $docentes,
                'detalle' => $detalle,
            ],
            $programa['nombre'],
            [
                ['label' => 'Home', 'url' => url('')],
                ['label' => 'Programas de estudios', 'url' => null],
                ['label' => $programa['nombre'], 'url' => null],
            ]
        );
    }

    private function getDetalleCurricular(string $codigo): array
    {
        $catalog = [
            'DPW' => [
                'icono_img' => 'assets/images/dpw-icon.png',
                'banner_img' => 'assets/images/dpw-banner.jpg',
                'intro_2' => 'En el Instituto de Educación Superior Huanta, el Programa de Estudios de Diseño y Programación Web se dedica a capacitar a los estudiantes para convertirse en expertos en la creación de experiencias digitales innovadoras. Durante los 3 años de formación, los estudiantes aprenden a diseñar interfaces atractivas y funcionales, y a desarrollar aplicaciones web interactivas y responsivas.',
                'perfil' => 'El Profesional Técnico de Diseño y Programación Web cuenta con habilidades para diseñar y desarrollar proyectos Web en medios digitales y multimedia. Propone soluciones creativas e innovadoras que responden a las necesidades y requerimientos del cliente y a las exigencias del mercado laboral, aplicando estándares de seguridad y posicionamiento SEO.',
                'competencias' => [
                    'Desarrollar la construcción de programas de los sistemas de información, de acuerdo al diseño funcional, estándares internacionales de TI, buenas prácticas de programación y políticas de seguridad.',
                    'Desarrollar las pruebas integrales de los sistemas de información y servicios de TI en la fase de implantación.',
                    'Diseñar la presentación, animación, organización y navegación de los contenidos y servicios web, de acuerdo a las demandas del negocio, usabilidad y experiencia del usuario.',
                ],
                'campos' => [
                    'Municipalidades: Área de estadística e informática, Área de imagen institucional.',
                    'UGEL y Red de Salud: Área de informática y sistemas de información.',
                    'Análisis funcional, Diseño de plataformas web, Implementación y mantenimiento de plataformas web.',
                    'Programación de aplicaciones web, móviles y bases de datos, Seguridad web, Marketing digital y Diseño gráfico.',
                ],
                'horario_pdf' => 'https://iestphuanta.edu.pe/wp-content/uploads/2025/05/Horario-DPW-2025-I.pdf',
                'plan' => [
                    'Semestre I' => [
                        ['Fundamentos de programación', 4, 96],
                        ['Redes e internet', 3, 80],
                        ['Análisis y diseño de sistemas', 4, 96],
                        ['Introducción de base de datos', 3, 64],
                        ['Arquitectura de computadoras', 2, 48],
                        ['Comunicación oral', 2, 48],
                        ['Aplicaciones en internet', 2, 48],
                    ],
                    'Semestre II' => [
                        ['Ofimática', 2, 48],
                        ['Interpretación y producción de textos', 2, 48],
                        ['Metodología de desarrollo de software', 3, 80],
                        ['Programación orientada a objetos', 3, 96],
                        ['Arquitectura de servidores web', 3, 80],
                        ['Aplicaciones sistematizadas', 2, 48],
                        ['Taller de base de datos', 3, 80],
                    ],
                    'Semestre III' => [
                        ['Administración de base de datos', 5, 128],
                        ['Programación de aplicaciones web', 5, 128],
                        ['Diseño de interfaces web', 5, 128],
                        ['Pruebas de software', 2, 48],
                        ['Inglés para la comunicación oral', 2, 48],
                    ],
                    'Semestre IV' => [
                        ['Desarrollo de entornos web', 4, 112],
                        ['Programación de soluciones web', 5, 128],
                        ['Proyectos de software', 3, 64],
                        ['Seguridad en aplicaciones web', 2, 48],
                        ['Comprensión y redacción en inglés', 2, 48],
                        ['Comportamiento ético', 3, 80],
                    ],
                    'Semestre V' => [
                        ['Programación de aplicaciones móviles', 5, 128],
                        ['Marketing digital', 3, 64],
                        ['Diseño de soluciones web', 3, 64],
                        ['Gestión y administración de sitios web', 2, 48],
                        ['Diagramación digital', 3, 80],
                        ['Solución de problemas', 2, 48],
                        ['Oportunidades de negocios', 2, 48],
                    ],
                    'Semestre VI' => [
                        ['Plataforma de servicios web', 3, 80],
                        ['Ilustración y gráfica digital', 5, 128],
                        ['Administración de servidores web', 4, 96],
                        ['Comercio electrónico', 5, 128],
                        ['Plan de negocios', 2, 48],
                    ],
                ],
                'testimonios_programa' => [
                    ['nombre' => 'Bruno Perez', 'texto' => 'Estudiar Diseño y Programación Web en el IESTP Huanta me permitió dominar el desarrollo de aplicaciones y trabajar con proyectos reales desde el primer año.'],
                    ['nombre' => 'Roy Lamilla', 'texto' => 'Los laboratorios de cómputo y la orientación constante de nuestros docentes fueron fundamentales para mi formación técnica.'],
                    ['nombre' => 'Denilson Atopillo', 'texto' => 'La malla curricular está actualizada con las herramientas del mercado laboral tecnológico.'],
                ],
            ],
            'ET' => [
                'icono_img' => 'assets/images/et-icon.png',
                'banner_img' => 'assets/images/et-banner.jpg',
                'intro_2' => 'En el Instituto de Educación Superior Huanta, el Programa de Estudios de Enfermería Técnica se enfoca en preparar a los estudiantes para enfrentar los desafíos del sector salud con competencia y empatía. A lo largo de los 3 años de formación, adquieren conocimientos sólidos y prácticas clínicas supervisadas en instituciones de salud.',
                'perfil' => 'Profesional técnico de nivel superior, capacitado para implementar los cuidados de enfermería centrados en la persona, brindando atención integral a la persona, familia y comunidad en los diferentes niveles de atención y prevención a lo largo de su ciclo vital.',
                'competencias' => [
                    'Realizar actividades de promoción de la salud con enfoque intercultural, de acuerdo con la situación local de salud y normativa vigente.',
                    'Realizar actividades de prevención en salud individual y colectiva aplicando el enfoque intercultural.',
                    'Asistir en la atención de las necesidades básicas de la salud de la persona por etapas de vida según el nivel de atención.',
                ],
                'campos' => [
                    'Área de ejecución de procedimientos básicos de enfermería y tópico/triaje.',
                    'Área de promoción y prevención de la salud en hospitales, postas y centros de salud.',
                    'Área de protección, recuperación y rehabilitación del individuo, familia y comunidad.',
                    'Centros farmacéuticos, boticas, fisioterapia, rehabilitación y cuidados del adulto mayor.',
                ],
                'horario_pdf' => 'https://iestphuanta.edu.pe/wp-content/uploads/2025/04/HORARIO-DE-ENFERMERIA-TECNICA-1.pdf',
                'plan' => [
                    'Semestre I' => [
                        ['Salud comunitaria', 3, 80],
                        ['Promoción de la salud', 5, 128],
                        ['Educación para la salud', 2, 48],
                        ['Asistencia en inmunizaciones', 3, 80],
                        ['Seguridad y salud en el trabajo', 2, 48],
                        ['Comunicación oral', 2, 48],
                        ['Aplicaciones en internet', 2, 48],
                    ],
                    'Semestre II' => [
                        ['Epidemiología', 2, 48],
                        ['Salud en desastres naturales', 2, 48],
                        ['Prevención en salud pública', 5, 128],
                        ['Anatomía y fisiología humana', 4, 112],
                        ['Fundamentos de bioseguridad', 2, 48],
                        ['Interpretación y producción de textos', 2, 48],
                        ['Ofimática', 2, 48],
                    ],
                    'Semestre III' => [
                        ['Asistencia básica hospitalaria', 5, 144],
                        ['Administración de medicamentos', 4, 112],
                        ['Documentación en salud', 2, 48],
                        ['Microbiología y muestras biológicas', 3, 80],
                        ['Inglés para la comunicación oral', 2, 48],
                        ['Comunicación efectiva en Quechua', 2, 48],
                    ],
                    'Semestre IV' => [
                        ['Atención en urgencias y emergencias', 4, 112],
                        ['Procedimientos invasivos y no invasivos', 5, 144],
                        ['Bioestadística en salud', 2, 48],
                        ['Dietas y nutrición', 3, 80],
                        ['Comprensión y redacción en inglés', 2, 48],
                        ['Medio ambiente y desarrollo sostenible', 2, 48],
                    ],
                    'Semestre V' => [
                        ['Salud materno neonatal', 4, 96],
                        ['Atención del niño y adolescente', 4, 96],
                        ['Atención al usuario quirúrgico', 4, 96],
                        ['Atención del adulto y adulto mayor', 4, 96],
                        ['Técnicas de resolución de conflictos', 2, 48],
                        ['Comportamiento ético', 2, 48],
                    ],
                    'Semestre VI' => [
                        ['Medicina alternativa', 3, 80],
                        ['Fisioterapia y rehabilitación', 4, 112],
                        ['Salud mental', 4, 96],
                        ['Atención del paciente en estado crítico', 4, 96],
                        ['Innovación tecnológica', 2, 48],
                        ['Plan de negocios', 2, 48],
                    ],
                ],
                'testimonios_programa' => [
                    ['nombre' => 'Lucía Fernández', 'texto' => 'Las prácticas clínicas supervisadas nos preparan con vocación de servicio y dominio técnico para atender a la comunidad.'],
                    ['nombre' => 'Maribel Oré', 'texto' => 'El enfoque intercultural y la enseñanza en Quechua son una fortaleza enorme para trabajar en Ayacucho.'],
                    ['nombre' => 'Liz Cochachi', 'texto' => 'Los laboratorios de simulación clínica nos permiten afianzar cada procedimiento antes de ir a hospitales.'],
                ],
            ],
            'MA' => [
                'icono_img' => 'assets/images/ma-icon.png',
                'banner_img' => 'assets/images/ma-banner.jpg',
                'intro_2' => 'En el Instituto de Educación Superior Huanta, el Programa de Estudios de Mecatrónica Automotriz capacita a los estudiantes para convertirse en expertos en la intersección de la mecánica y la electrónica aplicada a vehículos de última tecnología.',
                'perfil' => 'El Profesional Técnico de Mecatrónica Automotriz está en la capacidad de realizar el diagnóstico, mantenimiento y reparación de los diferentes mecanismos y sistemas del vehículo automotor según especificaciones técnicas del fabricante.',
                'competencias' => [
                    'Ejecutar el mantenimiento preventivo de los vehículos automotores de acuerdo con el kilometraje y plan de mantenimiento.',
                    'Restablecer la funcionalidad del motor de combustión interna Otto y Diésel con asistencia electrónica.',
                    'Restablecer la estabilidad, maniobrabilidad, sistema de frenos, transmisión de potencia y sistema eléctrico/electrónico automotriz.',
                ],
                'campos' => [
                    'Mantenimiento de vehículos livianos y pesados en talleres y concesionarios.',
                    'Diagnóstico y reparación de sistemas eléctricos, electrónicos, CAN BUS e inyección electrónica.',
                    'Conversión y mantenimiento de motores a gas vehicular (GNV y GLP).',
                    'Asesoría técnica pre y post venta e innovación en el sector automotriz.',
                ],
                'horario_pdf' => 'https://iestphuanta.edu.pe/wp-content/uploads/2025/04/HORARIO-MECATRONICA-AUTOMOTRIZ-2025-I.pdf',
                'plan' => [
                    'Semestre I' => [
                        ['Mantenimiento automotriz', 3, 64],
                        ['Mecánica de taller y metrología automotriz', 4, 96],
                        ['Mantenimiento preventivo de suspensión, dirección y frenos', 3, 80],
                        ['Mantenimiento preventivo del sistema eléctrico', 4, 96],
                        ['Seguridad laboral', 2, 48],
                        ['Comunicación oral', 2, 48],
                        ['Aplicaciones en internet', 2, 48],
                    ],
                    'Semestre II' => [
                        ['Dibujo mecánico CAD automotriz', 2, 48],
                        ['Hidráulica y neumática', 3, 64],
                        ['Cálculos aplicados a suspensión, dirección y frenos', 2, 48],
                        ['Suspensión y dirección con asistencia electrónica', 5, 128],
                        ['Sistema de frenos con asistencia electrónica', 4, 96],
                        ['Interpretación y producción de textos', 2, 48],
                        ['Ofimática', 2, 48],
                    ],
                    'Semestre III' => [
                        ['Sistemas de Luces', 4, 96],
                        ['Sistema de carga y arranque', 4, 96],
                        ['Sistema de encendido con asistencia electrónica', 4, 96],
                        ['Sistema de implementos, seguridad y confort', 2, 48],
                        ['Dibujo eléctrico y electrónico automotriz', 2, 48],
                        ['Comportamiento ético', 2, 48],
                        ['Inglés para la comunicación oral', 2, 48],
                    ],
                    'Semestre IV' => [
                        ['Sistema de transmisión automática y transferencia', 5, 128],
                        ['Mecanismo diferencial', 5, 128],
                        ['Mecanismo de embrague y caja manual', 5, 128],
                        ['Comprensión y redacción en inglés', 2, 48],
                        ['Estrategias para la solución de problemas', 2, 48],
                    ],
                    'Semestre V' => [
                        ['Motores de combustión interna Otto', 5, 128],
                        ['Inyección electrónica Otto', 5, 128],
                        ['Sistema CAN BUS y unidades de control electrónico', 3, 80],
                        ['Cálculos aplicados al motor de combustión interno', 2, 48],
                        ['Oportunidades de negocio', 2, 48],
                        ['Fundamentos de innovación tecnológica', 2, 48],
                    ],
                    'Semestre VI' => [
                        ['Motores de combustión interna Diésel con asistencia electrónica', 4, 112],
                        ['Sistema de inyección Diésel con gestión electrónica', 4, 96],
                        ['Afinamiento electrónico de MCI', 3, 64],
                        ['Conversión a combustibles alternos a gas GLP y GNV', 4, 112],
                        ['Plan de negocios', 1, 32],
                        ['Proyecto de innovación tecnológica', 3, 64],
                    ],
                ],
                'testimonios_programa' => [
                    ['nombre' => 'Hans Torres Guerra', 'texto' => 'El taller de Mecatrónica Automotriz cuenta con motores y escáneres que facilitan el aprendizaje práctico.'],
                    ['nombre' => 'José Luis Muñoz Gutiérrez', 'texto' => 'Salimos preparados para diagnosticar fallas electrónicas complejas y emprender nuestro propio taller.'],
                    ['nombre' => 'Fredy Paucar Luján', 'texto' => 'Agradezco la exigencia técnica de los docentes en cada módulo profesional.'],
                ],
            ],
            'IAB' => [
                'icono_img' => 'assets/images/logo-mobile.png',
                'banner_img' => 'assets/images/gallery-1.jpg',
                'intro_2' => 'El Programa de Estudios de Industrias de Alimentos y Bebidas del IESTP Huanta forma profesionales técnicos capacitados en la transformación industrial, control de calidad, inocuidad alimentaria, biotecnología y envasado de productos agroindustriales de la región.',
                'perfil' => 'El Profesional Técnico en Industrias de Alimentos y Bebidas gestiona y ejecuta procesos de recepción, acondicionamiento, procesamiento térmico, biotecnológico y aseguramiento de la calidad e inocuidad en plantas procesadoras de alimentos.',
                'competencias' => [
                    'Recepcionar, seleccionar, clasificar y acondicionar materias primas e insumos cumpliendo Buenas Prácticas de Manufactura (BPM).',
                    'Ejecutar operaciones de tratamiento térmico, deshidratación, separación y biotecnología alimentaria.',
                    'Aplicar sistemas de aseguramiento de la calidad, análisis fisicoquímico y microbiológico de alimentos.',
                ],
                'campos' => [
                    'Plantas procesadoras de lácteos, néctares, bebidas, panificación, frutas y derivados agroindustriales.',
                    'Laboratorios de control de calidad e inocuidad alimentaria.',
                    'Emprendimientos agroindustriales propios y gestión de mipymes alimentarias.',
                ],
                'horario_pdf' => null,
                'plan' => [
                    'Módulo 1 (I - II)' => [
                        ['Acondicionamiento de materias primas e insumos', 4, 96],
                        ['Selección y clasificación de materias primas', 4, 96],
                        ['Proceso para mezclado y homogenizado', 4, 96],
                        ['Bioquímica de los alimentos', 3, 80],
                        ['Higiene en la industria alimentaria', 3, 64],
                    ],
                    'Módulo 2 (III - IV)' => [
                        ['Tratamiento térmico de alimentos', 4, 112],
                        ['Operaciones de eliminación de agua y separación', 4, 112],
                        ['Control de parámetros del proceso productivo', 4, 96],
                        ['Análisis de alimentos y calibración de equipos', 4, 96],
                    ],
                    'Módulo 3 - 4 (V - VI)' => [
                        ['Biotecnología aplicada a alimentos', 4, 96],
                        ['Envasado, empaque y conservación', 4, 96],
                        ['Control de calidad de materia prima e insumos', 4, 96],
                        ['Inspección, muestreo y aseguramiento de inocuidad', 4, 96],
                    ],
                ],
                'testimonios_programa' => [
                    ['nombre' => 'Egresados IAB', 'texto' => 'Nuestros talleres de procesamiento permiten elaborar derivados lácteos, panificación y conservas con estándares de calidad.'],
                ],
            ],
            'PA' => [
                'icono_img' => 'assets/images/logo-mobile.png',
                'banner_img' => 'assets/images/gallery-2.jpg',
                'intro_2' => 'El Programa de Estudios de Producción Agropecuaria forma profesionales técnicos especializados en el manejo tecnificado de cultivos, crianza pecuaria sostenible, sanidad animal y gestión de agronegocios adaptados al contexto altoandino y de valles interandinos.',
                'perfil' => 'El Profesional Técnico en Producción Agropecuaria supervisa la implementación de infraestructura productiva y ejecuta planes operativos agrícolas y pecuarios con buenas prácticas, sostenibilidad ambiental y enfoque empresarial.',
                'competencias' => [
                    'Preparar terrenos e implementar infraestructura productiva agrícola y pecuaria según plan de producción.',
                    'Supervisar y ejecutar procesos productivos agrícolas (raíces, tuberosas, frutales, hortalizas y pastos).',
                    'Ejecutar manejo pecuario tecnificado (vacunos, porcinos, cuyes), formulación de raciones y sanidad animal.',
                ],
                'campos' => [
                    'Empresas agrarias, establos lecheros, granjas tecnificadas y centros experimentales.',
                    'Proyectos de desarrollo rural, municipalidades, agencias agrarias y ONGs.',
                    'Gestión de emprendimientos propios de producción y comercialización agropecuaria.',
                ],
                'horario_pdf' => null,
                'plan' => [
                    'Módulo 1 (I - III)' => [
                        ['Producción de pastos y forrajes', 4, 96],
                        ['Horticultura y fruticultura', 4, 96],
                        ['Raíces y tuberosas', 4, 96],
                        ['Manejo integrado de plagas y enfermedades agrícolas', 4, 96],
                        ['Infraestructura y riego tecnificado', 3, 80],
                    ],
                    'Módulo 2 (IV - VI)' => [
                        ['Producción de cuyes y conejos', 4, 96],
                        ['Producción de vacunos y porcinos', 4, 112],
                        ['Formulación de raciones', 3, 80],
                        ['Control de enfermedades infecciosas y metabólicas', 4, 96],
                        ['Plan de explotación y marketing agropecuario', 4, 96],
                    ],
                ],
                'testimonios_programa' => [
                    ['nombre' => 'Egresados PA', 'texto' => 'Las prácticas en campo nos permiten aplicar tecnología agrícola y pecuaria directamente en beneficio de los productores de Huanta.'],
                ],
            ],
        ];

        return $catalog[$codigo] ?? $catalog['DPW'];
    }
}
