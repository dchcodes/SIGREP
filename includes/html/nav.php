<nav>
    <div class="logo">
        <i class="bx bx-menu menu-icon"></i>
        <a class="back-dashboard" href="<?= BASE_URL ?>dashboard">
            <span class="logo-name">
                SIGREP <img src="<?= BASE_URL ?>assets/logo.png" width="20" height="20" alt="">
            </span>
        </a>
    </div>
    <div class="sidebar">
        <div class="logo close-btn">
            <i class="bx bx-x menu-icon"></i>
            <span class="logo-name">
                SIGREP <img src="<?= BASE_URL ?>assets/logo.png" width="20" height="20" alt="">
            </span>
        </div>
        <div class="sidebar-content">
            <ul class="lists">
                <li class="list">
                    <a href="<?= BASE_URL ?>dashboard" class="nav-link">
                        <i class="bx bx-home-alt icon"></i>
                        <span class="link">DASHBOARD</span>
                    </a>
                </li>
                <?php if (in_array('reemplazos', $modulos_user)) { ?>
                    <li class="list">
                        <a href="<?= BASE_URL ?>module/reemplazos" class="nav-link">
                            <i class="bx bx-group icon"></i>
                            <span class="link">REEMPLAZOS</span>
                        </a>
                    </li>
                <?php } ?>
                <?php if (in_array($user_rol, $roles_autorizados_admin)) { ?>

                    <?php if (in_array('solicitudes_reemplazos', $modulos_admin)) { ?>
                        <li class="list">
                            <a href="<?= BASE_URL ?>admin/solicitudes_reemplazos" class="nav-link">
                                <i class="bx bx-group icon"></i>
                                <span class="link">SOLICITUDES DE REEMPLAZOS</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('administracion_del_sistema', $modulos_admin)) { ?>
                        <li class="list">
                            <a href="<?= BASE_URL ?>admin/manager" class="nav-link">
                                <i class='bx bx-grid-alt icon'></i>
                                <span class="link">ADMINISTRACION</span>
                            </a>
                        </li>
                    <?php } ?>
                <?php } ?>
            </ul>
            <div class="bottom-content">
                <li class="list">

                </li>
                <li class="list">
                    <a href="#" class="nav-link">
                        <i class="bx bx-user icon"></i>
                        <span class="link">Perfil</span>
                    </a>
                </li>
                <li class="list">
                    <a onclick="cierra_sistema()" class="nav-link">
                        <i class='bx bx-power-off icon'></i>
                        <span class="link">Cerrar</span>
                    </a>
                </li>
            </div>
        </div>
    </div>
    <div class="custom-dropdown-toggle">
        <div class="dropdown-container">
            <button
                class="dropdown-button"
                type="button"
                aria-haspopup="true"
                aria-expanded="false"
                aria-controls="dropdown-menu">
                <span><i class="fa fa-user"></i></span>
            </button>
            <div
                class="dropdown-menu"
                id="dropdown-menu"
                role="menu"
                aria-labelledby="dropdown-button"
                aria-expanded="false">
                <div class="menu-header">
                    <p class="menu-info"><?= $user_id ?></p>
                    <p class="menu-email"><?= $user_email ?></p>
                </div>
                <div class="menu-items">
                    <a href="" class="menu-item" target="_blank">
                        <span class="menu-text">ADMINISTRACIÓN</span>
                        <i class='bx bxs-user-badge'></i>
                    </a>
                    <a href="" class="menu-item" target="_blank">
                        <span class="menu-text">CONFIGURACIÓN</span>
                        <i class='bx bxs-cog'></i>
                    </a>
                </div>
                <div class="menu-items">
                    <a href="#" class="menu-item">
                        <span class="menu-text">Perfil</span>
                        <i class='bx bxs-user-detail'></i>
                    </a>
                </div>
                <div class="menu-footer">
                    <a onclick="cierra_sistema()" class="menu-item">Cerrar</a>
                </div>
            </div>
        </div>

        <div class="dark-mode">
            <input type="checkbox" id="theme-toggle" hidden>
            <label for="theme-toggle" class="theme-toggle">
                <i class="bx bx-sun"></i>
                <i class="bx bx-moon"></i>
            </label>
        </div>
    </div>
</nav>
<section class="overlay"></section>