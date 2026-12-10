<?php
namespace App\Models;

use App\Core\Model;

class InstitucionModel extends Model
{
    public function getInfo(): array
    {
        $row = $this->fetchOne('SELECT * FROM institucion_info ORDER BY id_institucion ASC LIMIT 1');
        return $row ?? [
            'id_institucion' => 1,
            'nombre_oficial' => 'Instituto de Educación Superior Público "Huanta"',
            'nombre_corto' => 'IESTP "Huanta"',
            'eslogan' => 'Construye tu futuro con formación de calidad.',
            'presentacion' => '',
            'mision' => '',
            'vision' => '',
            'estado_licenciamiento' => 'Instituto Licenciado',
            'direccion_principal' => 'Jr. Córdova N° 650, Huanta',
            'telefono' => '(066) 322296',
            'email_contacto' => 'contactos@iestphuanta.edu.pe',
            'horario_atencion' => 'Lun – Vier: 7:30 am – 1:15 pm',
            'url_facebook' => 'https://www.facebook.com/profile.php?id=61557665334329',
        ];
    }

    public function getValores(): array
    {
        return $this->fetchAll(
            'SELECT * FROM valores_institucionales ORDER BY orden ASC, id_valor ASC'
        );
    }

    public function getLocales(): array
    {
        return $this->fetchAll(
            'SELECT * FROM locales ORDER BY es_sede_principal DESC, id_local ASC'
        );
    }

    public function getEnlacesPorCategoria(string $categoria): array
    {
        return $this->fetchAll(
            'SELECT * FROM enlaces_institucionales WHERE categoria = :cat AND activo = 1 ORDER BY orden ASC, id_enlace ASC',
            [':cat' => $categoria]
        );
    }
}
