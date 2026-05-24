<?php
session_start();

if (!isset($_SESSION['nombre_personaje'])) {
    header("Location: index.php");
    exit();
}

$nombre_personaje = $_SESSION['nombre_personaje'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errores = [];

    if (empty($_POST['vision_nocturna'])) {
        $errores[] = "Por favor, selecciona una opción para la visión nocturna.";
    }
    if (empty($_POST['habilidades'])) {
        $errores[] = "Por favor, selecciona al menos una habilidad.";
    }
    if (empty($_POST['tipo_entorno'])) {
        $errores[] = "Por favor, selecciona un entorno.";
    }

    if (empty($errores)) {
        $_SESSION['vision_nocturna'] = $_POST['vision_nocturna'];
        $_SESSION['habilidades'] = $_POST['habilidades'];
        $_SESSION['tipo_entorno'] = $_POST['tipo_entorno'];

        $razas = ['Humano', 'Elfo', 'Enano', 'Mediano'];
        $_SESSION['raza'] = $razas[array_rand($razas)];

        header("Location: pagina2.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Descubre tu raza - D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: url('imagenesDYD/Fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
            color: #f5f5f5;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background-color: #3a2e2a;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.7);
            width: 650px;
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #ffd700;
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.1em;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 10px;
        }

        select {
            padding: 8px;
            width: 100%;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #888;
        }

        input[type="submit"] {
            margin-top: 25px;
            background-color: #6b4226;
            border: none;
            padding: 12px 24px;
            font-weight: bold;
            color: white;
            font-size: 1em;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #52301e;
        }

        ul {
            color: #ff4d4d;
            margin-top: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Bienvenido, <?php echo htmlspecialchars($nombre_personaje); ?>. ¡Descubre tu raza!</h2>

        <p>En Dungeons & Dragons, las razas poseen características únicas: los elfos son ágiles y ven en la oscuridad, los enanos son fuertes y resistentes, los humanos son versátiles, y los medianos son sigilosos y hábiles.</p>

        <?php if (!empty($errores)): ?>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST">
            <p>¿Ves en la oscuridad, <?php echo htmlspecialchars($nombre_personaje); ?>?</p>
            <label><input type="radio" name="vision_nocturna" value="si"> Sí</label>
            <label><input type="radio" name="vision_nocturna" value="no"> No</label>

            <p>¿Qué habilidades tienes, <?php echo htmlspecialchars($nombre_personaje); ?>? (Selecciona al menos una)</p>
            <label><input type="checkbox" name="habilidades[]" value="fuerza"> Fuerza</label>
            <label><input type="checkbox" name="habilidades[]" value="magia"> Magia</label>
            <label><input type="checkbox" name="habilidades[]" value="sigilo"> Sigilo</label>

            <p>¿Qué entorno prefieres, <?php echo htmlspecialchars($nombre_personaje); ?>?</p>
            <select name="tipo_entorno" required>
                <option value="">-- Selecciona uno --</option>
                <option value="bosque">Bosque</option>
                <option value="montañas">Montañas</option>
                <option value="ciudad">Ciudad</option>
                <option value="cuevas">Cuevas</option>
            </select>

            <input type="submit" value="Continuar">
        </form>
    </div>
</body>
</html>
