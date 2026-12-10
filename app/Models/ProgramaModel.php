<?php
namespace App\Models;

use App\Core\Model;

class ProgramaModel extends Model
{
    public function getActivos(): array
    {
        return $this->fetchAll(
            "SELECT * FROM programas_estudio WHERE estado = 'activo' ORDER BY id_programa ASC"
        );
    }

    public function getOfertaAcademica(): array
    {
        return $this->fetchAll('SELECT * FROM vw_oferta_academica ORDER BY id_programa ASC');
    }

    public function findBySlug(string $slug): ?array
    {
        $mappedSlug = $slug === 'industrias-alimentarias'
            ? 'industrias-de-alimentos-y-bebidas'
            : $slug;

        return $this->fetchOne(
            "SELECT * FROM programas_estudio WHERE slug = :slug AND estado = 'activo' LIMIT 1",
            [':slug' => $mappedSlug]
        );
    }

    public function getModulos(int $idPrograma): array
    {
        return $this->fetchAll(
            'SELECT * FROM modulos_formativos WHERE id_programa = :id ORDER BY numero_modulo ASC',
            [':id' => $idPrograma]
        );
    }

    public function getLaboratorios(int $idPrograma): array
    {
        return $this->fetchAll(
            'SELECT * FROM laboratorios WHERE id_programa = :id ORDER BY id_laboratorio ASC',
            [':id' => $idPrograma]
        );
    }
}
