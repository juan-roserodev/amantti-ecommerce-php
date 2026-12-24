// Lo que hacen todas las páginas del panel: la tabla, los avisos y desactivar un registro.
const COLOR = { confirmButtonColor: '#d6173c', cancelButtonColor: '#5c5466' };

const tabla = document.getElementById('table_responsive');
if (tabla) {
    const [columna, sentido] = (tabla.dataset.orden || '').split(',');
    $(tabla).DataTable({
        responsive: true,
        order: columna ? [[Number(columna), sentido]] : [], // sin orden propio, se respeta el de la consulta
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
    });
}

// El servidor vuelve con ?added=true o ?edited=true cuando guardó bien.
const parametros = new URLSearchParams(location.search);
if (parametros.has('added') || parametros.has('edited')) {
    history.replaceState(null, '', location.pathname);
    Swal.fire({ ...COLOR, icon: 'success', title: parametros.has('added') ? 'Registro creado' : 'Cambios guardados' });
}

document.addEventListener('click', async (evento) => {
    const boton = evento.target.closest('.desactivar');
    if (!boton) return;

    if (boton.classList.contains('inactivo')) {
        Swal.fire({ ...COLOR, icon: 'info', title: 'Ya está inactivo', text: 'Para activarlo otra vez, usa el botón de editar.' });
        return;
    }

    const { isConfirmed } = await Swal.fire({
        ...COLOR,
        icon: 'question',
        title: '¿Desactivar este registro?',
        text: `${boton.dataset.nombre} deja de estar disponible. No se borra: lo puedes activar otra vez.`,
        showCancelButton: true,
        confirmButtonText: 'Desactivar',
        cancelButtonText: 'Cancelar',
    });
    if (!isConfirmed) return;

    try {
        const respuesta = await fetch(location.pathname, {
            method: 'POST',
            body: new URLSearchParams({ id: boton.dataset.id, token: document.body.dataset.token }),
        });
        const { success, message } = await respuesta.json();
        await Swal.fire({ ...COLOR, icon: success ? 'success' : 'error', title: message });
        if (success) location.reload();
    } catch {
        Swal.fire({ ...COLOR, icon: 'error', title: 'No se pudo desactivar', text: 'Recarga la página e inténtalo de nuevo.' });
    }
});
