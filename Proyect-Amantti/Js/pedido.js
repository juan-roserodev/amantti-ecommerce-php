/* La página del pedido: manda la bolsa al servidor y muestra el recibo. */

const formulario = document.getElementById('pedido');
const confirmar = formulario.querySelector('[data-confirmar]');
const error = formulario.querySelector('[data-error]');

/* Devuelve el número del pedido, o falla con un mensaje para mostrar. */
async function enviarPedido() {
    const datos = new URLSearchParams(new FormData(formulario));
    datos.set('productos', JSON.stringify(bolsa));

    const respuesta = await fetch(formulario.dataset.envio, { method: 'POST', body: datos });
    const contenido = await respuesta.json();
    if (!respuesta.ok) throw new Error(contenido.mensaje);
    return contenido.numero;
}

function revisarVacia() {
    const vacia = Object.keys(bolsa).length === 0;
    confirmar.toggleAttribute('hidden', vacia);
}

formulario.addEventListener('submit', async (evento) => {
    evento.preventDefault();
    error.hidden = true;
    confirmar.disabled = true;
    try {
        const numero = await enviarPedido();
        bolsa = {};
        guardarBolsa();
        formulario.hidden = true;
        const recibo = document.getElementById('recibo');
        recibo.querySelector('[data-numero]').textContent = numero;
        recibo.hidden = false;
        recibo.querySelector('h1').focus();
        scrollTo(0, 0);
    } catch (falla) {
        // Un TypeError es de red o de una respuesta que no se entendió; lo demás lo explica el servidor.
        error.textContent = falla instanceof TypeError || falla instanceof SyntaxError ? 'No se pudo enviar el pedido. Revisa tu conexión e inténtalo otra vez.' : falla.message;
        error.hidden = false;
        confirmar.disabled = false;
    }
});

document.addEventListener('bolsa:cambio', revisarVacia);
revisarVacia();
