<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import WishCard from '../Components/WishCard.vue';
import { price } from '../labels';

defineProps({ items: Array, total: Number, unpriced: Number });
const pending = ref(null);

function cancel(item) {
    router.delete(`/deseos/${item.id}/apartado`, {
        preserveScroll: true,
        onStart: () => { pending.value = item.id; },
        onFinish: () => { pending.value = null; },
    });
}
</script>

<template>
    <Head title="Mis regalos" />
    <section class="list-heading gifts-heading">
        <span class="avatar" aria-hidden="true">🎁</span>
        <div><h1>Mis regalos</h1><p>Los deseos que apartaste para tu familia.</p></div>
        <div class="total"><span>Total estimado</span><strong>{{ price(total) }}</strong><small v-if="unpriced">{{ unpriced }} {{ unpriced === 1 ? 'regalo sin precio' : 'regalos sin precio' }}</small></div>
    </section>
    <div v-if="!items.length" class="empty">
        <span aria-hidden="true">✦</span>
        <h2>Aún no has apartado regalos</h2>
        <Link class="text-link" href="/">Ver las listas de la familia</Link>
    </div>
    <div v-else class="wish-grid">
        <WishCard v-for="item in items" :key="item.id" :item="item">
            <Link class="text-link" :href="`/familia/${item.recipient.id}`">Para {{ item.recipient.name }} <span aria-hidden="true">{{ item.recipient.avatar }}</span></Link>
            <button class="secondary" :disabled="pending !== null" @click="cancel(item)">{{ pending === item.id ? 'Cancelando…' : 'Cancelar apartado' }}</button>
        </WishCard>
    </div>
</template>
