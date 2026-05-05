// Ventana modal
async function abrirModal(id) {
  try {
    const response = await fetch(
      `/sigrep/source/reemplazos/getReplace.php?id=${id}`,
    );
    const data = await response.json();

    if (data.error) {
      alert(data.error);
      return;
    }

    const reemplazo = data.reemplazo;

    const formularioHTML = `
        <form action="../../controllers/reemplazos/updateReplaceControl.php" method="POST">

            <input type="hidden" name="id" value="${reemplazo.id}">

            <div class="container-form no-class">

                <div class="field">
                    <div class="label color-1">RUT DE FUNCIONARIO:</div>
                    <input type="text" name="dni_reemplazo" value="${reemplazo.dni_reemplazo || ""}" placeholder="DNI REEMPLAZO">
                </div>

                <div class="field">
                    <div class="label color-1">NOMBRE DE FUNCIONARIO:</div>
                    <input type="text" name="name_reemplazo" value="${reemplazo.name_reemplazo || ""}" placeholder="NOMBRE REEMPLAZO">
                </div>

                <div class="field">
                    <div class="label color-1">PLANTA DEL FUNCIONARIO:</div>
                    <input type="text" name="planta_reemplazo" value="${reemplazo.planta_reemplazo || ""}" placeholder="PLANTA">
                </div>

                <div class="field">
                    <div class="label color-1">UNIDAD DEL FUNCIONARIO:</div>
                    <input type="text" name="unidad_reemplazo" value="${reemplazo.unidad_reemplazo || ""}" placeholder="UNIDAD">
                </div>

                <div class="field">
                    <div class="label color-1">CALIDAD CONTRACTUAL DEL FUNCIONARIO:</div>
                    <input type="text" name="calidad_reemplazo" value="${reemplazo.calidad_reemplazo || ""}" placeholder="CALIDAD">
                </div>

                <div class="field">
                    <div class="label color-2">MOTIVO DEL REEMPLAZO:</div>
                    <input type="text" name="motivo_reemplazo" value="${reemplazo.motivo_reemplazo || ""}" placeholder="MOTIVO REEMPLAZO">
                </div>

                <div class="field">
                    <div class="label color-2">FECHA DE INICIO DEL REEMPLAZO:</div>
                    <input type="date" name="desde_reemplazo" value="${reemplazo.desde_reemplazo || ""}" placeholder="DESDE">
                </div>

                <div class="field">
                    <div class="label color-2">FECHA DE TERMINO DEL REEMPLAZO:</div>
                    <input type="date" name="hasta_reemplazo" value="${reemplazo.hasta_reemplazo || ""}" placeholder="HASTA">
                </div>

                <div class="field">
                    <div class="label color-2">DIAS SOLICITADOS:</div>
                    <input type="text" name="dias_solicitados" value="${reemplazo.dias_solicitados || ""}" placeholder="DIAS SOLICITADOS">
                </div>

                <div class="field">
                    <div class="label color-3">RUT DEL REEMPLAZANTE:</div>
                    <input type="text" name="dni_reemplazante" value="${reemplazo.dni_reemplazante || ""}" placeholder="DNI REEMPLAZANTE">
                </div>

                <div class="field">
                    <div class="label color-3">NOMBRE DEL REEMPLAZANTE:</div>
                    <input type="text" name="name_reemplazante" value="${reemplazo.name_reemplazante || ""}" placeholder="NOMBRE REEMPLAZANTE">
                </div>

                <div class="field">
                    <div class="label color-3">¿ ES CONTINUIDAD ?</div>
                    <input type="text" name="es_continuidad" value="${reemplazo.es_continuidad || ""}" placeholder="ES CONTINUIDAD">
                </div>

                <div class="field">
                    <div class="label color-3">¿ REALIZA HORAS EXTRAORDINARIAS ?</div>
                    <input type="text" name="real_ho_extra" value="${reemplazo.real_ho_extra || ""}" placeholder="REALIZA HORAS EXTRA">
                </div>                

                <div class="field">
                    <div class="label color-4">OBSERVACIONES</div>
                    <textarea name="observacion_licencia" placeholder="OBSERVACION LICENCIA">${reemplazo.observacion_licencia || ""}</textarea>
                </div>

                <div class="field">
                    <div class="label color-4">¿ FINALIZADA ?</div>
                    <input type="number" name="indicador" value="${reemplazo.indicador || 0}" placeholder="INDICADOR">
                </div>

                <div class="field">
                    <button type="submit" class="btn-send">ACTUALIZAR REEMPLAZO</button>
                </div>

            </div>

        </form>
        `;

    const modal = document.getElementById("myModal");
    document.getElementById("contenidoModal").innerHTML = formularioHTML;
    modal.classList.add("show");
  } catch (error) {
    console.error("Error cargando reemplazo:", error);
    alert("Error al cargar el reemplazo.");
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
  const closeButton = document.querySelector(
    "#myModal .button-close-modal.is-ghost",
  );
  if (closeButton) {
    closeButton.addEventListener("click", cerrarModal);
  }
});

// Función para abrir reemplazo
function openReplace(replaceId) {
  fetch(`${BASE_URL}source/reemplazos/getReplace.php?id=${replaceId}`)
    .then((response) => response.json())
    .then((data) => {
      const { reemplazo, estados } = data;

      const estadosList = estados
        .map((estado) => {
          let icono = "warning";
          const state = estado.estado;
          if (state.includes("GENERADA") || state.includes("APROBADA"))
            icono = "success";
          else if (state.includes("RECHAZADA")) icono = "failure";

          return `
          <li>
            <div class="${icono}">
              <strong class="upper-case">${estado.tipo_usuario} - Fecha: ${estado.fecha}</strong>
              <span class="status-detail">
                <strong>${estado.estado} <br> POR:</strong> ${estado.nombre_usuario}
              </span>
            </div>
          </li>
        `;
        })
        .join("");

      const reemplazoFunInfo = `
        <div class="layout-menu-container">
          <div class="header-navigation-bar">
            <div class="title-layout-menu"><h5>DATOS DEL FUNCIONARIO</h5></div>
          </div>
          <div class="interactive-menu-wrapper">
            <ul class="interactive-menu-list">
              <li class="menu-option"><a><p>NOMBRE: <strong>${reemplazo.name_reemplazo}</strong></p></a></li>
              <li class="menu-option"><a><p>RUT: <strong>${reemplazo.dni_reemplazo}</strong></p></a></li>
              <li class="menu-option"><a><p>PLANTA: <strong>${reemplazo.planta_reemplazo}</strong></p></a></li>
              <li class="menu-option"><a><p>UNIDAD: <strong>${reemplazo.unidad_reemplazo}</strong></p></a></li>
              <li class="menu-option menu-last-option"><a><p>CALIDAD JURIDICA: <strong>${reemplazo.calidad_reemplazo}</strong></p></a></li>
            </ul>
          </div>
        </div>
      `;

      const reemplazoInfo = `
        <div class="layout-menu-container">
          <div class="header-navigation-bar">
            <div class="title-layout-menu"><h5>DETALLES DEL AUSENTISMO</h5></div>
          </div>
          <div class="interactive-menu-wrapper">
            <ul class="interactive-menu-list">
              <li class="menu-option"><a><p>MOTIVO: <strong>${reemplazo.motivo_reemplazo}</strong></p></a></li>
              <li class="menu-option"><a><p>DESDE: <strong>${reemplazo.desde_reemplazo}</strong></p></a></li>
              <li class="menu-option"><a><p>HASTA: <strong>${reemplazo.hasta_reemplazo}</strong></p></a></li>
              <li class="menu-option menu-last-option"><a><p>DIAS: <strong>${reemplazo.dias_solicitados}</strong></p></a></li>
            </ul>
          </div>
        </div>
      `;

      const reemplazoRemInfo = `
        <div class="layout-menu-container">
          <div class="header-navigation-bar">
            <div class="title-layout-menu"><h5>DATOS DEL REEMPLAZANTE</h5></div>
          </div>
          <div class="interactive-menu-wrapper">
            <ul class="interactive-menu-list">
              <li class="menu-option"><a><p>NOMBRE: <strong>${reemplazo.name_reemplazante}</strong></p></a></li>
              <li class="menu-option"><a><p>RUT: <strong>${reemplazo.dni_reemplazante}</strong></p></a></li>
              <li class="menu-option"><a><p>HORAS EXTRAORDINARIAS: <strong>${reemplazo.real_ho_extra}</strong></p></a></li>
              <li class="menu-option menu-last-option"><a><p>CONTINUIDAD: <strong>${reemplazo.es_continuidad}</strong></p></a></li>
            </ul>
          </div>
        </div>
      `;

      let reemplazoFile = "";
      if (reemplazo.foto) {
        reemplazoFile = `
          <li>
            <a>
              <div>${reemplazo.foto}</div>
              <button class="btn-badge" onclick="openVisor('reemplazos', ${reemplazo.id})">${reemplazo.foto}</button>
            </a>
          </li>
        `;
      }

      let reemplazoFileInfo = "";
      if (reemplazo.motivo_reemplazo === "LICENCIA MEDICA") {
        reemplazoFileInfo = `
          <p class="perm-header">INFORMACIÓN: LICENCIA MEDICA</p>
          <ol class="rounded-list">
            <li>
              <a>
                <div>${reemplazo.observacion_licencia}</div>
              </a>
            </li>
            ${reemplazoFile}
          </ol>
        `;
      }

      const contentHtml = `
        <div class="container-order">
          <div class="contenedor-css">
            <footer class="contenido-css">
              <div class="container-tracking hover">
                <details open>
                  <summary class="warning">SEGUIMIENTO <i class="rotate-sd"></i></summary>
                  <ul>${estadosList}</ul>
                </details>
              </div>
              <div id="aspect-content"><div class="aspect-tab sin-efectos">${reemplazoFunInfo}</div></div>
              <div id="aspect-content"><div class="aspect-tab sin-efectos">${reemplazoInfo}</div></div>
              <div id="aspect-content"><div class="aspect-tab sin-efectos">${reemplazoRemInfo}</div></div>
              <div id="aspect-content"><div class="aspect-tab sin-efectos">${reemplazoFileInfo}</div></div>
            </footer>
            <aside class="sidebar-css"></aside>
          </div>
        </div>
      `;

      openPanel(contentHtml);
    })
    .catch((error) => console.error("Error:", error));
}

// Exportar funciones globales para uso externo
window.openReplace = openReplace;
