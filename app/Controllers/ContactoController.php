<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactoModel;

class ContactoController extends Controller
{
    public function index(): void
    {
        if ($this->isPost()) {
            $nombre = trim($_POST['nombre_completo'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $asunto = trim($_POST['asunto'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');

            if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $asunto === '' || $mensaje === '') {
                set_flash('contacto', 'error', 'Complete su nombre, correo válido, asunto y mensaje.');
            } else {
                $model = new ContactoModel();
                $model->guardarMensaje([
                    'nombre_completo' => $nombre,
                    'email' => $email,
                    'telefono' => $telefono,
                    'asunto' => $asunto,
                    'mensaje' => $mensaje,
                ]);
                set_flash('contacto', 'success', 'Gracias por contactarnos. Su mensaje ha sido enviado y registrado correctamente.');
                $this->redirect('contactanos');
            }
        }

        $this->view(
            'contacto/index',
            ['flash' => get_flash('contacto')],
            'Contáctanos',
            [['label' => 'Home', 'url' => url('')], ['label' => 'Contáctanos', 'url' => null]]
        );
    }
}
