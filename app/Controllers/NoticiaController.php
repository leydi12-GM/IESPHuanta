<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\NoticiaModel;
use App\Models\InstitucionModel;

class NoticiaController extends Controller
{
    public function links(): void
    {
        $institucionModel = new InstitucionModel();
        $this->view(
            'noticias/links',
            [
                'enlacesMinedu' => $institucionModel->getEnlacesPorCategoria('interes'),
                'sistemasInstitucionales' => $institucionModel->getEnlacesPorCategoria('institucional'),
            ],
            'Links Institucionales',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Links Institucionales', 'url' => null]]
        );
    }

    public function index(): void
    {
        $noticiaModel = new NoticiaModel();
        $this->view(
            'noticias/index',
            ['noticias' => $noticiaModel->getNoticiasYComunicados(20)],
            'Noticias',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Noticias', 'url' => null]]
        );
    }

    public function show(string $slug): void
    {
        $noticiaModel = new NoticiaModel();
        $noticia = $noticiaModel->findBySlug($slug);
        if (!$noticia) {
            http_response_code(404);
            $this->view(
                'errors/404',
                [],
                'Noticia no encontrada',
                [['label' => 'Home', 'url' => url('')], ['label' => 'Noticias', 'url' => url('noticias-3')], ['label' => '404', 'url' => null]]
            );
            return;
        }
        $this->view(
            'noticias/show',
            ['noticia' => $noticia, 'recientes' => $noticiaModel->getNoticiasYComunicados(5)],
            $noticia['titulo'],
            [
                ['label' => 'Home', 'url' => url('')],
                ['label' => 'Noticias', 'url' => url('noticias-3')],
                ['label' => $noticia['titulo'], 'url' => null],
            ]
        );
    }
}
