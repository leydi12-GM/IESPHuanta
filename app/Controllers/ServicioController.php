<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ServicioModel;
use App\Models\ProgramaModel;

class ServicioController extends Controller
{
    public function biblioteca(): void
    {
        $servicioModel = new ServicioModel();
        $programaModel = new ProgramaModel();

        $busqueda = trim($_GET['q'] ?? '');
        $idPrograma = isset($_GET['programa']) && $_GET['programa'] !== '' ? (int)$_GET['programa'] : null;

        $this->view(
            'servicios/biblioteca',
            [
                'libros' => $servicioModel->getLibros($busqueda, $idPrograma),
                'programas' => $programaModel->getActivos(),
                'busqueda' => $busqueda,
                'idProgramaFiltro' => $idPrograma,
            ],
            'Biblioteca',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Biblioteca', 'url' => null]]
        );
    }

    public function complementarios(): void
    {
        $this->view(
            'servicios/complementarios',
            [],
            'Servicios complementarios',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Servicios complementarios', 'url' => null]]
        );
    }

    public function bolsaLaboral(): void
    {
        $servicioModel = new ServicioModel();
        $this->view(
            'servicios/bolsa_laboral',
            ['ofertas' => $servicioModel->getBolsaLaboralVigente()],
            'Bolsa Laboral',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Bolsa Laboral', 'url' => null]]
        );
    }
}
