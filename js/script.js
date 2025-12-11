document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form.ui.form");

    if (form) {
        form.addEventListener("submit", function (e) {
            let errores = [];

            const nombre = form.querySelector("input[name='nombre']").value.trim();
            const telefono = form.querySelector("input[name='telefono']").value.trim();
            const email = form.querySelector("input[name='email']").value.trim();
            const direccion = form.querySelector("textarea[name='direccion']").value.trim();

            if (!nombre) errores.push("El nombre es obligatorio.");
            if (!telefono) errores.push("El teléfono es obligatorio.");
            if (!email) {
                errores.push("El email es obligatorio.");
            } else {
                const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regexEmail.test(email)) {
                    errores.push("El formato del email no es válido.");
                }
            }
            if (!direccion) errores.push("La dirección es obligatoria.");

            if (errores.length > 0) {
                e.preventDefault();
                mostrarErrores(form, errores);
            }
        });
    }

    function mostrarErrores(form, errores) {
        const prevMsg = document.querySelector(".ui.error.message");
        if (prevMsg) prevMsg.remove();

        const div = document.createElement("div");
        div.className = "ui error message";
        const ul = document.createElement("ul");

        errores.forEach(err => {
            const li = document.createElement("li");
            li.textContent = err;
            ul.appendChild(li);
        });

        div.appendChild(ul);

        form.parentNode.insertBefore(div, form);
    }
});
