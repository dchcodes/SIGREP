<?php
require_once("../includes/php/session.php");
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
    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <link rel="stylesheet" href="css/main.css">
    <title>Recuperar contraseña</title>
</head>

<body>
    <?php
    $toastPosition = 'topCenter';
    include '../includes/php/alerts.php';
    ?>

    <div class="session">
        <div class="left">

        </div>
        <form action="recuperacion.php" class="log-in" autocomplete="off" method="POST">
            <div class="dark-mode start-theme-mode">
                <input type="checkbox" id="theme-toggle" hidden>
                <label for="theme-toggle" class="theme-toggle">
                    <i class="bx bx-sun"></i>
                    <i class="bx bx-moon"></i>
                </label>
            </div>
            <h4 class="h4-font-size">RECUPERACIÓN <br> DE <span>CONTRASEÑA</span><span class="icon-lock"><i class='bx bxs-lock-alt'></i></span></h4>
            <p class="p-font-size">Si deseas recuperar tu contraseña ingresa tu nombre de usuario.</p>
            <div class="floating-label">
                <input placeholder="USUARIO" type="text" name="user_name" id="user_name" autocomplete="off">
                <label for="user_name">USUARIO:</label>
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <button class="send-login" type="submit">RECUPERAR</button>
            <a href="../" class="discrete">VOLVER</a>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>

</html>