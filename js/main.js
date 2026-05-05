const navBar = document.querySelector("nav"),
  menuBtns = document.querySelectorAll(".menu-icon"),
  overlay = document.querySelector(".overlay");

menuBtns.forEach((menuBtn) => {
  menuBtn.addEventListener("click", () => {
    navBar.classList.toggle("open");
  });
});

overlay.addEventListener("click", () => {
  navBar.classList.remove("open");
});

function cierra_sistema() {
  iziToast.show({
    timeout: 20000,
    close: false,
    overlay: true,
    displayMode: 'once',
    title: 'Confirmación',
    message: '¿Desea cerrar el sistema?',
    position: 'topCenter',
    zindex: 1006,
    buttons: [
      ['<button><b>SÍ</b></button>', function (instance, toast) {
        window.location.href = "/sigrep/logout";
        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
      }, true],
      ['<button>NO</button>', function (instance, toast) {
        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
      }]
    ]
  });
}

document.addEventListener("DOMContentLoaded", function () {
  const themeToggle = document.getElementById("theme-toggle");

  if (!themeToggle) {
    console.error("El elemento theme-toggle no se encontró en el DOM.");
    return;
  }

  function getElementsToToggle() {
    return [
      document.body,
      document.querySelector("nav"),
      document.querySelector(".header-nav"),
      document.querySelector(".right-sidebar"),
      document.querySelector(".custom-header-nav"),
      document.querySelector(".custom-right-sidebar"),
      document.querySelector(".responsive-wrapper") // se crea dinámicamente
    ];
  }

  function applyDarkMode(enable) {
    getElementsToToggle().forEach((el) => {
      if (el) {
        el.classList.toggle("dark", enable);
      }
    });

    localStorage.setItem("dark-mode", enable ? "enabled" : "disabled");
  }

  const darkModeEnabled = localStorage.getItem("dark-mode") === "enabled";
  applyDarkMode(darkModeEnabled);
  themeToggle.checked = darkModeEnabled;

  themeToggle.addEventListener("change", function () {
    applyDarkMode(themeToggle.checked);
  });

  window.applyDarkMode = applyDarkMode;
});

$(document).ready(function () {
  if (!$("#myTable").length) return;

  let buttonsConfig = [];

  // CONFIGURACIÓN SEGÚN CLASE
  if ($("#myTable").hasClass("export-basic")) {
    buttonsConfig = [
      { extend: 'csvHtml5', className: 'dt-btn-group' },
      { extend: 'excelHtml5', className: 'dt-btn-group' }
    ];
  }

  if ($("#myTable").hasClass("export-print")) {
    buttonsConfig = [
      { extend: 'pdfHtml5', className: 'dt-btn-group' },
      { extend: 'print', className: 'dt-btn-group' }
    ];
  }

  if ($("#myTable").hasClass("export-all")) {
    buttonsConfig = [
      { extend: 'csvHtml5', className: 'dt-btn-group' },
      { extend: 'excelHtml5', className: 'dt-btn-group' },
      { extend: 'pdfHtml5', className: 'dt-btn-group' },
      { extend: 'print', className: 'dt-btn-group' }
    ];
  }

  // export-none => sin botones (buttonsConfig vacío)

  var table = $("#myTable").DataTable({
    processing: true,
    pagingType: "simple_numbers",
    numbers_length: 3,
    language: {
      lengthMenu:
        "<select>" +
        '<option value="10">10</option>' +
        '<option value="25">25</option>' +
        '<option value="50">50</option>' +
        '<option value="100">100</option>' +
        "</select>",
      zeroRecords: "No se encontraron resultados",
      info: "",
      infoEmpty: "",
      infoFiltered: "",
      sSearch: "_INPUT_",
      searchPlaceholder: "Buscador",
      oPaginate: {
        sNext: "Siguiente",
        sPrevious: "Anterior",
      },
      sProcessing: "Procesando...",
    },
    deferRender: true,
    stateSave: true,
    bInfo: false,
    ordering: false,
    dom: '<"top"fBl><"bottom"p><"clear">',
    buttons: buttonsConfig
  });

  // Accesibilidad
  $('#myTable_length select').attr({ id: 'lengthSelector', name: 'lengthSelector' });
  $('#myTable_filter input[type="search"]').attr({ id: 'tableSearch', name: 'tableSearch' });

  // Reubicar controles
  $("#myTable_length").appendTo("#custom-controls");

  if (buttonsConfig.length) {
    table.buttons().container().appendTo("#custom-controls");
  }

  $("#myTable_filter").appendTo("#custom-controls");
  $("#myTable_paginate").appendTo("#pagination-controls");
});

function convertirAMayusculas(input) {
  input.value = input.value.toUpperCase();
}

function setId(id) {
  document.getElementById("id").value = id;
}

const btnScrollLeft = document.getElementById('scroll-left');
const btnScrollRight = document.getElementById('scroll-right');

if (btnScrollLeft) {
  btnScrollLeft.addEventListener('click', function () {
    const contenedor = document.querySelector('.table-responsive');
    if (contenedor) {
      contenedor.scrollBy({
        left: -500,
        behavior: 'smooth'
      });
    }
  });
}

if (btnScrollRight) {
  btnScrollRight.addEventListener('click', function () {
    const contenedor = document.querySelector('.table-responsive');
    if (contenedor) {
      contenedor.scrollBy({
        left: 500,
        behavior: 'smooth'
      });
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('loader-container');
    if (!loader) return;

    // Guardamos el tiempo en que empezó el loader
    const start = performance.now();

    const hideLoader = () => {
        const elapsed = performance.now() - start;
        const remaining = 1000 - elapsed;

        // Espera lo que falta para llegar a 1000ms
        setTimeout(() => {
            loader.classList.add('fade-out');
            loader.addEventListener('transitionend', () => loader.remove(), { once: true });
        }, remaining > 0 ? remaining : 0);
    };

    hideLoader();
});

//Menu contextual
const contextMenu = document.getElementById("context-menu");
let selectedRowId = null;
let touchTimeout = null;

// Mostrar el menú contextual
function showContextMenu(event, element, isTable = false) {
  event.preventDefault();
  selectedRowId = isTable ? element.getAttribute("data-id") : element.getAttribute("data-menu-id");

  contextMenu.style.top = `${event.pageY || event.touches?.[0]?.pageY}px`;
  contextMenu.style.left = `${event.pageX || event.touches?.[0]?.pageX}px`;
  contextMenu.style.display = "block";
}

// Detectar clic derecho
document.addEventListener("contextmenu", function (e) {
  const tableRow = e.target.closest("tr[data-id]");
  const menuElement = e.target.closest("[data-menu-id]");

  if (tableRow) {
    showContextMenu(e, tableRow, true);
  } else if (menuElement) {
    showContextMenu(e, menuElement, false);
  }
});

// Detectar toque prolongado (móvil)
document.addEventListener("touchstart", function (e) {
  const tableRow = e.target.closest("tr[data-id]");
  const menuElement = e.target.closest("[data-menu-id]");

  if (tableRow) {
    touchTimeout = setTimeout(() => showContextMenu(e, tableRow, true), 500);
  } else if (menuElement) {
    touchTimeout = setTimeout(() => showContextMenu(e, menuElement, false), 500);
  }
});

document.addEventListener("touchend", function () {
  clearTimeout(touchTimeout);
});

// Ocultar el menú contextual si se hace clic fuera de él
document.addEventListener("DOMContentLoaded", function () {
  const contextMenu = document.getElementById("context-menu");
  if (contextMenu) {
    document.addEventListener("click", function () {
      contextMenu.style.display = "none";
    });
  }
});


document.addEventListener("touchstart", function (e) {
  if (!contextMenu.contains(e.target)) {
    contextMenu.style.display = "none";
  }
});

// Acciones del menú contextual
const viewBtn = document.getElementById("view-option");
viewBtn?.addEventListener("click", () => {
  const funciones = [
    "openOrder",
    "openReplace",
    "openWork",
    "openNews",
    "openPermission",
    "openTrain"
  ];

  // Busca la primera función disponible en window que coincida con el nombre
  const fn = funciones
    .map(nombre => window[nombre])
    .find(f => typeof f === "function");

  if (fn) {
    fn(selectedRowId);
  } else {
    alert(`Abrir registro con ID: ${selectedRowId}`);
  }
});


const editBtn = document.getElementById("edit-option");
if (editBtn) {
  editBtn.addEventListener("click", function () {
    if (typeof abrirModal === "function") {
      abrirModal(selectedRowId);
    } else {
      alert(`Editar registro con ID: ${selectedRowId}`);
    }
  });
}

const deleteBtn = document.getElementById("delete-option");
if (deleteBtn) {
  deleteBtn.addEventListener("click", function () {
    if (typeof confirmTrash === "function") {
      confirmTrash(selectedRowId);
    } else {
      alert(`Eliminar registro con ID: ${selectedRowId}`);
    }
  });
}

const viewVentanaBtn = document.getElementById("view-window-option");
if (viewVentanaBtn) {
  viewVentanaBtn.addEventListener("click", function () {
    if (typeof openDetail === "function") {
      openDetail(selectedRowId);
    } else {
      alert(`ID: ${selectedRowId}`);
    }
  });
}

// Lógica común para abrir/cerrar panel lateral y manejar el contenido
function openPanel(contentHtml) {
  const container = document.getElementById('order-content');
  if (!container) {
    console.error('No se encontró el contenedor #order-content');
    return;
  }
  container.innerHTML = contentHtml;

  const sidebar = document.querySelector('.right-sidebar');
  const overlay = document.querySelector('.right-overlay');
  if (sidebar) sidebar.classList.add('open');
  if (overlay) overlay.classList.add('open');
}

function closePanel() {
  const sidebar = document.querySelector('.right-sidebar');
  const overlay = document.querySelector('.right-overlay');
  if (sidebar) sidebar.classList.remove('open');
  if (overlay) overlay.classList.remove('open');

  const container = document.getElementById('order-content');
  if (container) container.innerHTML = '';
}

function setupPanelCloseEvents() {
  const closeButton = document.querySelector('.sidebar-close-btn');
  const overlay = document.querySelector('.right-overlay');

  if (closeButton) closeButton.addEventListener('click', closePanel);

  if (overlay) overlay.addEventListener('click', closePanel);
}

document.addEventListener('DOMContentLoaded', () => {
  setupPanelCloseEvents();
});

function openVisor(modulo, archiveId) {
  const rutasValidas = ['compras', 'reemplazos'];
  if (!rutasValidas.includes(modulo)) {
    console.warn('Módulo no válido para visor:', modulo);
    return;
  }

  fetch(`${BASE_URL}source/${modulo}/getArchive.php?id=${archiveId}`)
    .then(response => response.json())
    .then(data => {
      const archivo = data.archivo;
      if (!archivo) {
        mostrarPanel(`<p>No se encontró el archivo.</p>`);
        return;
      }

      let nombreArchivo, extensionArchivo;

      if (modulo === 'compras') {
        nombreArchivo = archivo.archivo_nombre;
        extensionArchivo = archivo.archivo_extension;
      } else if (modulo === 'reemplazos') {
        nombreArchivo = archivo.foto;
        extensionArchivo = archivo.extension;
      }

      if (!nombreArchivo || !extensionArchivo) {
        mostrarPanel(`<p>Falta información del archivo para el visor.</p>`);
        return;
      }

      const archivoUrl = `https://dchcodes.cl/sigrep/upload/${modulo}/${nombreArchivo}`;
      const archivoExtension = extensionArchivo.toLowerCase();

      // Verificar que el archivo realmente existe antes de mostrarlo
      fetch(archivoUrl, { method: 'HEAD' })
        .then(headRes => {
          if (!headRes.ok) {
            throw new Error('Archivo no encontrado');
          }

          let content = '';

          if (archivoExtension === 'pdf') {
            content = `<iframe src="${archivoUrl}" width="100%" height="100%" frameborder="0"></iframe>`;
          } else if (['jpg', 'jpeg', 'png', 'gif'].includes(archivoExtension)) {
            content = `<div class="custom-image-container"><img src="${archivoUrl}" alt="Imagen" class="custom-image" /></div>`;
          } else if (['doc', 'docx'].includes(archivoExtension)) {
            content = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(archivoUrl)}" width="100%" height="100%" frameborder="0"></iframe>`;
          } else if (['xls', 'xlsx'].includes(archivoExtension)) {
            content = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(archivoUrl)}" width="100%" height="100%" frameborder="0"></iframe>`;
          } else {
            content = `<p>El archivo no se puede mostrar en el visor.</p>`;
          }

          mostrarPanel(content);
        })
        .catch(() => {
          mostrarPanel(`<p style="padding: 20px;">⚠️ El archivo fue eliminado o no se encuentra disponible.</p>`);
        });
    })
    .catch(error => {
      console.error('Error al obtener el archivo desde el backend:', error);
      mostrarPanel(`<p>Ocurrió un error al intentar recuperar el archivo.</p>`);
    });

  // Mostrar contenido en el panel
  function mostrarPanel(contentHtml) {
    const container = document.getElementById('custom-order-content');
    if (container) container.innerHTML = contentHtml;

    const sidebar = document.querySelector('.custom-right-sidebar');
    const overlay = document.querySelector('.custom-right-overlay');
    const hiddenElement = document.querySelector('.sidebar-close-btn');

    if (sidebar) sidebar.classList.add('open');
    if (overlay) overlay.classList.add('open');
    if (hiddenElement) hiddenElement.classList.add('hidden');
  }

  function closeSidebar() {
    const sidebar = document.querySelector('.custom-right-sidebar');
    const overlay = document.querySelector('.custom-right-overlay');
    const hiddenElement = document.querySelector('.sidebar-close-btn');

    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
    if (hiddenElement) hiddenElement.classList.remove('hidden');

    const container = document.getElementById('custom-order-content');
    if (container) container.innerHTML = '';
  }

  const closeButton = document.querySelector('.custom-sidebar-close-btn');
  const overlay = document.querySelector('.custom-right-overlay');

  if (closeButton) {
    closeButton.addEventListener('click', closeSidebar);
  }

  if (overlay) {
    overlay.addEventListener('click', closeSidebar);
  }

  window.openVisor = openVisor;
}

function openDetail(windowId) {
  const contentUrl = `https://dchcodes.cl/2025/sigrep/${windowId}/`; // cambia la URL según el módulo que desees cargar

  document.getElementById('ventana-order-content').innerHTML = `
    <iframe src="${contentUrl}" frameborder="0" style="width:100%; height:100vh;"></iframe>
  `;

  // Abrir el panel lateral
  const sidebar = document.querySelector('.ventana-right-sidebar');
  const overlay = document.querySelector('.ventana-right-overlay');
  if (sidebar) sidebar.classList.add('open');
  if (overlay) overlay.classList.add('open');

  // Función para cerrar el panel lateral
  function closeSidebar() {
    const sidebar = document.querySelector('.ventana-right-sidebar');
    const overlay = document.querySelector('.ventana-right-overlay');
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');

    document.getElementById('ventana-order-content').innerHTML = '';
  }

  // Asignar eventos al botón de cierre y al overlay
  const closeButton = document.querySelector('.ventana-sidebar-close-btn');

  if (closeButton) {
    closeButton.addEventListener('click', closeSidebar);
  } else {
    console.error("Elemento '.ventana-sidebar-close-btn' no encontrado.");
  }

  if (overlay) {
    overlay.addEventListener('click', closeSidebar);
  } else {
    console.info("Elemento '.ventana-right-overlay' no encontrado.");
  }

}

// Script para manejar loader y fade de imágenes
function initGalleryLoaders() {
    document.querySelectorAll('.gallery__item').forEach(item => {
        const img = item.querySelector('.img--load');
        const loader = item.querySelector('.gallery__loader');

        if (!img || !loader) return; // seguridad

        function showImage() {
            img.classList.add('is-loaded');
            loader.style.opacity = '0';
            setTimeout(() => loader.remove(), 300);
        }

        // Evitamos listeners duplicados
        img.removeEventListener('load', showImage);
        img.removeEventListener('error', showImage);

        if (img.complete && img.naturalWidth > 0) {
            showImage();
        } else {
            img.addEventListener('load', showImage);
            img.addEventListener('error', showImage);
        }
    });
}

// 🔹 Ejecuta al cargar la página
document.addEventListener("DOMContentLoaded", initGalleryLoaders);