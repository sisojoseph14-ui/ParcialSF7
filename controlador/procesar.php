<?php
require_once '../modelo/Conexion.php';
require_once '../modelo/Validaciones.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = Conexion::conectar();
    
    $nombre = Validaciones::formatoTitulo(Validaciones::limpiar($_POST['nombre']));
    $apellido = Validaciones::formatoTitulo(Validaciones::limpiar($_POST['apellido']));
    $edad = (int)$_POST['edad'];
    $sexo = $_POST['sexo'];
    $correo = Validaciones::limpiar($_POST['correo']);
    $celular = Validaciones::limpiar($_POST['celular']);
    $observaciones = Validaciones::limpiar($_POST['observaciones']);
    
    $data_string = $nombre . $apellido . $correo . $celular . $sexo;
    $salt = "clave_secreta_2026"; 
    $firma = hash('sha256', $data_string . $salt);

    $sql = "INSERT INTO inscritos (nombre, apellido, edad, sexo, correo, celular, observaciones, estado, firma_digital) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $apellido, $edad, $sexo, $correo, $celular, $observaciones, 'valido', $firma]);

    $inscrito_id = $pdo->lastInsertId();
    
    if (isset($_POST['temas']) && is_array($_POST['temas'])) {
        foreach ($_POST['temas'] as $area_id) {
            $stmt_tema = $pdo->prepare("INSERT INTO inscrito_areas (inscriptor_id, area_interes_id) VALUES (?, ?)");
            $stmt_tema->execute([$inscrito_id, $area_id]);
        }
    }

    header("Location: ../vista/reporte.php");
    exit();
}