<?php
include "../Datos/Conexion.php";
include "../Datos/Producto.php";

$p = new Producto();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="formulario.php">Nuevo</a>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Proveedor</th>
            <th>Categoria</th>
            <th>Subtotal</th>
            <th>Igv</th>
            <th>Total</th>
            <th></th>
            <th></th>
        </tr>
        <?php foreach ($p->listar() as $producto) { ?>
            <tr style="background-color: <?php echo $p->pintar($producto->total)?>">
                <td><?php echo $producto->id?></td>
                <td><?php echo $producto->nombre?></td>
                <td><?php echo $producto->cantidad?></td>
                <td><?php echo $producto->precio?></td>
                <td><?php echo $producto->proveedor?></td>
                <td><?php echo $producto->categoria?></td>
                <td><?php echo $producto->subtotal?></td>
                <td><?php echo $producto->igv?></td>
                <td><?php echo $producto->total?></td>
                <td>
                    <a href="formulario.php?<?php echo http_build_query([
                        'id' => $producto->id,
                        'metodo' => 'actualizar'
                    ])?>">Actualizar</a>
                </td>
                <td>
                    <a href="formulario.php?<?php echo http_build_query([
                        'id' => $producto->id,
                        'metodo' => 'eliminar'
                    ])?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>