<?php

include "../Datos/Conexion.php";
include "../Datos/Producto.php";
include "../Datos/Proveedor.php";

$r = new Producto();
$objProveedor = new Proveedor();
if ($_POST) {
    $accion = $_POST['metodo'];
    unset($_POST['metodo']);
    call_user_func([$r,$accion],(object) $_POST);
    header('location:index.php');
}
$producto = $r->encontrar($_GET['id'] ?? 0);
/**
 * Cuando el plus sea standar, el total tendra un descuento de 0
 * cuando sea con descuento y el subtotal sea mayor a 200 descuentas el 30% (porcentaje)
 * cuando sea con descuento y el subtotal sea menor o igual a 200 10 (10 soles)
 * cuando sea con descuento y el subtotal sea menor o igual a 10 no se descuenta nada
 *  
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="hidden" name="id" value="<?php ?><?php echo $_GET['id'] ?? 0; ?>">
        <input type="hidden" name="metodo" value="<?php echo $_GET['metodo'] ?? "crear"; ?>">
        Nombre:
        <input type="text" name="nombre" id="" value="<?php echo $producto?->nombre;?>">
        <br>
        Cantidad:
        <input type="text" name="cantidad" id="" value="<?php echo $producto?->cantidad; ?>">
        <br>
        Precio:
        <input type="text" name="precio" id="" value="<?php echo $producto?->precio; ?>">
        <br>
        Proveedor:
        <select name="proveedor" id="proveedor">
            <?php foreach ($objProveedor->listar() as $proveedor) {?>
                <option value="<?php echo $proveedor->id?>" <?php echo ($producto?->proveedor == $proveedor->id) ? 'selected': '';?>><?php echo $proveedor->nombre?></option>
            <?php } ?>
        </select>
        <br>
        Categoria:
        <input type="text" name="categoria" id="" value="<?php echo $producto?->categoria; ?>">
        <br>
        Plus:
        <select name="plus" id="">
            <option value="estandar" <?php echo ($producto?->plus == 'estandar') ? 'selected' : ''; ?>>Estandar</option>
            <option value="descuento" <?php echo ($producto?->plus == 'descuento') ? 'selected' : ''; ?>>Con descuento</option>
        </select>
        <input type="submit" value="<?php echo $_GET['metodo'] ?? 'crear'; ?>">
    </form>
</body>
</html>