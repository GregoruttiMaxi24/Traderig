/**
 * Obtiene el estado de la subasta aislando la lógica de fetch de los componentes
 * (Así los componentes no conocen el fetch ni la forma de la respuesta)
 * 
 * @param {string} url - Endpoint de la API.
 */
export async function getAuctionState(url) {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw new Error('No se pudo leer el estado de la subasta');
    }

    return response.json();
}

/**
 * Envía una puja a Laravel. Se manda cuánto se quiere SUMAR al precio actual (el incremento).
 * Si algo falla (incremento bajo, subasta cerrada, etc.) tira un Error con el mensaje que devolvió el servidor.
 */
export async function placeBid(url, increment) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.TradeRig.csrfToken, //se pone por el @CSRF que está en el formulario
        },
        body: JSON.stringify({ increment }),
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        let message = 'No se pudo registrar la puja.';

        if (data.errors && data.errors.increment) {
            message = data.errors.increment[0];
        } else if (data.message) {
            message = data.message;
        }

        throw new Error(message);
    }

    return data;
}