<?php
final class Producto extends Conexion
{
    public function encontrar(int $id)
    {
        $sql = "SELECT id,nombre,cantidad,precio,proveedor,categoria,plus FROM producto WHERE id = $id";
        $result = $this->cn->query($sql);
        return $result->fetch_object();
    }

    public function listar()
    {
        $sql = "SELECT prod.id, prod.nombre, prod.cantidad, prod.precio, prov.nombre as proveedor, prod.categoria, prod.subtotal, prod.igv, prod.total 
        FROM producto prod
        INNER JOIN proveedor prov ON prod.proveedor = prov.id
        ORDER BY prod.id asc";
        $result = $this->cn->query($sql);
        $listado = [];
        while ($producto = $result->fetch_object()) {
            $listado[] = $producto;
        }
        return $listado;
    }

    public function crear(object $info)
    {
        $subtotal = $info->cantidad * $info->precio;
        $igv = 0.18 * $subtotal;
        $total = $subtotal + $igv;
        // $total = $total - $this->calcularPlus();
        $total -= $this->calcularPlus($info->plus,$subtotal);
        $sql = "INSERT INTO producto(nombre,cantidad,precio,proveedor,categoria,subtotal,igv,total,plus) VALUES
        (
            '$info->nombre',
             $info->cantidad,
             $info->precio,
            '$info->proveedor',
            '$info->categoria',
            $subtotal,
            $igv,
            $total,
            '$info->plus'
        )";
        $result = $this->cn->query($sql);
    }

    public function actualizar(object $info)
    {
        $subtotal = $info->cantidad * $info->precio;
        $igv = 0.18 * $subtotal;
        $total = $subtotal + $igv;
        $total -= $this->calcularPlus($info->plus,$subtotal);
        $sql = "UPDATE producto SET
        nombre = '$info->nombre',
        cantidad = $info->cantidad,
        precio = $info->precio,
        proveedor = '$info->proveedor',
        categoria = '$info->categoria',
        subtotal = $subtotal,
        igv = $igv,
        total = $total,
        plus = '$info->plus'
        WHERE id = $info->id";
        $result = $this->cn->query($sql);
        return $this->cn->affected_rows;
    }

    public function eliminar(object $info)
    {
        $sql = "DELETE FROM producto WHERE id=$info->id";
        $result = $this->cn->query($sql);
        return $this->cn->affected_rows;
    }

    /**
     * Cuando el plus sea standar, el total tendra un descuento de 0
     * cuando sea con descuento y el subtotal sea mayor a 200 descuentas el 30% (porcentaje)
     * cuando sea con descuento y el subtotal sea menor o igual a 200 10 (10 soles)
     * cuando sea con descuento y el subtotal sea menor o igual a 10 no se descuenta nada
     *  
     */
    public function calcularPlus(string $plus, float $subtotal)
    {
        if ($plus == 'estandar') {
            return 0;
        } 
        if ($subtotal > 200){
            return 0.3 * $subtotal;
        }
        if ($subtotal <= 10) {
            return 0;
        }
        return 10;
    }

    /**
     * Puedes usar chat gpt (solo para consultar temas de CSS)
     * cuando el total (con todo y descuento)
     * sea menor o igual a 50 que la fila quede como esta
     * cuando sea mayor que 50 y menor a 100, que toda la fila se pinte de amarillo
     * y cuando sea mayor a 100 que se pinte del color de tu preferencia
     */
    
    public function pintar(float $total)
    {
        if($total <= 50){
            return '#ffffff';
        }
        if($total > 50 && $total <= 100){
            return '#faf60a';
        }
        if ($total > 100) {
            return '#309bd9';
        }
    }

}
