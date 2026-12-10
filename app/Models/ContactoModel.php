<?php
namespace App\Models;

use App\Core\Model;

class ContactoModel extends Model
{
    public function guardarMensaje(array $data): bool
    {
        return $this->execute(
            'INSERT INTO mensajes_contacto (nombre_completo, email, telefono, asunto, mensaje)
             VALUES (:nombre, :email, :telefono, :asunto, :mensaje)',
            [
                ':nombre' => $data['nombre_completo'],
                ':email' => $data['email'],
                ':telefono' => $data['telefono'] ?: null,
                ':asunto' => $data['asunto'],
                ':mensaje' => $data['mensaje'],
            ]
        );
    }
}
