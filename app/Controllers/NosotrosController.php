<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\InstitucionModel;
use App\Models\ProgramaModel;
use App\Models\PersonalModel;

class NosotrosController extends Controller
{
    public function presentacion(): void
    {
        $programaModel = new ProgramaModel();
        $this->view(
            'nosotros/presentacion',
            ['programas' => $programaModel->getActivos()],
            'Presentación',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Presentación', 'url' => null]]
        );
    }

    public function visionMision(): void
    {
        $institucionModel = new InstitucionModel();
        $this->view(
            'nosotros/vision_mision',
            ['valores' => $institucionModel->getValores()],
            'Visión, Misión y Valores',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Visión, Misión y Valores', 'url' => null]]
        );
    }

    public function organizacion(): void
    {
        $this->view(
            'nosotros/organizacion',
            [],
            'Organización Institucional',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Organización Institucional', 'url' => null]]
        );
    }

    public function planaJerarquica(): void
    {
        $personalModel = new PersonalModel();
        $personal = $personalModel->getJerarquica();
        $director = null;
        $miembros = [];
        foreach ($personal as $p) {
            if ($director === null && stripos($p['cargo'], 'Director General') !== false) {
                $director = $p;
            } else {
                $miembros[] = $p;
            }
        }
        $this->view(
            'nosotros/plana_jerarquica',
            ['director' => $director, 'miembros' => $miembros],
            'Plana jerárquica',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Plana jerárquica', 'url' => null]]
        );
    }

    public function planaDocente(): void
    {
        $personalModel = new PersonalModel();
        $programaModel = new ProgramaModel();

        $docentes = $personalModel->getDocentes();
        $programas = $programaModel->getActivos();

        $agrupados = [];
        foreach ($programas as $prog) {
            $agrupados[$prog['id_programa']] = [
                'programa' => $prog['nombre'],
                'docentes' => [],
            ];
        }
        foreach ($docentes as $doc) {
            $pid = $doc['id_programa'] ?? 0;
            if (!isset($agrupados[$pid])) {
                $agrupados[$pid] = [
                    'programa' => $doc['programa_nombre'] ?? 'Docentes Empleabilidad',
                    'docentes' => [],
                ];
            }
            $agrupados[$pid]['docentes'][] = $doc;
        }

        $this->view(
            'nosotros/plana_docente',
            ['agrupados' => $agrupados],
            'Plana docente',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Plana docente', 'url' => null]]
        );
    }

    public function local(): void
    {
        $institucionModel = new InstitucionModel();
        $this->view(
            'nosotros/local',
            ['locales' => $institucionModel->getLocales()],
            'Locales',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Local', 'url' => null]]
        );
    }
}
