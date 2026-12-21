<script setup>
import { ref } from 'vue';
import { usePolling } from '../../composables/usePolling.js';
import { getOffer } from '../../services/chat.js';

const props = defineProps({
    offerUrl: { type: String, required: true },
});


const csrfToken = window.TradeRig.csrfToken; //Los formularios ser le pone el token CSRF (por seguridad).

const offer = ref(null);

//Para indicae si el detalle de la propuesta está desplegado
const open = ref(false);

/**
 * Se encarga de abrir o cerrar el detalle de la propuesta.
 */
function toggleOpen() {
    open.value = !open.value;
}

// Le pide la propuesta a Laravel; si no hay, queda en null y la tarjeta ni se muestra.
async function loadOffer() {
    try {
        const data = await getOffer(props.offerUrl);
        offer.value = data.offer;
    } catch (e) {
        // Si falla una consulta, se reintenta sola en 5 seg. por el polling
    }
}

//Pide la propuesta enseguida y la repite cada 5 segundos. 
usePolling(loadOffer, 5000);
</script>

<template>
    <div v-if="offer !== null" class="tr-offer-card">
        <button
            type="button"
            class="tr-offer-bar"
            :aria-expanded="open"
            aria-controls="tr-offer-details"
            @click="toggleOpen"
        >
            <span class="tr-offer-title">Propuesta de intercambio:</span>

            <span
                class="badge"
                :class="{
                    'text-bg-warning': offer.status === 'pending',
                    'text-bg-success': offer.status === 'accepted',
                    'text-bg-danger': offer.status === 'rejected',
                    'text-bg-secondary': offer.status === 'cancelled',
                }"
            >
                {{ offer.status_label }}
            </span>

            <span class="tr-offer-arrow" aria-hidden="true">{{ open ? '-' : '+' }}</span>
        </button>

        <div v-if="open" id="tr-offer-details" class="tr-offer-body">
            <ul class="list-unstyled mb-0">
                <li>
                    <strong>Ofrece: </strong>
                    <a v-if="offer.offered_title !== null" :href="offer.offered_url">{{ offer.offered_title }}</a>
                    <span v-else>Solo dinero</span>
                </li>

                <li v-if="offer.cash_label !== null">
                    <strong>Diferencia de dinero:</strong>
                    {{ offer.cash_label }} (la paga {{ offer.cash_payer }})
                </li>

                <li v-if="offer.message !== null">
                    <strong>Mensaje:</strong> {{ offer.message }}
                </li>

                <li class="tr-meta mt-1">Enviada el {{ offer.created_at_label }}</li>
            </ul>

            <div v-if="offer.can_accept || offer.can_reject || offer.can_cancel || offer.can_pay" class="d-flex gap-2 mt-3">
                <a v-if="offer.can_accept" :href="offer.accept_url" class="btn btn-accent btn-sm">Aceptar</a>

                <form v-if="offer.can_reject" method="POST" :action="offer.reject_url">
                    <input type="hidden" name="_token" :value="csrfToken">
                    <button type="submit" class="btn btn-danger btn-sm">Rechazar</button>
                </form>

                <form v-if="offer.can_cancel" method="POST" :action="offer.cancel_url">
                    <input type="hidden" name="_token" :value="csrfToken">
                    <button type="submit" class="btn btn-outline-tr btn-sm">Cancelar propuesta</button>
                </form>
                
                <button v-if="offer.can_pay" type="button" class="btn btn-accent btn-sm">Realizar pago</button>
            </div>
        </div>
    </div>
</template>