<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\AdmisionModel;
use App\Models\ProgramaModel;

class AdmisionController extends Controller
{
    public function admision2026(): void
    {
        $admisionModel = new AdmisionModel();
        $programaModel = new ProgramaModel();

        $proceso = $admisionModel->getProcesoActual();
        $programas = $programaModel->getActivos();

        if ($this->isPost()) {
            $idProceso = (int)($_POST['id_proceso'] ?? ($proceso['id_proceso'] ?? 1));
            $idPrograma = (int)($_POST['id_programa'] ?? 0);
            $dni = preg_replace('/\D/', '', $_POST['dni'] ?? '');
            $nombres = trim($_POST['nombres'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $fechaNac = trim($_POST['fecha_nacimiento'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $colegio = trim($_POST['colegio_procedencia'] ?? '');
            $modalidad = $_POST['modalidad'] ?? 'ordinario';

            if (!in_array($modalidad, ['ordinario', 'exonerado', 'traslado'], true)) {
                $modalidad = 'ordinario';
            }

            if (strlen($dni) !== 8 || $nombres === '' || $apellidos === '' || $fechaNac === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $telefono === '' || $idPrograma <= 0) {
                set_flash('admision', 'error', 'Complete todos los campos obligatorios correctamente (DNI de 8 dígitos y correo válido).');
            } elseif ($admisionModel->existePostulante($idProceso, $dni)) {
                set_flash('admision', 'error', 'El DNI ' . $dni . ' ya se encuentra preinscrito en el proceso de admisión actual.');
            } else {
                $admisionModel->registrarPostulante([
                    'id_proceso' => $idProceso,
                    'id_programa' => $idPrograma,
                    'dni' => $dni,
                    'nombres' => $nombres,
                    'apellidos' => $apellidos,
                    'fecha_nacimiento' => $fechaNac,
                    'email' => $email,
                    'telefono' => $telefono,
                    'colegio_procedencia' => $colegio,
                    'modalidad' => $modalidad,
                ]);
                set_flash('admision', 'success', 'Preinscripción registrada correctamente para el DNI ' . $dni . '. Acérquese a Secretaría Académica con sus documentos.');
                $this->redirect('admision-2026#inscripcion');
            }
        }

        $this->view(
            'admision/admision2026',
            [
                'proceso' => $proceso,
                'programas' => $programas,
                'flash' => get_flash('admision'),
            ],
            'Admisión 2026',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Admisión 2026', 'url' => null]]
        );
    }

    public function matricula(): void
    {
        $this->view(
            'admision/matricula',
            [],
            'Matrícula',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Matricula', 'url' => null]]
        );
    }

    public function becas(): void
    {
        $admisionModel = new AdmisionModel();
        $this->view(
            'admision/becas',
            ['becas' => $admisionModel->getBecasVigentes()],
            'Becas y Créditos',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Becas y Créditos', 'url' => null]]
        );
    }
}
