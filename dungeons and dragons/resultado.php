<?php
session_start();

if (!isset($_SESSION['nombre_personaje'], $_SESSION['raza'], $_SESSION['clase'], $_SESSION['atributos'], $_SESSION['arma'])) {
    header("Location: index.php");
    exit();
}

$habilidades_personaje = $_SESSION['habilidades_finales'] ?? $_SESSION['habilidades'] ?? null;
if (!$habilidades_personaje) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION['nombre_personaje'];
$raza = $_SESSION['raza'];
$clase = $_SESSION['clase'];
$arma = $_SESSION['arma'];
$atributos = $_SESSION['atributos'];

$imagenes = [
    'Humano' => 'imagenesDYD/Humano.jpg',
    'Elfo' => 'imagenesDYD/Elfo.jpg',
    'Enano' => 'imagenesDYD/Enano.jpg',
    'Mediano' => 'imagenesDYD/Mediano.jpg'
];
$imagen = $imagenes[$raza] ?? 'imagenesDYD/default.jpg';

$trasfondo = "$nombre, un $raza $clase, nació en una aldea remota donde las dificultades de la vida lo forjaron como un individuo resiliente. Tras eventos trascendentales, desarrolló habilidades únicas y adoptó su rol en la lucha por un mundo mejor.";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Héroe en D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <?php include __DIR__ . '/react-assets.php'; render_react_assets(); ?>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            margin: 0;
            background: url('imagenesDYD/Final.jpg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
            color: #f5f5f5;
        }
        header {
            background-color: #6b4226;
            padding: 20px;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-family: 'Cinzel', serif;
            font-size: 2.5em;
            color: #ffd700;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background-color: #3a2e2a;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
            padding: 30px;
        }
        .profile-img {
            float: right;
            width: 200px;
            border-radius: 10px;
            margin-left: 20px;
        }
        .trasfondo {
            font-size: 1.1em;
            line-height: 1.6em;
        }
        h2 {
            color: #ffd700;
            font-family: 'Cinzel', serif;
            margin-top: 40px;
        }
        table {
            width: 100%;
            margin-top: 15px;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #555;
        }
        th {
            background-color: #6b4226;
            color: #fff;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #2d2421;
        }
        .arma {
            font-size: 1.2em;
            margin-top: 10px;
            color: #e6b800;
        }
        footer {
            font-family: 'Cinzel', serif;
            text-align: center;
            margin-top: 40px;
            margin-bottom: 40px;
            font-size: 0.9em;
            color: #000; 
        }
    </style>
</head>
<body>
    <header>
        <h1>Héroe de Dungeons & Dragons</h1>
    </header>

    <!--
        Punto de montaje del componente React <CharacterCard />.
        Pasamos los datos del personaje como JSON en data-attributes.
        Usamos ENT_QUOTES para que las comillas no rompan el HTML.
    -->
    <div
        id="character-card-root"
        data-name="<?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?>"
        data-race="<?php echo htmlspecialchars($raza, ENT_QUOTES, 'UTF-8'); ?>"
        data-class="<?php echo htmlspecialchars($clase, ENT_QUOTES, 'UTF-8'); ?>"
        data-weapon="<?php echo htmlspecialchars($arma, ENT_QUOTES, 'UTF-8'); ?>"
        data-image="<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>"
        data-attributes="<?php echo htmlspecialchars(json_encode($atributos, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
        data-skills="<?php echo htmlspecialchars(json_encode($habilidades_personaje, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"
    ></div>

    <!-- Fallback sin JS: la versión clásica que ya tenías -->
    <noscript>
        <div class="container">
            <img src="<?php echo $imagen; ?>" alt="Imagen de <?php echo $raza; ?>" class="profile-img">
            <div class="trasfondo">
                <p><?php echo $trasfondo; ?></p>
                <p class="arma"><strong>Arma principal:</strong> <?php echo htmlspecialchars($arma); ?></p>
            </div>

            <h2>Atributos</h2>
            <table>
                <thead><tr><th>Atributo</th><th>Valor</th></tr></thead>
                <tbody>
                    <?php foreach ($atributos as $atributo => $valor): ?>
                        <tr><td><?php echo $atributo; ?></td><td><?php echo $valor; ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h2>Habilidades</h2>
            <table>
                <thead><tr><th>Habilidad</th><th>Valor</th></tr></thead>
                <tbody>
                    <?php foreach ($habilidades_personaje as $habilidad => $valor): ?>
                        <tr><td><?php echo $habilidad; ?></td><td><?php echo $valor; ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </noscript>

    <footer>
        Creado por el sistema de forja de héroes de D&D. Junto con Lorena Tajuelo y Raúl Martínez. ✨
    </footer>
</body>
</html>
