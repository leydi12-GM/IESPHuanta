<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\TransparenciaModel;
use App\Models\ProgramaModel;
use App\Models\ReclamacionModel;

class TransparenciaController extends Controller
{
    public function documentos(): void
    {
        $model = new TransparenciaModel();
        $this->view(
            'transparencia/documentos',
            ['documentos' => $model->getDocumentosPorCategoria('documento_gestion')],
            'Documentos de Gestión',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Documentos de Gestión', 'url' => null]]
        );
    }

    public function estadisticas(): void
    {
        $model = new TransparenciaModel();
        $this->view(
            'transparencia/estadisticas',
            [
                'ingresantes' => $this->agruparPorAnio($model->getEstadisticasPorIndicador('ingresantes')),
                'matriculados' => $this->agruparPorAnio($model->getEstadisticasPorIndicador('matriculados')),
                'egresados' => $this->agruparPorAnio($model->getEstadisticasPorIndicador('egresados')),
            ],
            'Estadísticas',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Estadísticas', 'url' => null]]
        );
    }

    private function agruparPorAnio(array $filas): array
    {
        $agrupado = [];
        foreach ($filas as $f) {
            $agrupado[$f['anio']][] = $f;
        }
        krsort($agrupado);
        return $agrupado;
    }

    public function inversiones(): void
    {
        $model = new TransparenciaModel();
        $this->view(
            'transparencia/inversiones',
            ['inversiones' => $model->getInversiones()],
            'Inversiones y Recursos Económicos',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Inversiones y Recursos Económicos', 'url' => null]]
        );
    }

    public function libroReclamaciones(): void
    {
        $programaModel = new ProgramaModel();
        $reclamacionModel = new ReclamacionModel();
        $consultaResultado = null;

        if ($this->isPost()) {
            $tipoDoc = $_POST['tipo_documento'] ?? 'DNI';
            $numDoc = trim($_POST['numero_documento'] ?? '');
            $nombres = trim($_POST['nombres_apellidos'] ?? '');
            $domicilio = trim($_POST['domicilio'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $esMenor = !empty($_POST['es_menor_edad']);
            $apoderado = trim($_POST['nombre_apoderado'] ?? '');
            $idPrograma = $_POST['id_programa'] ?? null;
            $tipoReg = $_POST['tipo_registro'] ?? 'reclamo';
            $servicio = trim($_POST['servicio_relacionado'] ?? '');
            $detalle = trim($_POST['detalle'] ?? '');
            $pedido = trim($_POST['pedido'] ?? '');

            if ($numDoc === '' || $nombres === '' || $domicilio === '' || $telefono === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $servicio === '' || $detalle === '' || $pedido === '') {
                set_flash('reclamo', 'error', 'Por favor complete todos los campos obligatorios del Libro de Reclamaciones.');
            } else {
                $codigo = $reclamacionModel->registrar([
                    'tipo_documento' => in_array($tipoDoc, ['DNI', 'CE', 'Pasaporte'], true) ? $tipoDoc : 'DNI',
                    'numero_documento' => $numDoc,
                    'nombres_apellidos' => $nombres,
                    'domicilio' => $domicilio,
                    'telefono' => $telefono,
                    'email' => $email,
                    'es_menor_edad' => $esMenor,
                    'nombre_apoderado' => $apoderado,
                    'id_programa' => $idPrograma,
                    'tipo_registro' => in_array($tipoReg, ['reclamo', 'queja'], true) ? $tipoReg : 'reclamo',
                    'servicio_relacionado' => $servicio,
                    'detalle' => $detalle,
                    'pedido' => $pedido,
                ]);
                set_flash('reclamo', 'success', 'Su registro ha sido guardado exitosamente con el código de hoja: ' . $codigo);
                $this->redirect('libro-de-reclamaciones?codigo=' . urlencode($codigo));
            }
        }

        if (!empty($_GET['codigo'])) {
            $consultaResultado = $reclamacionModel->buscarPorCodigo($_GET['codigo']);
        }

        $this->view(
            'transparencia/libro_reclamaciones',
            [
                'programas' => $programaModel->getActivos(),
                'flash' => get_flash('reclamo'),
                'consultaResultado' => $consultaResultado,
            ],
            'Libro de reclamaciones',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Libro de reclamaciones', 'url' => null]]
        );
    }

    public function licenciamiento(): void
    {
        $model = new TransparenciaModel();
        $programaModel = new ProgramaModel();
        $this->view(
            'transparencia/licenciamiento',
            [
                'documentos' => $model->getDocumentosPorCategoria('licenciamiento'),
                'programas' => $programaModel->getActivos(),
            ],
            'Licenciamiento',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Licenciamiento', 'url' => null]]
        );
    }
}
