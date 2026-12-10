<?php
namespace App\Models;

use App\Core\Model;

class TransparenciaModel extends Model
{
    public function getDocumentosPorCategoria(string $categoria): array
    {
        return $this->fetchAll(
            'SELECT * FROM documentos_transparencia WHERE categoria = :cat AND visible = 1 ORDER BY anio DESC, fecha_publicacion DESC',
            [':cat' => $categoria]
        );
    }

    public function getEstadisticasPorIndicador(string $indicador): array
    {
        return $this->fetchAll(
            'SELECT e.anio, e.indicador, e.cantidad, p.nombre AS programa_nombre, p.id_programa
             FROM estadisticas_institucionales e
             LEFT JOIN programas_estudio p ON p.id_programa = e.id_programa
             WHERE e.indicador = :ind
             ORDER BY e.anio DESC, p.id_programa ASC',
            [':ind' => $indicador]
        );
    }

    public function getInversiones(): array
    {
        return $this->fetchAll('SELECT * FROM inversiones_recursos ORDER BY anio DESC, id_inversion DESC');
    }

    public function getTramitesTupa(): array
    {
        return $this->fetchAll('SELECT * FROM tramites_tupa WHERE vigente = 1 ORDER BY codigo_tupa ASC');
    }
}
