<script setup>
defineProps({
    conversations: { type: Array, required: true },
    selectedId: { type: Number, default: null },
});

// Avisar al contenedor qué conversación eligió el usuario
const emit = defineEmits({
    select(id) {
        return typeof id === 'number';
    },
});

//Esto muestra la inicial del nombre para el círculo de cada conversación. (como Whatsapp, etc)
function initial(name) {
    return name.charAt(0).toUpperCase();
}
</script>



<template>
    <nav class="tr-conversations" aria-label="Conversaciones">
        <p v-if="conversations.length === 0" class="tr-conversations-empty">
            Todavía no tenés conversaciones. Los chats se abren cuando enviás o recibís una propuesta de intercambio.
        </p>

        <button
            v-for="conversation in conversations"
            :key="conversation.id"
            type="button"
            class="tr-conversation"
            :class="{ 'tr-conversation-active': conversation.id === selectedId }"
            @click="emit('select', conversation.id)"
        >
            <span class="tr-conversation-avatar">{{ initial(conversation.other_name) }}</span>

            <span class="tr-conversation-info">
                <span class="tr-conversation-name">{{ conversation.other_name }}</span>
                <span class="tr-meta tr-conversation-listing">{{ conversation.listing_title }}</span>
            </span>
        </button>
    </nav>
</template>

<!-- <style>
</style> -->