<?php
namespace App\Models;

use App\Core\Model;

class NoticiaModel extends Model
{
    public function getPublicadas(?string $categoria = null, int $limit = 20): array
    {
        $sql = "SELECT * FROM noticias_eventos WHERE estado = 'publicado'";
        $params = [];
        if ($categoria !== null) {
            $sql .= ' AND categoria = :cat';
            $params[':cat'] = $categoria;
        }
        $sql .= ' ORDER BY fecha_publicacion DESC LIMIT ' . (int)$limit;
        return $this->fetchAll($sql, $params);
    }

    public function getNoticiasYComunicados(int $limit = 12): array
    {
        return $this->fetchAll(
            "SELECT * FROM noticias_eventos WHERE estado = 'publicado' AND categoria IN ('noticia', 'comunicado') ORDER BY fecha_publicacion DESC LIMIT " . (int)$limit
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->fetchOne(
            "SELECT * FROM noticias_eventos WHERE slug = :slug AND estado = 'publicado' LIMIT 1",
            [':slug' => $slug]
        );
    }

    public function getTestimoniosVisibles(): array
    {
        return $this->fetchAll(
            'SELECT t.*, p.nombre AS programa_nombre
             FROM testimonios t
             LEFT JOIN programas_estudio p ON p.id_programa = t.id_programa
             WHERE t.visible = 1
             ORDER BY t.orden ASC, t.id_testimonio ASC'
        );
    }
}
