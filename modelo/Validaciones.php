<?php
class Validaciones {

    public static function limpiar($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    public static function formatoTitulo($data) {
        return ucwords(strtolower($data));
    }

    public static function esEmailValido($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}
?>