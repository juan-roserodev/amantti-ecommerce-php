/* El botón «Ver» del campo de contraseña. */
document.querySelectorAll('[data-ver]').forEach((boton) => {
    const campo = document.getElementById(boton.dataset.ver);
    boton.addEventListener('click', () => {
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';
        boton.textContent = mostrar ? 'Ocultar' : 'Ver';
        boton.setAttribute('aria-pressed', mostrar);
    });
});
