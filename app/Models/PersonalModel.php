<?php
namespace App\Models;

use App\Core\Model;

class PersonalModel extends Model
{
    public function getJerarquica(): array
    {
        return $this->fetchAll(
            "SELECT p.*, pr.nombre AS programa_nombre
             FROM personal p
             LEFT JOIN programas_estudio pr ON pr.id_programa = p.id_programa
             WHERE p.tipo_plana = 'jerarquica' AND p.activo = 1
             ORDER BY p.orden_jerarquico ASC, p.id_personal ASC"
        );
    }

    public function getDocentes(): array
    {
        return $this->fetchAll(
            "SELECT p.*, pr.nombre AS programa_nombre, pr.codigo AS programa_codigo
             FROM personal p
             LEFT JOIN programas_estudio pr ON pr.id_programa = p.id_programa
             WHERE p.tipo_plana = 'docente' AND p.activo = 1
             ORDER BY p.id_programa ASC, p.orden_jerarquico ASC, p.apellidos ASC"
        );
    }

    public function getDocentesPorPrograma(int $idPrograma): array
    {
        return $this->fetchAll(
            "SELECT * FROM personal WHERE tipo_plana = 'docente' AND activo = 1 AND id_programa = :id ORDER BY orden_jerarquico ASC",
            [':id' => $idPrograma]
        );
    }
}
