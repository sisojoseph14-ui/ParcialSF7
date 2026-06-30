<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro del Evento</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <div class="container">

        <h1>Registro al Evento</h1>

        <form action="../controlador/procesar.php" method="POST">

            <input
                type="text"
                name="identidad"
                placeholder="Documento de Identidad"
                required>

            <div class="row">
                <input
                    type="text"
                    name="nombre"
                    placeholder="Nombre"
                    required>

                <input
                    type="text"
                    name="apellido"
                    placeholder="Apellido"
                    required>
            </div>

            <input
                type="number"
                name="edad"
                placeholder="Edad"
                required>

            <select name="sexo" required>
                <option value="">Seleccione Sexo</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
                <option value="Otro">Otro</option>
            </select>

            <input
                type="text"
                name="pais"
                placeholder="País"
                required>

            <input
                type="text"
                name="nacionalidad"
                placeholder="Nacionalidad"
                required>

            <input
                type="email"
                name="correo"
                placeholder="Correo Electrónico"
                required>

            <input
                type="tel"
                name="celular"
                placeholder="Número de Celular"
                required>

            <div class="checkbox-group">

                <strong>Temas de interés</strong>

                <label>
                    <input type="checkbox" name="temas[]" value="1">
                    Cloud Computing
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="2">
                    Big Data
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="3">
                    Desarrollo Móvil
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="4">
                    Ciberseguridad
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="5">
                    IoT
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="6">
                    Machine Learning
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="7">
                    DevOps
                </label>

                <label>
                    <input type="checkbox" name="temas[]" value="8">
                    Python
                </label>

            </div>

            <textarea
                name="observaciones"
                rows="4"
                placeholder="Observaciones..."></textarea>

            <button type="submit">
                REGISTRARME
            </button>

        </form>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> iTECH. Todos los derechos reservados.</p>
        </footer>

    </div>

</body>

</html>