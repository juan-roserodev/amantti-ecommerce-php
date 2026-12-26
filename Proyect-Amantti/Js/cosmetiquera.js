/*
  La cosmetiquera de la portada. Vacía, muestra un look para empezar;
  apenas el cliente agrega algo, muestra lo que lleva y cuánto suma.
*/

const CABEN = 6; // con más de seis fotos ya no se distingue ninguna
const caja = document.querySelector('[data-cosmetiquera]');
const adentro = caja.querySelector('[data-adentro]');
const lema = caja.querySelector('[data-lema]');
const suma = caja.querySelector('[data-suma]');
const muestra = { fotos: [...adentro.children], lema: lema.textContent, suma: suma.textContent };
let antes = Object.keys(bolsa);

function foto(id) {
    const { imagen, alto } = PRODUCTOS[id];
    const img = new Image();
    img.src = imagen;
    img.alt = '';
    img.style.setProperty('--alto', alto);
    const lugar = document.createElement('span');
    // Solo cae adentro lo que acaba de entrar.
    if (!antes.includes(id)) lugar.className = 'cae';
    lugar.append(img);
    return lugar;
}

function pintarCosmetiquera() {
    const ids = Object.keys(bolsa);
    const cuantos = Object.values(bolsa).reduce((a, b) => a + b, 0);

    adentro.replaceChildren(...(cuantos ? ids.slice(-CABEN).map(foto) : muestra.fotos));
    lema.textContent = cuantos ? `En tu cosmetiquera llevas ${cuantos === 1 ? '1 producto' : `${cuantos} productos`}` : muestra.lema;
    suma.textContent = cuantos ? pesos(totalBolsa()) : muestra.suma;
    caja.querySelector('[data-look]').hidden = cuantos > 0;
    caja.querySelector('[data-pedir]').hidden = cuantos === 0;
    antes = ids;
}

document.addEventListener('bolsa:cambio', pintarCosmetiquera);
pintarCosmetiquera();
