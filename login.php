<?php
session_start();
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $clave = $_POST['clave'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error en prepare(): " . $conn->error);
    }
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($clave, $row['clave'])) {
            $_SESSION['usuario'] = $row['usuario'];
            header('Location: index.php');
            exit;
        }
    }
    $error = "Usuario o contraseña incorrectos.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - La Rubia</title>
    <style>
        /* El mismo CSS cálido y elegante de antes */
        @import url('https://fonts.googleapis.com/css2?family=Great+Vibes&family=Roboto&display=swap');
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #a0522d, #f5f0e6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #3e2f1c;
        }
        .login-container {
            background: #f5f0e6;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        .login-container h2 {
            font-family: 'Great Vibes', cursive;
            font-size: 3rem;
            margin-bottom: 20px;
            color: #8b4513;
            letter-spacing: 2px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            text-align: left;
        }
        input[type="text"],
        input[type="password"] {
            padding: 12px 15px;
            border: 2px solid #d2b48c;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #a0522d;
            outline: none;
        }
        button {
            background-color: #a0522d;
            color: #fff;
            font-weight: 700;
            padding: 14px 0;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
            letter-spacing: 1.2px;
        }
        button:hover {
            background-color: #8b3e12;
        }
        .error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>La Rubia</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" autocomplete="off">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" value="demo" required />

            <label for="clave">Clave</label>
            <input type="password" id="clave" name="clave" required />

            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
