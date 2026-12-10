<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\InstitucionModel;
use App\Models\ProgramaModel;
use App\Models\ServicioModel;
use App\Models\NoticiaModel;

class HomeController extends Controller
{
    public function index(): void
    {
        $institucionModel = new InstitucionModel();
        $programaModel = new ProgramaModel();
        $servicioModel = new ServicioModel();
        $noticiaModel = new NoticiaModel();

        $this->view('home/index', [
            'programas' => $programaModel->getActivos(),
            'enlacesInteres' => $institucionModel->getEnlacesPorCategoria('interes'),
            'valores' => $institucionModel->getValores(),
            'serviciosDestacados' => $servicioModel->getPorCategoria('destacado'),
            'serviciosInternos' => $servicioModel->getPorCategoria('academico_interno'),
            'laboratorios' => $servicioModel->getLaboratorios(),
            'acontecimientos' => $noticiaModel->getPublicadas('acontecimiento', 6),
            'testimonios' => $noticiaModel->getTestimoniosVisibles(),
        ]);
    }

    public function notFound(): void
    {
        $this->view(
            'errors/404',
            [],
            'Página no encontrada',
            [['label' => 'Home', 'url' => url('')], ['label' => '404', 'url' => null]]
        );
    }
}
