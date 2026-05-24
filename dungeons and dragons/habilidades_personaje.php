<?php
session_start();

if (!isset($_SESSION['nombre_personaje']) || !isset($_SESSION['raza']) || !isset($_SESSION['clase'])) {
    header("Location: index.php");
    exit();
}

$nombre_personaje = $_SESSION['nombre_personaje'];
$raza_personaje = $_SESSION['raza'];
$clase_personaje = $_SESSION['clase'];

$habilidades = [
    'Acrobacias',
    'Atletismo',
    'Conocimiento arcano',
    'Intimidación',
    'Persuasión',
    'Sigilo',
    'Supervivencia',
    'Percepción',
    'Historia',
    'Medicina'
];

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['habilidades'])) {
        $seleccionadas = $_POST['habilidades'];

        if (count($seleccionadas) >= 4 && count($seleccionadas) <= 8) {
            $habilidades_valoradas = [];
            foreach ($seleccionadas as $habilidad) {
                $habilidades_valoradas[$habilidad] = rand(2, 5);
            }
            $_SESSION['habilidades_finales'] = $habilidades_valoradas;

            header("Location: resultado.php");
            exit();
        } else {
            $error = "Por favor, selecciona entre 4 y 8 habilidades.";
        }
    } else {
        $error = "Debes seleccionar al menos 4 habilidades.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Selecciona tus Habilidades - D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <?php include __DIR__ . '/react-assets.php'; render_react_assets(); ?>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: url('imagenesDYD/Fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #f5f5f5;
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-box {
            background-color: #3a2e2a;
            border-radius: 15px;
            padding: 30px;
            width: 600px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #ffd700;
            text-align: center;
        }

        p {
            font-size: 1.1em;
            margin-top: 10px;
        }

        .error {
            color: #ff4d4d;
            font-weight: bold;
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        label {
            display: inline-block;
            margin-bottom: 8px;
            font-size: 1em;
        }

        input[type="checkbox"] {
            margin-right: 10px;
        }

        input[type="submit"] {
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #6b4226;
            color: white;
            font-weight: bold;
            font-size: 1em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #52301e;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2><?php echo htmlspecialchars($nombre_personaje); ?> el <?php echo htmlspecialchars($raza_personaje); ?> <?php echo htmlspecialchars($clase_personaje); ?></h2>

        <p>¡Valiente héroe! El destino de tu personaje está a un paso de forjarse. Selecciona sabiamente entre 4 y 8 habilidades legendarias que definirán su gloria, poder y legado en este vasto mundo de aventuras.
            ¡Que las estrellas guíen tu elección y te lleven a la grandeza!</p>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <!--
            Punto de montaje del componente React <SkillSelector />.
            Los datos viajan del back al cliente vía data-* (es JSON, así que
            usamos htmlspecialchars en modo ENT_QUOTES para no romper comillas).
        -->
        <div
            id="skill-selector-root"
            data-skills="<?php echo htmlspecialchars(json_encode($habilidades), ENT_QUOTES, 'UTF-8'); ?>"
            data-min="4"
            data-max="8"
        ></div>

        <!-- Fallback si JS está desactivado: mismo form que tenías antes -->
        <noscript>
            <form method="POST">
                <?php foreach ($habilidades as $habilidad): ?>
                    <input type="checkbox" name="habilidades[]" value="<?php echo $habilidad; ?>">
                    <label><?php echo $habilidad; ?></label><br>
                <?php endforeach; ?>
                <input type="submit" value="Finalizar creación">
            </form>
        </noscript>
    </div>
</body>
</html>
