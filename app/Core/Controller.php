<?php
namespace App\Core;

use App\Models\InstitucionModel;
use App\Models\ProgramaModel;

abstract class Controller
{
    protected function view(string $viewPath, array $data = [], ?string $pageTitle = null, array $breadcrumbs = []): void
    {
        $institucionModel = new InstitucionModel();
        $programaModel = new ProgramaModel();

        $institucion = $institucionModel->getInfo();
        $menuProgramas = $programaModel->getActivos();

        $data['institucion'] = $institucion;
        $data['menuProgramas'] = $menuProgramas;
        $data['pageTitle'] = $pageTitle;
        $data['breadcrumbs'] = $breadcrumbs;
        $data['isHome'] = ($viewPath === 'home/index');

        extract($data, EXTR_SKIP);

        $viewFile = dirname(__DIR__) . '/Views/' . $viewPath . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            $viewFile = dirname(__DIR__) . '/Views/errors/404.php';
        }

        require dirname(__DIR__) . '/Views/layouts/header.php';
        if (!$data['isHome'] && $pageTitle !== null) {
            require dirname(__DIR__) . '/Views/layouts/page_title.php';
        }
        require $viewFile;
        require dirname(__DIR__) . '/Views/layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function isPost(): bool
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}
