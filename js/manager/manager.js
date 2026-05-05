// Ventana modals
async function abrirModal(id) {
    try {
        const response = await fetch('/sistema/includes/php/info_user.php');
        const data = await response.json();

        const rol = data.rol;
        if (!rol) {
            return alert("No se pudo obtener el rol del usuario.");
        }

        const estadosPorRol = {
            usuario: ["MANAGER OPCIÓN 1", "MANAGER OPCIÓN 2", "MANAGER OPCIÓN 3"],
            administrador: ["MANAGER OPCIÓN 1", "MANAGER OPCIÓN 2", "MANAGER OPCIÓN 3"]
        };

        const estados = estadosPorRol[rol] || [];
        const opcionesHTML = [
            `<option selected disabled>SELECCIONE UNA OPCIÓN</option>`,
            ...estados.map(estado => `<option value="${estado}">${estado}</option>`)
        ].join("");

        const formularioHTML = `
            <form action="../../controllers/" autocomplete="off" method="POST" enctype="multipart/form-data">
                <div class="container-form no-class">             
                    <input type="hidden" name="id" value="${id}">
                    <div class="field">
                        <select name="estado" required>
                            ${opcionesHTML}
                        </select>
                    </div>                    
                    <div class="field">
                        <textarea type="text" placeholder="OBSERVACIONES" name="observaciones" rows="4"></textarea>
                    </div>
                    <div class="field">
                        <button type="submit" class="btn-send">ENVIAR</button>
                    </div>                                          
                </div>
            </form>            
        `;

        const modal = document.getElementById("myModal");
        document.getElementById("contenidoModal").innerHTML = formularioHTML;
        modal.classList.add("show");
    } catch (error) {
        console.error("Error al obtener rol:", error);
        alert("Hubo un error al cargar el formulario.");
    }
}

function cerrarModal() {
    const modal = document.getElementById("myModal");
    const container = modal.querySelector(".modal-container");

    if (!container) return;

    container.style.animation = "fadeOut 0.1s ease forwards";

    setTimeout(() => {
        modal.classList.remove("show");
        container.style.animation = "";
        document.getElementById("contenidoModal").innerHTML = "";
    }, 400);
}

document.addEventListener("DOMContentLoaded", () => {
    const closeButton = document.querySelector("#myModal .button-close-modal.is-ghost");
    if (closeButton) {
        closeButton.addEventListener("click", cerrarModal);
    }
});

function openPermission(userId) {
    fetch(`../../source/manager/getPermissions.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                iziToast.error({
                    title: 'Error',
                    message: data.error,
                    position: 'bottomLeft'
                });
                return;
            }

            function renderModuleCheckboxes(modulos, userModulos, inputName) {
                return modulos.map(mod => {
                    const checked = userModulos.includes(mod.id.toString()) ? "checked" : "";
                    return `
                        <label class="perm-checkbox-item">
                            <input type="checkbox" class="ui-checkbox" name="${inputName}[]" value="${mod.id}" ${checked}>
                            <span class="perm-checkbox-label">${mod.descripcion}</span>
                        </label>`;
                }).join('');
            }

            let contentHtml = `
            <div class="perm-card">
                <h2 class="perm-header">
                Permisos Asociados: <br>
                <p class="perm-user">${userId}</p>
                </h2>

                <form id="permissionsForm" class="perm-form">

                <!-- Módulos de Administradores -->
                <div class="perm-section">
                    <h3 class="perm-subtitle">Módulos de Administradores</h3>
                    <div class="perm-select-all">
                    <label class="perm-checkbox-item">
                        <input type="checkbox" class="ui-checkbox" id="selectAllAdmin"> 
                        <span class="perm-checkbox-label">Seleccionar todos</span>
                    </label>
                    <hr>
                    </div>
                    <div class="perm-checkbox-list">
                    ${renderModuleCheckboxes(data.admin_modulos, data.admin_modulos_user, 'admin_modulos')}
                    </div>
                </div>

                <!-- Módulos de Usuario -->
                <div class="perm-section">
                    <h3 class="perm-subtitle">Módulos de Usuario</h3>
                    <div class="perm-select-all">
                    <label class="perm-checkbox-item">
                        <input type="checkbox" class="ui-checkbox" id="selectAllUser">
                        <span class="perm-checkbox-label">Seleccionar todos</span>
                    </label>
                    <hr>
                    </div>
                    <div class="perm-checkbox-list">
                    ${renderModuleCheckboxes(data.user_modulos, data.user_modulos_user, 'user_modulos')}
                    </div>
                </div>

                <input type="hidden" name="id" value="${userId}">

                <div class="perm-actions">
                    <button type="submit" class="perm-btn primary">Guardar</button>
                </div>
                </form>
            </div>
            `;


            openPanel(contentHtml); // ← INTEGRADO A LA LÓGICA COMÚN

            // Lógica de checkboxes "seleccionar todos"
            const selectAllAdmin = document.getElementById('selectAllAdmin');
            if (selectAllAdmin) {
                selectAllAdmin.addEventListener('change', (e) => {
                    document.querySelectorAll('input[name="admin_modulos[]"]').forEach(cb => cb.checked = e.target.checked);
                });
            }

            const selectAllUser = document.getElementById('selectAllUser');
            if (selectAllUser) {
                selectAllUser.addEventListener('change', (e) => {
                    document.querySelectorAll('input[name="user_modulos[]"]').forEach(cb => cb.checked = e.target.checked);
                });
            }

            // Mantener sincronizado "seleccionar todos" (admin)
            document.querySelectorAll('input[name="admin_modulos[]"]').forEach(cb => {
                cb.addEventListener('change', () => {
                    const all = document.querySelectorAll('input[name="admin_modulos[]"]');
                    document.getElementById('selectAllAdmin').checked = Array.from(all).every(c => c.checked);
                });
            });

            // Mantener sincronizado "seleccionar todos" (user)
            document.querySelectorAll('input[name="user_modulos[]"]').forEach(cb => {
                cb.addEventListener('change', () => {
                    const all = document.querySelectorAll('input[name="user_modulos[]"]');
                    document.getElementById('selectAllUser').checked = Array.from(all).every(c => c.checked);
                });
            });

            // Manejo de envío del formulario
            document.getElementById('permissionsForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);

                const payload = {
                    id: formData.get('id'),
                    admin_modulos: formData.getAll('admin_modulos[]'),
                    user_modulos: formData.getAll('user_modulos[]')
                };

                fetch('../../source/manager/savePermissions.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                    .then(res => res.json())
                    .then(resp => {
                        if (resp.success) {
                            iziToast.success({
                                title: 'Éxito',
                                message: resp.message,
                                position: 'bottomLeft'
                            });
                        } else {
                            iziToast.error({
                                title: 'Error',
                                message: resp.error || 'No se pudo guardar los permisos.',
                                position: 'bottomLeft'
                            });
                        }
                    })
                    .catch(() => {
                        iziToast.error({
                            title: 'Error de conexión',
                            message: 'No se pudo conectar con el servidor.',
                            position: 'bottomLeft'
                        });
                    });
            });
        })
        .catch(err => {
            iziToast.error({
                title: 'Error',
                message: 'Error al cargar permisos.',
                position: 'bottomLeft'
            });
            console.error(err);
        });
}

// Exportar funciones globales para uso externo
window.openPermission = openPermission;