<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institución Educativa</title>
    <link rel="stylesheet" href="CSS/estilos.css">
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
                <p>Bienvenido a nuestra institución educativa. Navega por las diferentes secciones usando el menú superior.</p>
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
                <form method="POST" action="index.php?seccion=contacto">
                    <div class="campo">
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre">
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico:</label>
                        <input type="email" id="correo" name="correo">
                    </div>
                    <button type="submit">Enviar</button>
                </form>

                <?php
                // B. POST
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    if (isset($_POST['nombre']) && isset($_POST['correo'])) {
                        $nombre = $_POST['nombre'];
                        $correo = $_POST['correo'];

                        echo "<div class='datos-enviados'>";
                        echo "<h3>Datos recibidos:</h3>";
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
