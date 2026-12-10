<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\TransparenciaModel;

class TramiteController extends Controller
{
    public function tupa(): void
    {
        $model = new TransparenciaModel();
        $this->view(
            'tramite/tupa',
            [
                'tramites' => $model->getTramitesTupa(),
                'normativas' => $model->getDocumentosPorCategoria('normativa'),
            ],
            'Tupa',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Tupa', 'url' => null]]
        );
    }
}
