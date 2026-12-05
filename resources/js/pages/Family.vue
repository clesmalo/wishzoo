<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({ members: { type: Array, required: true } });
const page = usePage();
</script>

<template>
    <Head title="Familia" />
    <section class="hero">
        <div>
            <h1>Bienvenidos a <em>WishZoo</em></h1>
            <p>Una familia, ocho criaturas y muchísimas razones para consentirnos.</p>
        </div>
        <div class="hero-scene" aria-hidden="true">
            <span class="spark spark-one">✦</span><span class="spark spark-two">✧</span>
            <span class="spark spark-three">✦</span><span class="scene-gift">🎁</span>
            <span class="scene-twig">❧</span>
        </div>
    </section>

    <section class="family-section" aria-labelledby="family-title">
        <h2 id="family-title">Las listas de la familia</h2>
        <div class="family-grid">
            <Link v-for="member in members" :key="member.id" :href="`/familia/${member.id}`" class="member-card" :data-color="member.color">
                <span class="avatar" aria-hidden="true">{{ member.avatar }}</span>
                <h3>{{ member.name }}<span v-if="member.id === page.props.viewer.id" class="self-label"> · Tú</span></h3>
                <p>{{ member.wishes_count }} {{ member.wishes_count === 1 ? 'deseo' : 'deseos' }}</p>
            </Link>
        </div>
    </section>
</template>
