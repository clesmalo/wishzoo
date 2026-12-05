<script setup>
import { nextTick, ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import WishCard from '../Components/WishCard.vue';
import WishForm from '../Components/WishForm.vue';

defineProps({ member: Object, items: Array, isOwner: Boolean });
const page = usePage();
const editing = ref(null);
const confirming = ref(null);
const pending = ref(null);
const editor = ref(null);
let trigger;

async function openEditor(item, event) {
    trigger = event.currentTarget;
    editing.value = item ?? 'new';
    await nextTick();
    editor.value?.querySelector('input')?.focus();
}

async function closeEditor() {
    editing.value = null;
    await nextTick();
    trigger?.focus();
}

function change(method, url, item) {
    router.visit(url, {
        method, preserveScroll: true, preserveState: true,
        onStart: () => { pending.value = item.id; },
        onFinish: () => { pending.value = null; },
        onSuccess: () => { confirming.value = null; },
    });
}
</script>

<template>
    <Head :title="isOwner ? 'Mi lista' : `Lista de ${member.name}`" />
    <Link class="back text-link" href="/">Volver a familia</Link>
    <section class="list-heading" :data-color="member.color">
        <span class="avatar" aria-hidden="true">{{ member.avatar }}</span>
        <div><h1>{{ isOwner ? 'Mi lista' : `Lista de ${member.name}` }}</h1><p>{{ items.length }} {{ items.length === 1 ? 'deseo' : 'deseos' }}</p></div>
        <button v-if="isOwner" class="primary" type="button" @click="openEditor(null, $event)">Agregar deseo</button>
    </section>

    <div v-if="editing" ref="editor">
        <WishForm :key="editing.id ?? 'new'" :item="editing === 'new' ? null : editing" @close="closeEditor" />
    </div>

    <div v-if="!items.length && !editing" class="empty">
        <span aria-hidden="true">✦</span>
        <h2>{{ isOwner ? 'Tu lista está esperando su primer deseo' : 'Todavía no hay deseos' }}</h2>
    </div>

    <div v-if="items.length" class="wish-grid">
        <WishCard v-for="item in items" :key="item.id" :item="item">
            <template v-if="isOwner">
                <template v-if="confirming === item.id">
                    <strong>¿Eliminar este deseo?</strong>
                    <div class="actions">
                        <button class="danger" :disabled="pending !== null" @click="change('delete', `/deseos/${item.id}`, item)">{{ pending === item.id ? 'Eliminando…' : 'Sí, eliminar' }}</button>
                        <button class="secondary" @click="confirming = null">Cancelar</button>
                    </div>
                </template>
                <div v-else class="actions">
                    <button class="secondary" @click="openEditor(item, $event)">Editar</button>
                    <button class="quiet-danger" @click="confirming = item.id">Eliminar</button>
                </div>
            </template>
            <template v-else-if="item.reserved_by">
                <p class="reservation">Apartado por {{ item.reserved_by.id === page.props.viewer.id ? 'ti' : item.reserved_by.name }}</p>
                <button v-if="item.reserved_by.id === page.props.viewer.id" class="secondary" :disabled="pending !== null" @click="change('delete', `/deseos/${item.id}/apartado`, item)">{{ pending === item.id ? 'Cancelando…' : 'Cancelar apartado' }}</button>
            </template>
            <button v-else class="primary" :disabled="pending !== null" @click="change('post', `/deseos/${item.id}/apartado`, item)">{{ pending === item.id ? 'Apartando…' : 'Apartar regalo' }}</button>
        </WishCard>
    </div>
</template>
