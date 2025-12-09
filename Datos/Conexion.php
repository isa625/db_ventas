<?php
class Conexion
{
    public $cn;
    public function __construct() {
        $this->cn = mysqli_connect('localhost','root','','dbventas');
    }
}
