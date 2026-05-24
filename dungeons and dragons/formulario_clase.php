<?php
session_start();

if (!isset($_SESSION['nombre_personaje']) || !isset($_SESSION['raza'])) {
    header("Location: index.php");
    exit();
}

$nombre_personaje = $_SESSION['nombre_personaje'];
$raza_personaje = $_SESSION['raza'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errores = [];

    if (empty($_POST['seducir_dragones'])) {
        $errores[] = "Por favor, responde si te gusta seducir dragones.";
    }
    if (empty($_POST['color_favorito'])) {
        $errores[] = "Por favor, selecciona un color.";
    }
    if (empty($_POST['habilidad_numero'])) {
        $errores[] = "Por favor, elige un número.";
    }
    if (empty($_POST['fecha_aventura'])) {
        $errores[] = "Por favor, selecciona una fecha.";
    }

    if (empty($errores)) {
        $_SESSION['seducir_dragones'] = $_POST['seducir_dragones'];
        $_SESSION['color_favorito'] = $_POST['color_favorito'];
        $_SESSION['habilidad_numero'] = $_POST['habilidad_numero'];
        $_SESSION['fecha_aventura'] = $_POST['fecha_aventura'];

        $clases = ['Guerrero', 'Mago', 'Pícaro', 'Clérigo'];
        $armas = ['Espada', 'Báculo mágico', 'Daga', 'Martillo de guerra'];
        $_SESSION['clase'] = $clases[array_rand($clases)];
        $_SESSION['arma'] = $armas[array_rand($armas)];

        header("Location: pagina3.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Atributos de tu raza - D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: url('imagenesDYD/Fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
            color: #f5f5f5;
            margin: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .box {
            background-color: #3a2e2a;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
            width: 600px;
            margin-bottom: 30px;
        }

        h1, h2 {
            font-family: 'Cinzel', serif;
            color: #ffd700;
            margin-bottom: 15px;
        }

        ul, p, label {
            font-size: 1.1em;
            line-height: 1.6em;
        }

        .form-container {
            text-align: left;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #888;
            background-color: #f8f8f8;
            color: #000;
        }

        input[type="color"]{
            height:38px;
            width: 103.5%;
            padding: 5px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 4px;
            border: 1px solid #888;
            background-color: #f8f8f8;
            color: #000;
        }

        button {
            background-color: #6b4226;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #52301e;
        }

        .error-message {
            color: #ff4d4d;
            margin-top: 10px;
        }

        input[type="radio"] {
            margin-right: 8px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <div class="box">
        <h1>Descubre tu raza en D&D</h1>
        <p>En D&D, las siguientes clases tienen habilidades y armas únicas:</p>
        <ul>
            <li><strong>Guerrero:</strong> Maestro en combate, usa espadas y escudos.</li>
            <li><strong>Mago:</strong> Usuario de magia, emplea báculos y grimorios.</li>
            <li><strong>Pícaro:</strong> Especialista en sigilo, utiliza dagas.</li>
            <li><strong>Clérigo:</strong> Protector divino, maneja martillos de guerra y magia sanadora.</li>
        </ul>
    </div>

    <div class="box">
        <h2>Responde las siguientes preguntas, <?php echo htmlspecialchars($nombre_personaje); ?> el <?php echo htmlspecialchars($raza_personaje); ?></h2>

        <?php if (!empty($errores)): ?>
            <ul class="error-message">
                <?php foreach ($errores as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" class="form-container">
            <label>¿Te gusta seducir dragones?</label>
            <div class="radio-group">
                <label><input type="radio" name="seducir_dragones" value="sí">Sí</label>
                <label><input type="radio" name="seducir_dragones" value="no">No</label>
            </div>

            <label for="color_favorito">¿Cuál es tu color favorito en combate?</label>
            <input type="color" id="color_favorito" name="color_favorito" required>

            <label for="habilidad_numero">¿Qué tan fuerte crees que eres?</label>
            <input type="number" id="habilidad_numero" name="habilidad_numero" min="1" max="20" required>

            <label for="fecha_aventura">¿Cuándo estás listo para tu próxima aventura?</label>
            <input type="date" id="fecha_aventura" name="fecha_aventura" required>

            <button type="submit">Continuar</button>
        </form>
    </div>
</body>
</html>
