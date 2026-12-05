<script setup>
import { occasions, price, priorities } from '../labels';

defineProps({ item: { type: Object, required: true } });
</script>

<template>
    <article class="wish-card">
        <img v-if="item.image" :src="item.image" alt="" class="wish-photo" loading="lazy">
        <div class="wish-content">
            <div class="wish-tags">
                <span class="chip" :data-priority="item.priority">{{ priorities[item.priority] }}</span>
                <span class="chip neutral">{{ occasions[item.occasion] }}</span>
            </div>
            <h3>{{ item.name }}</h3>
            <p v-if="item.description" class="description">{{ item.description }}</p>
            <p class="item-price">{{ item.price_cents === null ? 'Sin precio estimado' : price(item.price_cents) }}</p>
            <a v-if="item.product_url" class="text-link" :href="item.product_url" target="_blank" rel="noopener noreferrer">Ver producto <span class="sr-only">(abre en otra pestaña)</span></a>
            <div class="wish-actions"><slot /></div>
        </div>
    </article>
</template>
