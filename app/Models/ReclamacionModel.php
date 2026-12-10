<?php
namespace App\Models;

use App\Core\Model;

class ReclamacionModel extends Model
{
    public function generarCodigoHoja(): string
    {
        $row = $this->fetchOne('SELECT COUNT(*) AS total FROM libro_reclamaciones');
        $num = ((int)($row['total'] ?? 0)) + 1;
        return sprintf('LR-%s-%04d', date('Y'), $num);
    }

    public function registrar(array $data): string
    {
        $codigo = $this->generarCodigoHoja();
        $this->execute(
            'INSERT INTO libro_reclamaciones (
                codigo_hoja, tipo_documento, numero_documento, nombres_apellidos,
                domicilio, telefono, email, es_menor_edad, nombre_apoderado,
                id_programa, tipo_registro, servicio_relacionado, detalle, pedido
            ) VALUES (
                :codigo_hoja, :tipo_documento, :numero_documento, :nombres_apellidos,
                :domicilio, :telefono, :email, :es_menor_edad, :nombre_apoderado,
                :id_programa, :tipo_registro, :servicio_relacionado, :detalle, :pedido
            )',
            [
                ':codigo_hoja' => $codigo,
                ':tipo_documento' => $data['tipo_documento'],
                ':numero_documento' => $data['numero_documento'],
                ':nombres_apellidos' => $data['nombres_apellidos'],
                ':domicilio' => $data['domicilio'],
                ':telefono' => $data['telefono'],
                ':email' => $data['email'],
                ':es_menor_edad' => !empty($data['es_menor_edad']) ? 1 : 0,
                ':nombre_apoderado' => $data['nombre_apoderado'] ?: null,
                ':id_programa' => !empty($data['id_programa']) ? (int)$data['id_programa'] : null,
                ':tipo_registro' => $data['tipo_registro'],
                ':servicio_relacionado' => $data['servicio_relacionado'],
                ':detalle' => $data['detalle'],
                ':pedido' => $data['pedido'],
            ]
        );
        return $codigo;
    }

    public function buscarPorCodigo(string $codigo): ?array
    {
        return $this->fetchOne(
            'SELECT codigo_hoja, tipo_registro, nombres_apellidos, servicio_relacionado, estado, respuesta_institucional, fecha_registro, fecha_respuesta
             FROM libro_reclamaciones WHERE codigo_hoja = :cod LIMIT 1',
            [':cod' => trim($codigo)]
        );
    }
}
