<?php
require_once("../includes/php/session.php");

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=sigrep',
        'root',
        '', // Agrega tu contraseña aquí si es necesario
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );

    if (array_key_exists('token', $_GET)) {
        $sql = "SELECT codigo, user_name, nombre_f FROM users WHERE token = ?";
        $st = $pdo->prepare($sql);
        $st->execute([$_GET['token']]);
        $result = $st->fetch(PDO::FETCH_ASSOC);

        if ($result) {

            $sql = "UPDATE users SET token = null WHERE codigo = ?";
            $st = $pdo->prepare($sql);
            $st->execute([$result['codigo']]);            
?>
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <!-- Boxicons CSS -->
                <!-- jQuery -->
                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
                <!-- jQuery UI -->
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
                <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
                <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
                <link rel="stylesheet" href="css/main.css">
                <title>Nueva contraseña</title>
            </head>

            <body>
                <div class="session">
                    <div class="left">

                    </div>
                    <form action="recuperar.php" class="log-in" autocomplete="off" method="POST" onsubmit="return validarFormulario()">
                        <div class="dark-mode start-theme-mode">
                            <input type="checkbox" id="theme-toggle" hidden>
                            <label for="theme-toggle" class="theme-toggle">
                                <i class="bx bx-sun"></i>
                                <i class="bx bx-moon"></i>
                            </label>
                        </div>
                        <h4 class="h4-font-size-r">BIENVENIDO<span><br><?php echo htmlspecialchars($result['nombre_f']); ?></span></h4>
                        <p>Escribe tu nueva contraseña.</p>
                        <div class="floating-label">
                            <input type="hidden" value="<?php echo $result['codigo']; ?>" name="uid" />
                            <input placeholder="CONTRASEÑA" type="password" name="user_pass" id="user_pass" onkeyup="validarContrasena()" autocomplete="off">
                            <label for="user_pass">CONTRASEÑA:</label>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                    <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0 1 12 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 0 1 3.498 1.307 4.491 4.491 0 0 1 1.307 3.497A4.49 4.49 0 0 1 21.75 12a4.49 4.49 0 0 1-1.549 3.397 4.491 4.491 0 0 1-1.307 3.497 4.491 4.491 0 0 1-3.497 1.307A4.49 4.49 0 0 1 12 21.75a4.49 4.49 0 0 1-3.397-1.549 4.49 4.49 0 0 1-3.498-1.306 4.491 4.491 0 0 1-1.307-3.498A4.49 4.49 0 0 1 2.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 0 1 1.307-3.497 4.49 4.49 0 0 1 3.497-1.307Zm7.007 6.387a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <span id="span" class="toggle" onclick="togglePassword(this)"></span>
                        </div>

                        <div id="criterios" class="criterios-container">
                            <h4>Requisitos de contraseña</h4>
                            <ul class="criterios-list">
                                <li>
                                    <span id="valid_largo" class="icon success">&#10003;</span>
                                    <span id="invalid_largo" class="icon error">&#10007;</span>
                                    Entre 8 y 10 caracteres
                                </li>
                                <li>
                                    <span id="valid_decimal" class="icon success">&#10003;</span>
                                    <span id="invalid_decimal" class="icon error">&#10007;</span>
                                    Debe contener números
                                </li>
                                <li>
                                    <span id="valid_mayuscula" class="icon success">&#10003;</span>
                                    <span id="invalid_mayuscula" class="icon error">&#10007;</span>
                                    Al menos una letra mayúscula
                                </li>
                                <li>
                                    <span id="valid_minuscula" class="icon success">&#10003;</span>
                                    <span id="invalid_minuscula" class="icon error">&#10007;</span>
                                    Al menos una letra minúscula
                                </li>
                                <li>
                                    <span id="valid_caracter" class="icon success">&#10003;</span>
                                    <span id="invalid_caracter" class="icon error">&#10007;</span>
                                    Al menos un carácter especial como @ # ! . - ¿ ?
                                </li>
                            </ul>
                        </div>

                        <button class="send-login" type="submit">RECUPERAR</button>
                    </form>
                </div>
                <script src="js/script.js"></script>
            </body>

            </html>
<?php
        } else {
            $_SESSION['flash'] = [
                'tipo' => 'warning',
                'titulo' => 'Token inválido',
                'mensaje' => 'El enlace de recuperación es inválido o ha expirado.'
            ];
            header("Location: ../recovery");
        }
    } elseif (array_key_exists('uid', $_POST)) {
        $user_pass = $_POST['user_pass'];
        $uid = $_POST['uid'];

        // Generar el hash de la contraseña
        $hashedPassword = password_hash($user_pass, PASSWORD_DEFAULT);

        $sqlUpdatePassword = "UPDATE users SET user_pass = :hashedPassword WHERE codigo = :uid";
        $stUpdatePassword = $pdo->prepare($sqlUpdatePassword);
        $stUpdatePassword->bindParam(':hashedPassword', $hashedPassword, PDO::PARAM_STR);
        $stUpdatePassword->bindParam(':uid', $uid, PDO::PARAM_INT);
        $stUpdatePassword->execute();

        $sqlUpdateIntentos = "UPDATE users SET intentos_fallidos = 0 WHERE codigo = :uid";
        $stUpdateIntentos = $pdo->prepare($sqlUpdateIntentos);
        $stUpdateIntentos->bindParam(':uid', $uid, PDO::PARAM_INT);
        $stUpdateIntentos->execute();

        $sqlUnBlock = "UPDATE users SET bloqueado = 0 WHERE codigo = :uid";
        $stUnBlock = $pdo->prepare($sqlUnBlock);
        $stUnBlock->bindParam(':uid', $uid, PDO::PARAM_INT);
        $stUnBlock->execute();


        $_SESSION['flash'] = [
            'tipo' => 'success',
            'titulo' => 'Contraseña actualizada',
            'mensaje' => 'Tu nueva contraseña ha sido registrada exitosamente. Ya puedes iniciar sesión.'
        ];

        header("Location: ../");
    } else {
        $_SESSION['flash'] = [
        'tipo' => 'error',
        'titulo' => 'Error de base de datos',
        'mensaje' => 'Error al conectar o ejecutar la consulta: '
    ];

        header("Location: ../recovery");
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>