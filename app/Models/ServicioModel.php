<?php
namespace App\Models;

use App\Core\Model;

class ServicioModel extends Model
{
    public function getPorCategoria(string $categoria): array
    {
        return $this->fetchAll(
            'SELECT * FROM servicios_academicos WHERE categoria = :cat AND activo = 1 ORDER BY orden ASC, id_servicio ASC',
            [':cat' => $categoria]
        );
    }

    public function getLaboratorios(): array
    {
        return $this->fetchAll(
            'SELECT l.*, p.nombre AS programa_nombre
             FROM laboratorios l
             INNER JOIN programas_estudio p ON p.id_programa = l.id_programa
             ORDER BY l.id_laboratorio ASC'
        );
    }

    public function getLibros(?string $busqueda = null, ?int $idPrograma = null): array
    {
        $sql = 'SELECT b.*, p.nombre AS programa_nombre
                FROM biblioteca_libros b
                LEFT JOIN programas_estudio p ON p.id_programa = b.id_programa
                WHERE 1=1';
        $params = [];
        if ($busqueda !== null && $busqueda !== '') {
            $sql .= ' AND (b.titulo LIKE :q1 OR b.autor LIKE :q2 OR b.codigo_catalogo LIKE :q3)';
            $like = '%' . $busqueda . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }
        if ($idPrograma !== null && $idPrograma > 0) {
            $sql .= ' AND b.id_programa = :prog';
            $params[':prog'] = $idPrograma;
        }
        $sql .= ' ORDER BY b.titulo ASC';
        return $this->fetchAll($sql, $params);
    }

    public function getBolsaLaboralVigente(): array
    {
        return $this->fetchAll('SELECT * FROM vw_bolsa_laboral_vigente ORDER BY fecha_publicacion DESC');
    }
}
