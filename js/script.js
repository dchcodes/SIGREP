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

const togglePassword = (button) => {
    button.classList.toggle("showing");

    const input = document.getElementById("user_pass");

    input.type = input.type === "password" ? "text" : "password";
};