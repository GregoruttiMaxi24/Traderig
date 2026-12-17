<script setup>
import { computed, ref } from 'vue';
import { usePolling } from '../../composables/usePolling.js';
import { getConversations } from '../../services/chat.js';
import ChatBox from './ChatBox.vue';
import ConversationList from './ConversationList.vue';
import TradeOfferCard from './TradeOfferCard.vue';

const props = defineProps({
    listUrl: { type: String, required: true },
    initialId: { type: Number, default: null },
});

const conversations = ref([]);
const selectedId = ref(props.initialId);
const loaded = ref(false);
const error = ref(false);

// La conversación elegida (null si todavía no se eligió ninguna).
const selected = computed(() => {
    const found = conversations.value.find((conversation) => conversation.id === selectedId.value);

    if (found === undefined) {
        return null;
    }

    return found;
});

//Le pide la lista a Laravel y la guarda para que la pantalla se actualice.
async function loadConversations() {
    try {
        const data = await getConversations(props.listUrl);
        conversations.value = data.conversations;
        loaded.value = true;
        error.value = false;
    } catch (e) {
        error.value = true;
    }
}

function selectConversation(id) {
    selectedId.value = id;
}

//para mobile vuelve a la lista de conversaciones
function closeConversation() {
    selectedId.value = null;
}


usePolling(loadConversations, 5000); // cambiar a useLongPolling! <--
</script>

<template>
    <div class="tr-chat-app" :class="{ 'tr-chat-has-selection': selected !== null }">
        <aside class="tr-chat-sidebar">
            <p v-if="error" class="text-danger p-3 mb-0" role="alert">
                No se pudo actualizar la lista. Vuelve a intentarlo solo.
            </p>

            <p v-if="!loaded && !error" class="text-body-secondary p-3 mb-0">Cargando conversaciones...</p>

            <ConversationList
                v-if="loaded"
                :conversations="conversations"
                :selected-id="selectedId"
                @select="selectConversation"
            />
        </aside>

        <section class="tr-chat-main">
            <p v-if="selected === null" class="tr-chat-empty">
                Elegí una conversación para ver los mensajes.
            </p>

            <template v-else>
                <header class="tr-chat-header">
                    <button type="button" class="btn btn-outline-tr btn-sm tr-chat-back" @click="closeConversation">
                        ← Conversaciones
                    </button>

                    <div>
                        <h2 class="h5 mb-0">{{ selected.other_name }}</h2>
                        <span class="tr-meta">Sobre: {{ selected.listing_title }}</span>
                    </div>
                </header>

                <TradeOfferCard :key="'offer-' + selected.id" :offer-url="selected.offer_url" />

                <ChatBox
                    :key="selected.id"
                    :messages-url="selected.messages_url"
                    :send-url="selected.send_url"
                />
            </template>
        </section>
    </div>
</template>