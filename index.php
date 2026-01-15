<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institución Educativa</title>
    <link rel="stylesheet" href="CSS/estilos.css">
    <script src="JS/validacion.js" defer></script>
</head>
<body>
    <header>
        <h1>Institución Educativa</h1>
        <nav>
            <!-- GET -->
            <a href="index.php?seccion=inicio">Inicio</a>
            <a href="index.php?seccion=unidades">Unidades</a>
            <a href="index.php?seccion=contacto">Contacto</a>
        </nav>
    </header>

    <main>
        <?php
        // GET
        if (isset($_GET['seccion'])) {
            $seccion = $_GET['seccion'];
            echo "<div class='mensaje-seccion'>";
            echo "<p>Has seleccionado la sección: <strong>" . htmlspecialchars($seccion) . "</strong></p>";
            echo "</div>";
        }
        ?>

        <?php
        $seccion_actual = isset($_GET['seccion']) ? $_GET['seccion'] : 'inicio';

        if ($seccion_actual == 'inicio') {
        ?>
            <section class="contenido">
                <h2>Bienvenido</h2>
                <p>Bienvenido la pagina de la institucion, practica con PHP.</p>
            </section>
        <?php
        } elseif ($seccion_actual == 'unidades') {
        ?>
            <section class="contenido">
                <h2>Unidades</h2>
                <ul>
                    <li>Unidad 1: Introducción a PHP</li>
                    <li>Unidad 2: Variables </li>
                    <li>Unidad 3: Métodos GET y POST</li>
                </ul>
            </section>
        <?php
        } elseif ($seccion_actual == 'contacto') {
        ?>
            <section class="contenido">
                <h2>Contacto</h2>

                <!-- POST -->
                <form method="POST" action="index.php?seccion=contacto" id="formContacto">
                    <div class="campo">
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre">
                        <span class="error" id="errorNombre"></span>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico:</label>
                        <input type="email" id="correo" name="correo">
                        <span class="error" id="errorCorreo"></span>
                    </div>
                    <button type="submit">Enviar</button>
                </form>

                <?php
                // Validación PHP (Backend)
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $errores = [];
                    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
                    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';

                    // Validar nombre
                    if (empty($nombre)) {
                        $errores[] = 'El nombre es requerido';
                    } elseif (strlen($nombre) < 3) {
                        $errores[] = 'El nombre debe tener al menos 3 caracteres';
                    }

                    // Validar correo
                    if (empty($correo)) {
                        $errores[] = 'El correo es requerido';
                    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                        $errores[] = 'El formato del correo no es válido';
                    }

                    // Mostrar errores o datos
                    if (!empty($errores)) {
                        echo "<div class='datos-error'>";
                        echo "<h3>Errores de validación:</h3>";
                        echo "<ul>";
                        foreach ($errores as $error) {
                            echo "<li>" . htmlspecialchars($error) . "</li>";
                        }
                        echo "</ul>";
                        echo "</div>";
                    } else {
                        echo "<div class='datos-enviados'>";
                        echo "<h3>Datos recibidos correctamente:</h3>";
                        echo "<p>Nombre: " . htmlspecialchars($nombre) . "</p>";
                        echo "<p>Correo: " . htmlspecialchars($correo) . "</p>";
                        echo "</div>";
                    }
                }
                ?>
            </section>
        <?php
        }
        ?>
    </main>

</body>
</html>
