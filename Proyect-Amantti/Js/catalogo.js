/*
  El catálogo por presupuesto: el cliente dice con cuánto cuenta y la página
  muestra lo que le alcanza, le lleva la cuenta y le dice qué más cabe.
*/

const CLAVE_TOPE = 'amantti-tope';
const buscar = (selector) => document.querySelector(selector);
const tarjetas = [...document.querySelectorAll('[data-productos] [data-id]')];
const looks = [...document.querySelectorAll('[data-total-look]')];
const parametros = new URLSearchParams(location.search);
let palabras = sinTildes(parametros.get('buscar') || '').split(/\s+/).filter(Boolean);

/* "Pestañina" y "pestanina" son lo mismo para quien busca. */
function sinTildes(texto) {
    return texto.toLowerCase().normalize('NFD').replace(/\p{Diacritic}/gu, '');
}

function escogido(nombre) {
    return buscar(`[name="${nombre}"]:checked`).value;
}

function escoger(nombre, valor) {
    const opcion = [...document.querySelectorAll(`[name="${nombre}"]`)].find((o) => o.value === String(valor));
    if (opcion) opcion.checked = true;
}

/* ["a", "b", "c"] → "a, b y c" */
function unir(nombres) {
    return nombres.join(', ').replace(/, ([^,]*)$/, ' y $1');
}

function pintarProductos(tope) {
    const categoria = escogido('categoria');
    const deEsta = tarjetas.filter((tarjeta) => {
        const texto = sinTildes(tarjeta.dataset.texto);
        return (!categoria || tarjeta.dataset.categoria === categoria) && palabras.every((palabra) => texto.includes(palabra));
    });
    const caros = deEsta.filter((tarjeta) => tope && Number(tarjeta.dataset.precio) > tope);
    const caben = deEsta.length - caros.length;
    tarjetas.forEach((tarjeta) => (tarjeta.hidden = !deEsta.includes(tarjeta) || caros.includes(tarjeta)));

    buscar('[data-cifra]').textContent = tope ? tope / 1000 : 'Todo';
    buscar('[data-mil]').hidden = !tope;
    const productos = (n) => (n === 1 ? '1 producto' : `${n} productos`);
    buscar('[data-alcanza]').textContent = !deEsta.length ? 'No encontré productos' : tope ? `Te alcanza para ${caben} de ${productos(deEsta.length)}` : `Hay ${productos(deEsta.length)}`;

    // Lo que se pasa no se esconde sin avisar.
    buscar('[data-resto]').hidden = !caros.length;
    if (caros.length) {
        const nombres = caros.map((tarjeta) => PRODUCTOS[tarjeta.dataset.id].nombre);
        buscar('[data-resto-titulo]').textContent = caros.length === 1 ? `Hay 1 que se pasa de ${pesos(tope)}` : `Hay ${caros.length} que se pasan de ${pesos(tope)}`;
        buscar('[data-resto-cuales]').textContent = caros.length > 4 ? `Empiezan en ${pesos(Number(caros[0].dataset.precio))}` : unir(nombres);
        buscar('[data-sin-tope]').textContent = caros.length === 1 ? 'Verlo' : 'Verlos también';
    }
    buscar('[data-vacio]').hidden = deEsta.length > 0;
}

function pintarCuenta(tope) {
    const total = totalBolsa();
    const queda = tope - total;
    buscar('[data-recibo]').replaceChildren(
        ...Object.entries(bolsa).map(([id, cuantos]) => {
            const { nombre, precio } = PRODUCTOS[id];
            const li = document.createElement('li');
            li.innerHTML = `<span></span><strong>${pesos(precio * cuantos)}</strong><button type="button" class="enlace">Quitar</button>`;
            li.firstElementChild.textContent = cuantos > 1 ? `${cuantos} × ${nombre}` : nombre;
            li.lastElementChild.setAttribute('aria-label', `Quitar ${nombre}`);
            li.lastElementChild.addEventListener('click', () => {
                cambiarCantidad(id, 0);
                buscar('#titulo-cuenta').focus();
            });
            return li;
        })
    );
    if (!total) {
        const vacia = document.createElement('li');
        vacia.textContent = 'Agrega algo del catálogo y aquí te hago la cuenta.';
        buscar('[data-recibo]').append(vacia);
    }

    // El semáforo siempre va con texto: el color solo no le sirve a todo el mundo.
    const luz = tope && queda < 0 ? 'roja' : tope && queda < tope * 0.15 ? 'amarilla' : 'verde';
    buscar('[data-semaforo]').dataset.semaforo = luz;
    buscar('[data-semaforo]').hidden = !tope || !total;
    buscar('[data-semaforo-texto]').textContent = queda < 0 ? `Te pasas por ${pesos(-queda)}` : queda === 0 ? 'Justo lo que tienes' : `Todavía te quedan ${pesos(queda)}`;

    // Lo más completo que se puede agregar sin pasarse
    const caben = Object.entries(PRODUCTOS)
        .filter(([id, producto]) => !bolsa[id] && producto.cantidad > 0 && producto.precio <= queda)
        .sort(([, a], [, b]) => b.precio - a.precio)
        .slice(0, 3);
    buscar('[data-cabe]').hidden = !tope || !total || !caben.length;
    buscar('[data-cabe-lista]').replaceChildren(
        ...caben.map(([id, { nombre, precio, imagen }]) => {
            const li = document.createElement('li');
            li.innerHTML = `<button type="button"><img alt=""><span><span></span><strong>${pesos(precio)}</strong></span><svg viewBox="0 0 22 22" aria-hidden="true"><path d="M11 3v16M3 11h16"/></svg></button>`;
            li.querySelector('img').src = imagen;
            li.querySelector('span span').textContent = nombre;
            li.querySelector('button').setAttribute('aria-label', `Agregar ${nombre}, ${pesos(precio)}`);
            li.querySelector('button').addEventListener('click', () => agregar(id));
            return li;
        })
    );
}

/* Los tres looks más completos que caben en el presupuesto. */
function pintarLooks(tope) {
    const caben = looks
        .filter((look) => !tope || Number(look.dataset.totalLook) <= tope)
        .sort((a, b) => b.dataset.totalLook - a.dataset.totalLook)
        .slice(0, 3);
    looks.forEach((look) => {
        look.hidden = !caben.includes(look);
        look.style.order = caben.indexOf(look);
    });
    buscar('[data-titulo-combos]').textContent = tope ? `Looks que caben en ${pesos(tope)}` : 'Looks con la cuenta hecha';
}

function pintarCatalogo() {
    const tope = Number(escogido('tope'));
    pintarProductos(tope);
    pintarCuenta(tope);
    pintarLooks(tope);
}

function cambiarTope(valor) {
    escoger('tope', valor);
    try {
        localStorage.setItem(CLAVE_TOPE, valor);
    } catch {
        // Si el navegador no deja guardar, el monto dura mientras la página esté abierta.
    }
    pintarCatalogo();
}

document.querySelectorAll('[name="tope"]').forEach((opcion) => opcion.addEventListener('change', () => cambiarTope(opcion.value)));
document.querySelectorAll('[name="categoria"]').forEach((opcion) => opcion.addEventListener('change', pintarCatalogo));
document.addEventListener('bolsa:cambio', () => pintarCuenta(Number(escogido('tope'))));
buscar('[data-sin-tope]').addEventListener('click', () => {
    cambiarTope(0);
    buscar('[name="tope"]:checked').focus();
});
buscar('[data-quitar-busqueda]').addEventListener('click', () => {
    palabras = [];
    buscar('[data-busqueda]').hidden = true;
    buscar('.buscador input').value = '';
    history.replaceState(null, '', location.pathname);
    pintarCatalogo();
});

// Lo que viene en la dirección (?categoria=3, ?buscar=labial) y el último monto escogido
escoger('categoria', parametros.get('categoria') || '');
if (palabras.length) {
    buscar('[data-buscado]').textContent = parametros.get('buscar').trim();
    buscar('[data-busqueda]').hidden = false;
}
try {
    // Al llegar buscando algo o por una categoría se ve todo; si no, el monto que se usó la última vez.
    if (!location.search) escoger('tope', localStorage.getItem(CLAVE_TOPE) ?? 0);
} catch {
    // sin permiso para leer lo guardado: se empieza sin tope
}
pintarCatalogo();
