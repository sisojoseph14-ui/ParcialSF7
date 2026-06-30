<?php
class Conexion {
    public static function conectar() {
        $host = "127.1.1.1";
        $db = "db_parcial";
        $user = "root"; 
        $pass = "";
        return new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    }
}
?>