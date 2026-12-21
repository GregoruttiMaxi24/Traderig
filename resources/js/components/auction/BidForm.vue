<script setup>
import { computed, ref, watch } from 'vue';
import LoaderButton from '../form/LoaderButton.vue';

const props = defineProps({
    minIncrement: { type: Number, required: true },
    minIncrementLabel: { type: String, required: true },
    error: { type: String, default: '' },
    sending: { type: Boolean, default: false },
});

// Avisa (emite el evento) al componente padre cuánto quiere sumar la persona.
// + verificación en consola || La validación real de la puja se encarga Laravel
const emit = defineEmits({
    submit(increment) {
        return typeof increment === 'number';
    },
});

//Lo que se escribe en el campo.
const increment = ref('');

//los 3 botones rápidos con 3 opciones con el aumento mínimo de la subasta.
const quickAmounts = computed(() => [
    props.minIncrement,
    props.minIncrement * 2,
    props.minIncrement * 3,
]);

/**
 *pujar directamente el monto del botón, sin pasar por el campo de texto
 */
function sendQuick(amount) {
    emit('submit', amount);
}

/**
 * Manda al componente padre el incremento escrito, como número.
 */
function submit() {
    emit('submit', Number(increment.value));
}

//Cuando termina de enviarse una puja y no hubo error, se vacía el campo,
// y así si hay un segundo clic no suma otra vez sin querer.
watch(() => props.sending, (isSending) => {
    if (!isSending && props.error === '') {
        increment.value = '';
    }
});
</script>

<template>
    <form class="tr-bid-box" novalidate @submit.prevent="submit">
        <label for="increment" class="tr-bid-title">¿Cuánto querés sumar a la puja?</label>

        <div class="input-group input-group-lg has-validation">
            <span class="input-group-text">$</span>
            <input
                v-model="increment"
                type="text"
                id="increment"
                name="increment"
                class="form-control"
                :class="{ 'is-invalid': error }"
                :placeholder="minIncrement"
            >
            <div v-if="error" class="invalid-feedback">{{ error }}</div>
        </div>

        <p class="tr-bid-hint">Tenés que sumar como mínimo <span class="tr-price">{{ minIncrementLabel }}</span>. Los botones pujan al instante.</p>

        <div class="tr-bid-quick">
            <button
                v-for="amount in quickAmounts"
                :key="amount"
                type="button"
                class="btn btn-outline-tr tr-bid-quick-button"
                :disabled="sending"
                @click="sendQuick(amount)"
            >
                +{{ amount.toLocaleString('es-AR') }}
            </button>
        </div>

        <LoaderButton :loading="sending" class="btn-lg w-100">Pujar</LoaderButton>
    </form>
</template>