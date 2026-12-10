<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/app/Core/Helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;

$router = new Router();

// Inicio
$router->add('', 'HomeController@index');
$router->add('index.php', 'HomeController@index');

// Nosotros
$router->add('presentacion', 'NosotrosController@presentacion');
$router->add('vision-mision-y-valores', 'NosotrosController@visionMision');
$router->add('organizacion-institucional', 'NosotrosController@organizacion');
$router->add('plana-jerarquica', 'NosotrosController@planaJerarquica');
$router->add('plana-docente', 'NosotrosController@planaDocente');
$router->add('local', 'NosotrosController@local');

// Programas de Estudio (misma estructura de URL /service/{slug}/)
$router->add('service/{slug}', 'ProgramaController@show');

// Admisión y Matrícula
$router->add('admision-2026', 'AdmisionController@admision2026');
$router->add('matricula', 'AdmisionController@matricula');
$router->add('becas-y-creditos', 'AdmisionController@becas');

// Transparencia
$router->add('documentos-de-gestion', 'TransparenciaController@documentos');
$router->add('estadisticas', 'TransparenciaController@estadisticas');
$router->add('inversiones-y-recursos-economicos', 'TransparenciaController@inversiones');
$router->add('libro-de-reclamaciones', 'TransparenciaController@libroReclamaciones');
$router->add('licenciamiento', 'TransparenciaController@licenciamiento');

// Trámite
$router->add('tupa', 'TramiteController@tupa');

// Contáctanos
$router->add('contactanos', 'ContactoController@index');
$router->add('contact', 'ContactoController@index');

// Servicios
$router->add('biblioteca', 'ServicioController@biblioteca');
$router->add('servicios-complementarios', 'ServicioController@complementarios');
$router->add('bolsa-laboral', 'ServicioController@bolsaLaboral');

// Otras páginas
$router->add('links-institucionales', 'NoticiaController@links');
$router->add('noticias-3', 'NoticiaController@index');
$router->add('noticias', 'NoticiaController@index');
$router->add('noticias/{slug}', 'NoticiaController@show');

$router->dispatch(current_route());
