<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sesión caducada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
    </style>
</head>

<body>

    <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
    <script>
        const rutaRedireccion = '<?= $rutaRedireccion ?>';

        iziToast.error({
            title: '<?= $titulo ?>',
            message: '<?= $mensaje ?>',
            overlay: true,
            position: 'topCenter',
            timeout: 4000,
            transitionOut: 'fadeOut',
            transitionOutMobile: 'fadeOut',
            pauseOnHover: false,
            onClosing: function() {
                window.location.href = rutaRedireccion;
            }
        });

        // Redirección automática después del timeout
        setTimeout(() => {
            window.location.href = rutaRedireccion;
        }, 4000);
    </script>

</body>

</html>