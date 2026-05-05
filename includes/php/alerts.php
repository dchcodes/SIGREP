<?php if (isset($_SESSION['flash'])): ?>
    <script>
        <?php if (isset($_SESSION['flash']['mensajes']) && is_array($_SESSION['flash']['mensajes'])): ?>
            <?php foreach ($_SESSION['flash']['mensajes'] as $mensaje): ?>
                iziToast.<?= $_SESSION['flash']['tipo'] ?>({
                    title: '<?= addslashes($_SESSION['flash']['titulo']) ?>',
                    message: '<?= addslashes($mensaje) ?>',
                    position: '<?= $toastPosition ?? 'bottomRight' ?>',
                    timeout: 10000
                });
            <?php endforeach; ?>
        <?php else: ?>
            iziToast.<?= $_SESSION['flash']['tipo'] ?>({
                title: '<?= addslashes($_SESSION['flash']['titulo']) ?>',
                message: '<?= addslashes($_SESSION['flash']['mensaje']) ?>',
                position: '<?= $toastPosition ?? 'bottomRight' ?>',
                timeout: 5000
            });
        <?php endif; ?>
    </script>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>