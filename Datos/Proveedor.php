<?php
final class Proveedor extends Conexion
{
    public function listar()
    {
        $sql = "SELECT id,nombre FROM proveedor";
        $result = $this->cn->query($sql);
        $listado = [];
        while ($proveedor = $result->fetch_object()) {
            $listado[] = $proveedor;
        }
        return $listado;
    }
}
