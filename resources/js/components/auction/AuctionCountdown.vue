<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    endsAt: { type: String, required: true },
});

//  etse avisa al contenedor cuando la cuenta llega a cero
const emit = defineEmits(['finished']);

const now = ref(Date.now());
let timer = null;

//  Miliseg que faltan para el cierre
const remaining = computed(() => new Date(props.endsAt) - now.value);

/**
 * Agrega un cero adelante a los números de una sola cifra: 5 -> "05".
 */
function pad(n) {                   //le puse de nombre pad porque viene de padStart - pad(rellenar)
    return String(n).padStart(2, '0');
}

//cajas con los 4 números. Si ya terminó todas muestran 00.
const parts = computed(() => {
    let ms = remaining.value;

    if (ms < 0) {
        ms = 0;
    }

    const total = Math.floor(ms / 1000);

    return {
        days: pad(Math.floor(total / 86400)),
        hours: pad(Math.floor((total % 86400) / 3600)),
        minutes: pad(Math.floor((total % 3600) / 60)),
        seconds: pad(total % 60),
    };
});

//la línea de cierre: "05/11/2026 · 21:00 hs" (como lo pusimos en el mockup de figma)
const closingText = computed(() => {
    const date = new Date(props.endsAt);

    const day = pad(date.getDate());
    const month = pad(date.getMonth() + 1);
    const hours = pad(date.getHours());
    const minutes = pad(date.getMinutes());

    return `${day}/${month}/${date.getFullYear()} · ${hours}:${minutes} hs`;
});

function tick() {
    now.value = Date.now();

    if (remaining.value <= 0) {
        clearInterval(timer);
        emit('finished');
    }
}

onMounted(() => {
    timer = setInterval(tick, 1000);
    tick();
});

onUnmounted(() => clearInterval(timer));
</script>

<template>
    <div class="tr-countdown">
        <div class="tr-countdown-boxes">
            <div class="tr-countdown-box">
                <strong>{{ parts.days }}</strong>
                <span>Días</span>
            </div>
            <div class="tr-countdown-box">
                <strong>{{ parts.hours }}</strong>
                <span>Horas</span>
            </div>
            <div class="tr-countdown-box">
                <strong>{{ parts.minutes }}</strong>
                <span>Minutos</span>
            </div>
            <div class="tr-countdown-box">
                <strong>{{ parts.seconds }}</strong>
                <span>Segundos</span>
            </div>
        </div>

        <p class="tr-countdown-close">Cierre: {{ closingText }}</p>
    </div>
</template>