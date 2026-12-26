/*
  Lo que el cliente va escogiendo: su cosmetiquera.
  En el navegador solo se guarda qué productos y cuántos ({ "14": 2 }). El nombre, el precio y
  lo que queda vienen siempre del servidor, así nadie ve un precio viejo ni puede cambiarlo.
*/

const CLAVE_BOLSA = 'amantti-bolsa';
const PRODUCTOS = JSON.parse(document.getElementById('productos').textContent);
const cajon = document.getElementById('bolsa');
let bolsa = leerBolsa();

function leerBolsa() {
    try {
        const guardada = JSON.parse(localStorage.getItem(CLAVE_BOLSA)) || {};
        // Se descarta lo que ya no se vende y se ajusta lo que supere las existencias.
        return Object.fromEntries(
            Object.entries(guardada)
                .filter(([id]) => PRODUCTOS[id]?.cantidad > 0)
                .map(([id, cuantos]) => [id, Math.min(Math.max(1, Number(cuantos) || 1), PRODUCTOS[id].cantidad)])
        );
    } catch {
        return {};
    }
}

function guardarBolsa() {
    try {
        localStorage.setItem(CLAVE_BOLSA, JSON.stringify(bolsa));
    } catch {
        // Si el navegador no deja guardar, la bolsa dura mientras la página esté abierta.
    }
    pintarBolsa();
    document.dispatchEvent(new CustomEvent('bolsa:cambio'));
}

function pesos(valor) {
    return '$' + valor.toLocaleString('es-CO');
}

function totalBolsa() {
    return Object.entries(bolsa).reduce((total, [id, cuantos]) => total + PRODUCTOS[id].precio * cuantos, 0);
}

function avisar(texto) {
    document.querySelector('[data-aviso]').textContent = texto;
}

function agregar(id) {
    const producto = PRODUCTOS[id];
    const lleva = bolsa[id] || 0;
    if (lleva >= producto.cantidad) {
        avisar(`No quedan más de ${producto.nombre}`);
        return false;
    }
    bolsa[id] = lleva + 1;
    guardarBolsa();
    avisar(`${producto.nombre} en tu cosmetiquera`);
    return true;
}

/* Un look agrega lo que falte; lo que ya estaba no se repite. */
function llevarLook(ids) {
    ids.filter((id) => !bolsa[id]).forEach((id) => (bolsa[id] = 1));
    guardarBolsa();
    avisar('El look completo está en tu cosmetiquera');
}

function cambiarCantidad(id, cuantos) {
    if (cuantos <= 0) delete bolsa[id];
    else bolsa[id] = Math.min(cuantos, PRODUCTOS[id].cantidad);
    guardarBolsa();
}

/* Un renglón de la lista. Lo usan el cajón y la página del pedido. */
function renglon(id, cuantos) {
    const { nombre, precio, imagen, cantidad } = PRODUCTOS[id];
    const li = document.createElement('li');
    li.className = 'renglon';
    li.innerHTML = `
        <span class="renglon__foto"><img alt=""></span>
        <div class="renglon__datos">
            <strong></strong>
            <span class="renglon__precio">${pesos(precio * cuantos)}</span>
            <span class="cantidad">
                <button type="button" data-paso="-1">−</button>
                <span class="cantidad__valor">${cuantos}</span>
                <button type="button" data-paso="1" ${cuantos >= cantidad ? 'disabled' : ''}>+</button>
            </span>
        </div>`;
    li.querySelector('img').src = imagen;
    li.querySelector('strong').textContent = nombre; // textContent: el nombre nunca se interpreta como HTML
    li.querySelectorAll('[data-paso]').forEach((boton) => {
        const paso = Number(boton.dataset.paso);
        boton.setAttribute('aria-label', paso > 0 ? `Agregar otro ${nombre}` : cuantos === 1 ? `Quitar ${nombre}` : `Quitar un ${nombre}`);
        boton.addEventListener('click', () => {
            const donde = li.parentElement;
            cambiarCantidad(id, cuantos + paso);
            // La lista se vuelve a pintar: el foco regresa al mismo botón para poder seguir con el teclado.
            const nuevo = [...donde.children].find((r) => r.dataset.id === id)?.querySelector(`[data-paso="${paso}"]:not(:disabled)`);
            (nuevo || donde.closest('dialog, main')?.querySelector('[data-cerrar-bolsa], h1'))?.focus();
        });
    });
    li.dataset.id = id;
    return li;
}

function pintarBolsa() {
    const cuantos = Object.values(bolsa).reduce((a, b) => a + b, 0);
    document.querySelectorAll('[data-cuenta]').forEach((n) => (n.textContent = cuantos));
    document.querySelectorAll('[data-total]').forEach((n) => (n.textContent = pesos(totalBolsa())));

    document.querySelectorAll('[data-lista-bolsa]').forEach((lista) => {
        lista.replaceChildren(...Object.entries(bolsa).map(([id, n]) => renglon(id, n)));
        if (!cuantos) {
            const vacia = document.createElement('li');
            vacia.className = 'bolsa__vacia';
            vacia.textContent = 'Todavía no has escogido nada.';
            lista.append(vacia);
        }
    });
    document.querySelectorAll('[data-ir-a-pagar]').forEach((enlace) => enlace.toggleAttribute('hidden', !cuantos));

    // Cada botón dice si ese producto ya está adentro, y cuántos.
    document.querySelectorAll('[data-agregar]').forEach((boton) => {
        const { nombre } = PRODUCTOS[boton.dataset.agregar];
        const lleva = bolsa[boton.dataset.agregar];
        boton.classList.toggle('boton--puesto', Boolean(lleva));
        boton.innerHTML = lleva ? `Otro más <span class="boton__cuenta">${lleva}</span>` : 'Agregar';
        // Quien usa lector de pantalla oye de qué producto es cada botón.
        const detalle = document.createElement('span');
        detalle.className = 'oculto';
        detalle.textContent = lleva ? `, ${nombre}` : ` ${nombre} a la cosmetiquera`;
        boton.append(detalle);
    });
}

document.addEventListener('click', (evento) => {
    const boton = evento.target.closest('[data-agregar], [data-look]');
    if (boton) {
        if (boton.dataset.look) llevarLook(boton.dataset.look.split(','));
        else if (!agregar(boton.dataset.agregar)) return;

        const enBarra = document.querySelector('[data-abrir-bolsa]');
        enBarra.classList.remove('barra__bolsa--entra');
        void enBarra.offsetWidth; // obliga al navegador a empezar la animación de nuevo
        enBarra.classList.add('barra__bolsa--entra');
        return;
    }
    if (evento.target.closest('[data-abrir-bolsa]')) cajon.showModal();
    if (evento.target.closest('[data-cerrar-bolsa]') || evento.target === cajon) cajon.close();
});

pintarBolsa();
