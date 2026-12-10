<?php
namespace App\Models;

use App\Core\Model;

class AdmisionModel extends Model
{
    public function getProcesoActual(): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM procesos_admision ORDER BY anio DESC, id_proceso DESC LIMIT 1'
        );
    }

    public function getBecasVigentes(): array
    {
        return $this->fetchAll(
            'SELECT * FROM becas_creditos WHERE vigente = 1 ORDER BY id_beca ASC'
        );
    }

    public function existePostulante(int $idProceso, string $dni): bool
    {
        $row = $this->fetchOne(
            'SELECT id_postulante FROM postulantes WHERE id_proceso = :proc AND dni = :dni LIMIT 1',
            [':proc' => $idProceso, ':dni' => $dni]
        );
        return $row !== null;
    }

    public function registrarPostulante(array $data): bool
    {
        return $this->execute(
            'INSERT INTO postulantes (id_proceso, id_programa, dni, nombres, apellidos, fecha_nacimiento, email, telefono, colegio_procedencia, modalidad)
             VALUES (:id_proceso, :id_programa, :dni, :nombres, :apellidos, :fecha_nacimiento, :email, :telefono, :colegio_procedencia, :modalidad)',
            [
                ':id_proceso' => $data['id_proceso'],
                ':id_programa' => $data['id_programa'],
                ':dni' => $data['dni'],
                ':nombres' => $data['nombres'],
                ':apellidos' => $data['apellidos'],
                ':fecha_nacimiento' => $data['fecha_nacimiento'],
                ':email' => $data['email'],
                ':telefono' => $data['telefono'],
                ':colegio_procedencia' => $data['colegio_procedencia'] ?: null,
                ':modalidad' => $data['modalidad'],
            ]
        );
    }
}
