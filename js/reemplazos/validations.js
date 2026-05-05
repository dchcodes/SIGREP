const progress = document.getElementById("progress");
const prev = document.getElementById("prev");
const next = document.getElementById("next");
const circles = document.querySelectorAll(".circle");
const steps = document.querySelectorAll(".step");

let currentActive = 1;

next.addEventListener("click", () => {
    if (validateStep(currentActive)) {
        currentActive++;
        if (currentActive > circles.length) {
            currentActive = circles.length;
        }
        update();
    }
});

prev.addEventListener("click", () => {
    currentActive--;
    if (currentActive < 1) {
        currentActive = 1;
    }
    update();
});

function update() {
    circles.forEach((circle, idx) => {
        if (idx < currentActive) {
            circle.classList.add("active");
        } else {
            circle.classList.remove("active");
        }
    });

    const actives = document.querySelectorAll(".circle.active");
    progress.style.width =
        ((actives.length - 1) / (circles.length - 1)) * 100 + "%";

    steps.forEach((step, idx) => {
        if (idx === currentActive - 1) {
            step.classList.add("active");
        } else {
            step.classList.remove("active");
        }
    });

    if (currentActive === 1) {
        prev.disabled = true;
    } else if (currentActive === circles.length) {
        next.disabled = true;
    } else {
        prev.disabled = false;
        next.disabled = false;
    }
}

function validateStep(step) {
    const motivo = document.getElementById("motivoSelect")?.value;
    const isLicenciaMedica = motivo === "LICENCIA MEDICA";
    const isCheckboxChecked = document.getElementById("myCheckbox")?.checked;
    let isValid = true;

    const fields = steps[step - 1].querySelectorAll("input, select, textarea, input[type='file']");

    fields.forEach(field => {
        // Si es TEXTAREA y el checkbox no está marcado → no se valida
        if (field.tagName === "TEXTAREA" && !isCheckboxChecked) {
            field.style.borderColor = "";
            return;
        }

        // Validación especial para FILE
        if (field.type === "file") {
            // Solo se valida si es LICENCIA MEDICA y el checkbox NO está marcado
            if (isLicenciaMedica && !isCheckboxChecked) {
                const isEmptyFile = !field.files || field.files.length === 0;
                field.style.borderColor = isEmptyFile ? "red" : "";
                if (isEmptyFile) isValid = false;
            } else {
                field.style.borderColor = ""; // No se valida
            }
            return;
        }

        // Validación general para el resto de campos
        const isEmpty = !field.value.trim();
        field.style.borderColor = isEmpty ? "red" : "";
        if (isEmpty) isValid = false;
    });

    return isValid;
}

update();

document.getElementById("multiStepForm").addEventListener("submit", function (e) {
    if (currentActive < steps.length || !validateStep(currentActive)) {
        e.preventDefault(); // Evita el envío si aún no se completan todos los pasos
    }
});


$(function () {
    $("#search").autocomplete({
        source: "../../data/content/lista.php"
    });
});

function Click(nombre) {
    if (!nombre.trim()) {
        ["dni", "planta", "unidad", "calidad"].forEach(id => {
            document.getElementById(id).value = "";
        });
        return;
    }

    fetch(`../../data/content/buscar.php?search=${encodeURIComponent(nombre)}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById("dni").value = data[0] || "";
            document.getElementById("planta").value = data[1] || "";
            document.getElementById("unidad").value = data[2] || "";
            document.getElementById("calidad").value = data[3] || "";
        })
        .catch(error => {
            console.error("Error al cargar los datos del funcionario:", error);
        });
}

// Genera la lista de coincidencias del nombre del reemplazante
$(function () {
    $("#searchs").autocomplete({
        source: "../../data/element/lista.php"
    });
});

// Trae los datos del reemplazante desde la base de datos y llena los campos
function Clicks(nombre) {
    const campoRut = document.getElementById("dnis");

    if (!nombre.trim()) {
        campoRut.value = "";
        return;
    }

    fetch(`../../data/element/buscar.php?search=${encodeURIComponent(nombre)}`)
        .then(response => {
            if (!response.ok) throw new Error("Error en la respuesta del servidor");
            return response.json();
        })
        .then(data => {
            campoRut.value = data[0] || "";
        })
        .catch(error => {
            console.error("Error al obtener los datos del reemplazante:", error);
            campoRut.value = "";
        });
}

// Referencias a elementos del DOM
const motivoSelect = document.getElementById("motivoSelect");
const justificaCheckbox = document.getElementById("myCheckbox");

const contenedorArchivo = document.getElementById("contenedorArchivo");
const contenedorCheckbox = document.getElementById("contenedorCheckbox");
const contenedorJustificacion = document.getElementById("contenedorJustificacion");

// Funciones utilitarias
function mostrarElemento(el) {
    el.classList.remove("hidden");
}

function ocultarElemento(el) {
    el.classList.add("hidden");
}

// Ocultar todos los contenedores desde el inicio
ocultarElemento(contenedorArchivo);
ocultarElemento(contenedorCheckbox);
ocultarElemento(contenedorJustificacion);


function limpiarCampos(el) {
    const input = el.querySelector("input[type='file']");
    const checkbox = el.querySelector("input[type='checkbox']");
    const textarea = el.querySelector("textarea");

    if (input) input.value = "";
    if (checkbox) checkbox.checked = false;
    if (textarea) textarea.value = "";
}

// Manejo del cambio en el select de motivo
motivoSelect.addEventListener("change", () => {
    const motivo = motivoSelect.value.trim().toUpperCase(); // Asegura coincidencia

    if (motivo === "LICENCIA MEDICA") {
        mostrarElemento(contenedorArchivo);
        mostrarElemento(contenedorCheckbox);
        ocultarElemento(contenedorJustificacion);
        limpiarCampos(contenedorJustificacion);
    } else {
        ocultarElemento(contenedorArchivo);
        ocultarElemento(contenedorCheckbox);
        ocultarElemento(contenedorJustificacion);
        limpiarCampos(contenedorArchivo);
        limpiarCampos(contenedorCheckbox);
        justificaCheckbox.checked = false;
        limpiarCampos(contenedorJustificacion);
    }
});

// Manejo del checkbox de justificación adicional
justificaCheckbox.addEventListener("change", () => {
    if (justificaCheckbox.checked) {
        ocultarElemento(contenedorArchivo);
        mostrarElemento(contenedorJustificacion);
        limpiarCampos(contenedorArchivo);
    } else {
        mostrarElemento(contenedorArchivo);
        ocultarElemento(contenedorJustificacion);
        limpiarCampos(contenedorJustificacion);
    }
});


// 🔹 Feriados Chile (puedes actualizar cada año)
const feriadosChile = [
    "2026-01-01", "2026-04-03", "2026-04-04", "2026-05-01",
    "2026-05-21", "2026-06-29", "2026-07-16", "2026-08-15",
    "2026-09-18", "2026-09-19", "2026-10-12", "2026-10-31",
    "2026-12-08", "2026-12-25"
];

// 🔹 Formatear fecha a YYYY-MM-DD
function formatearFecha(fecha) {
    return fecha.toISOString().split("T")[0];
}

// 🔹 Diferencia normal de días (incluye todo)
function calcularDiferenciaDias(fechaInicio, fechaFin) {
    const unDiaMs = 1000 * 60 * 60 * 24;
    return Math.round((fechaFin - fechaInicio) / unDiaMs) + 1;
}

// 🔹 Días hábiles (sin fines de semana ni feriados)
function calcularDiasHabilesConFeriados(fechaInicio, fechaFin) {
    let contador = 0;
    let fechaActual = new Date(fechaInicio);

    while (fechaActual <= fechaFin) {
        const diaSemana = fechaActual.getDay();
        const fechaTexto = formatearFecha(fechaActual);

        const esFinDeSemana = (diaSemana === 0 || diaSemana === 6);
        const esFeriado = feriadosChile.includes(fechaTexto);

        if (!esFinDeSemana && !esFeriado) {
            contador++;
        }

        fechaActual.setDate(fechaActual.getDate() + 1);
    }

    return contador;
}

// 🔹 Función principal
function calcularDias() {
    const fechaInicio = document.getElementById("desdeFecha").value;
    const fechaFin = document.getElementById("hastaFecha").value;
    const motivo = document.getElementById("motivoSelect").value;

    const campoDias = document.getElementById("diasPermiso");
    const errorMensaje = document.getElementById("error-message");

    const fechaInicioFormato = new Date(fechaInicio);
    const fechaFinFormato = new Date(fechaFin);

    // Validar fechas
    if (isNaN(fechaInicioFormato) || isNaN(fechaFinFormato)) {
        campoDias.value = "";
        errorMensaje.textContent = "Por favor, ingrese fechas válidas.";
        return;
    }

    // Validar rango
    if (fechaFinFormato < fechaInicioFormato) {
        campoDias.value = "";
        errorMensaje.textContent = 'La fecha "hasta" no puede ser anterior a la fecha "desde".';
        return;
    }

    let diasSolicitados;

    // 🔹 Solo FERIADO LEGAL usa días hábiles
    if (motivo === "FERIADO LEGAL") {
        diasSolicitados = calcularDiasHabilesConFeriados(fechaInicioFormato, fechaFinFormato);
    } else {
        diasSolicitados = calcularDiferenciaDias(fechaInicioFormato, fechaFinFormato);
    }

    campoDias.value = diasSolicitados;
    errorMensaje.textContent = "";
}

// 🔹 Eventos automáticos
["desdeFecha", "hastaFecha", "motivoSelect"].forEach(id => {
    const elemento = document.getElementById(id);
    if (elemento) {
        elemento.addEventListener("input", calcularDias);
        elemento.addEventListener("change", calcularDias);
    }
});


const option = document.getElementById("option");
const cajaTexto1 = document.getElementById("searchs");
const cajaTexto2 = document.getElementById("dnis");

option.addEventListener("change", () => {
    const eleccion = option.options[option.selectedIndex].text;

    if (eleccion != "BUSCAR PERSONA") {
        cajaTexto1.style.display = "inline";
        cajaTexto2.style.display = "inline";
        document.getElementById("searchs").value = "";
        document.getElementById("dnis").value = "";
    } else {
        cajaTexto1.style.display = "none";
        cajaTexto2.style.display = "none";
        document.getElementById("searchs").value = "BUSCAR PERSONA";
        document.getElementById("dnis").value = "BUSCAR PERSONA";
    }
});