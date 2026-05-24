<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['nombre_personaje'])) {
        $nombre_personaje = htmlspecialchars($_POST['nombre_personaje']);
        setcookie("nombre_personaje", $nombre_personaje, time() + 3600, "/");
        $_SESSION['nombre_personaje'] = $nombre_personaje;
        header("Location: pagina1.php");
        exit();
    } else {
        $error = "Por favor, ingresa un nombre para tu personaje.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Forja tu héroe - D&D</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background: url('imagenesDYD/Fondo.jpg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
            color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background-color: rgba(58, 46, 42, 0.9);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
            text-align: center;
            width: 400px;
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #ffd700;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #e6e6e6;
        }

        input[type="text"] {
            padding: 12px;
            width: 90%;
            border-radius: 8px;
            border: 1px solid #aaa;
            margin-bottom: 20px;
            background-color: #f8f8f8;
        }

        input[type="submit"] {
            padding: 12px 24px;
            background-color: #6b4226;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #52301e;
        }

        .error {
            color: #ff4d4d;
            margin-bottom: 15px;
        }

        footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9em;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Forja tu héroe</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label for="nombre_personaje">Nombre del personaje:</label>
            <input type="text" id="nombre_personaje" name="nombre_personaje" placeholder="Ej: Aragorn" required>
            <input type="submit" value="Comenzar aventura">
        </form>
    </div>
</body>
</html>
