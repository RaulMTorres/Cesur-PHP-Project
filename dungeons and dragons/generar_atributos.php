<?php
session_start();

if (!isset($_SESSION['nombre_personaje']) || !isset($_SESSION['raza']) || !isset($_SESSION['clase'])) {
    header("Location: index.php");
    exit();
}

$nombre_personaje = $_SESSION['nombre_personaje'];
$raza_personaje = $_SESSION['raza'];
$clase_personaje = $_SESSION['clase'];

$bonificaciones = [
    'Humano' => ['Fuerza' => 1, 'Destreza' => 1, 'Constitución' => 1, 'Inteligencia' => 1, 'Sabiduría' => 1, 'Carisma' => 1],
    'Elfo' => ['Fuerza' => 0, 'Destreza' => 2, 'Constitución' => 0, 'Inteligencia' => 1, 'Sabiduría' => 0, 'Carisma' => 0],
    'Enano' => ['Fuerza' => 2, 'Destreza' => 0, 'Constitución' => 2, 'Inteligencia' => 0, 'Sabiduría' => 0, 'Carisma' => 0],
    'Mediano' => ['Fuerza' => 0, 'Destreza' => 2, 'Constitución' => 0, 'Inteligencia' => 0, 'Sabiduría' => 1, 'Carisma' => 0]
];

$atributos = ['Fuerza', 'Destreza', 'Constitución', 'Inteligencia', 'Sabiduría', 'Carisma'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generar'])) {
    $valores_atributos = [];
    foreach ($atributos as $atributo) {
        $valor_base = rand(3, 18);
        $bonus_raza = $bonificaciones[$raza_personaje][$atributo] ?? 0;
        $valores_atributos[$atributo] = $valor_base + $bonus_raza;
    }

    $_SESSION['atributos'] = $valores_atributos;

    header("Location: pagina4.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empezar aventura - D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background: url('imagenesDYD/Fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #f5f5f5;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background-color: #3a2e2a;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
            text-align: center;
            width: 600px;
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #ffd700;
            margin-bottom: 15px;
        }

        p {
            text-align: center;
            font-size: 1.2em;
            line-height: 1.6em;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <div class="box">
        <h2><?php echo htmlspecialchars($nombre_personaje); ?> el <?php echo htmlspecialchars($raza_personaje); ?> <?php echo htmlspecialchars($clase_personaje); ?></h2>
        <p>¡Valiente aventurero! Al hacer clic en el botón sagrado, los poderes ancestrales se despertarán para esculpir tus atributos heroicos.
            <br>Los dones únicos de tu raza se unirán a tu destino, otorgándote fuerzas y habilidades más allá de lo imaginable.
            ¡Adelante, da el primer paso hacia la gloria!</p>
        <form method="POST">
            <button type="submit" name="generar">Generar atributos</button>
        </form>
    </div>
</body>
</html>
