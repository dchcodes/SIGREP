document.addEventListener("DOMContentLoaded", function () {
    const themeToggle = document.getElementById("theme-toggle");
    const elementsToToggle = [
        document.body
    ];

    if (!themeToggle) {
        console.error("El elemento theme-toggle no se encontró en el DOM.");
        return; // Salir si el elemento no existe
    }

    // Función para aplicar o quitar el modo oscuro
    function applyDarkMode(enable) {
        elementsToToggle.forEach((el) => {
            if (el) {
                if (enable) {
                    el.classList.add("dark");
                } else {
                    el.classList.remove("dark");
                }
            }
        });
        localStorage.setItem("dark-mode", enable ? "enabled" : "disabled");
    }

    // Leer el estado almacenado y aplicarlo
    const darkModeEnabled = localStorage.getItem("dark-mode") === "enabled";
    applyDarkMode(darkModeEnabled);
    themeToggle.checked = darkModeEnabled;

    // Cambiar el tema al interactuar con el toggle
    themeToggle.addEventListener("change", function () {
        applyDarkMode(themeToggle.checked);
    });
});

document.addEventListener('click', (event) => {
    const dropdown = event.target.closest('.dropdown-container');
    const openMenus = document.querySelectorAll('.dropdown-menu[aria-expanded="true"]');

    if (dropdown) {
        const menu = dropdown.querySelector('.dropdown-menu');
        const isOpen = menu.getAttribute('aria-expanded') === 'true';

        // Alterna el estado del menú clicado
        menu.setAttribute('aria-expanded', isOpen ? 'false' : 'true');

        // Cierra todos los demás menús
        openMenus.forEach((openMenu) => {
            if (openMenu !== menu) {
                openMenu.setAttribute('aria-expanded', 'false');
            }
        });
    } else {
        // Cierra todos los menús si se hace clic fuera de cualquier dropdown
        openMenus.forEach((menu) => {
            menu.setAttribute('aria-expanded', 'false');
        });
    }
});

const togglePassword = (button) => {
    button.classList.toggle("showing");

    const input = document.getElementById("user_pass");

    input.type = input.type === "password" ? "text" : "password";
};

function validarFormulario() {
    const password = document.getElementById("user_pass").value;

    const requisitos = {
        largo: password.length >= 8 && password.length <= 10,
        decimal: /\d/.test(password),
        mayuscula: /[A-Z]/.test(password),
        minuscula: /[a-z]/.test(password),
        caracter: /[@$!?:.,;¿\-]/.test(password)
    };

    // Mostrar/ocultar íconos de validación
    for (const [clave, valido] of Object.entries(requisitos)) {
        document.getElementById(`valid_${clave}`).style.display = valido ? 'inline' : 'none';
        document.getElementById(`invalid_${clave}`).style.display = valido ? 'none' : 'inline';
    }

    const todosValidos = Object.values(requisitos).every(v => v);

    if (password === "") {
        iziToast.error({
            title: 'Error',
            message: 'La contraseña no puede estar vacía.',
            position: 'topCenter'
        });
        return false;
    }

    if (!todosValidos) {
        iziToast.warning({
            title: 'Contraseña inválida',
            message: 'Debe cumplir con todos los requisitos.',
            position: 'topCenter'
        });
        return false;
    }

    // Si pasa todo, puedes continuar con el envío
    return true;
}

function validarContrasena() {
    var clave = document.getElementById('user_pass').value;

    // Expresiones regulares
    var r1 = /(?=.*\d)/;
    var r2 = /(?=.*[A-Z])/;
    var r3 = /(?=.*[a-z])/;
    var r4 = /(?=.*[@$!?:.,;¿-])/;
    var r6 = /^\S{8,10}$/;

    if (clave.match(r1)) {
        document.getElementById('valid_decimal').style.display = 'inline';
        document.getElementById('invalid_decimal').style.display = 'none';
    } else {
        document.getElementById('valid_decimal').style.display = 'none';
        document.getElementById('invalid_decimal').style.display = 'inline';
    }
    if (clave.match(r2)) {
        document.getElementById('valid_mayuscula').style.display = 'inline';
        document.getElementById('invalid_mayuscula').style.display = 'none';
    } else {
        document.getElementById('valid_mayuscula').style.display = 'none';
        document.getElementById('invalid_mayuscula').style.display = 'inline';
    }
    if (clave.match(r3)) {
        document.getElementById('valid_minuscula').style.display = 'inline';
        document.getElementById('invalid_minuscula').style.display = 'none';
    } else {
        document.getElementById('valid_minuscula').style.display = 'none';
        document.getElementById('invalid_minuscula').style.display = 'inline';
    }
    if (clave.match(r4)) {
        document.getElementById('valid_caracter').style.display = 'inline';
        document.getElementById('invalid_caracter').style.display = 'none';
    } else {
        document.getElementById('valid_caracter').style.display = 'none';
        document.getElementById('invalid_caracter').style.display = 'inline';
    }
    if (clave.match(r6)) {
        document.getElementById('valid_largo').style.display = 'inline';
        document.getElementById('invalid_largo').style.display = 'none';
    } else {
        document.getElementById('valid_largo').style.display = 'none';
        document.getElementById('invalid_largo').style.display = 'inline';
    }
}