<script setup>
import { useForm } from '@inertiajs/vue3';
import { occasions, priorities } from '../labels';

const props = defineProps({ item: { type: Object, default: null } });
const emit = defineEmits(['close']);
const wish = props.item;
const form = useForm({
    name: wish?.name ?? '',
    description: wish?.description ?? '',
    product_url: wish?.product_url ?? '',
    price: wish?.price_cents == null ? '' : (wish.price_cents / 100).toFixed(2),
    priority: wish?.priority ?? 'nice',
    occasion: wish?.occasion ?? 'anytime',
    image: null,
    remove_image: false,
});

function submit() {
    form.transform(({ price, remove_image, ...fields }) => ({
        ...fields, price: price.trim().replace(',', '.'), remove_image: remove_image ? 1 : 0,
        ...(wish ? { _method: 'PATCH' } : {}),
    })).post(wish ? `/deseos/${wish.id}` : '/deseos', {
        forceFormData: true, preserveScroll: true, onSuccess: () => emit('close'),
    });
}
</script>

<template>
    <section class="editor" aria-labelledby="editor-title">
        <h2 id="editor-title">{{ wish ? 'Editar deseo' : 'Agregar un deseo' }}</h2>
        <form @submit.prevent="submit" class="stack">
            <label>Nombre
                <input v-model="form.name" maxlength="120" required>
                <small v-if="form.errors.name" class="field-error" role="alert">{{ form.errors.name }}</small>
            </label>
            <label>Detalles <span class="optional">(opcional)</span>
                <textarea v-model="form.description" rows="3" maxlength="2000" />
                <small v-if="form.errors.description" class="field-error" role="alert">{{ form.errors.description }}</small>
            </label>
            <div class="form-columns">
                <label>Prioridad
                    <select v-model="form.priority"><option v-for="(label, value) in priorities" :key="value" :value="value">{{ label }}</option></select>
                    <small v-if="form.errors.priority" class="field-error" role="alert">{{ form.errors.priority }}</small>
                </label>
                <label>Ocasión
                    <select v-model="form.occasion"><option v-for="(label, value) in occasions" :key="value" :value="value">{{ label }}</option></select>
                    <small v-if="form.errors.occasion" class="field-error" role="alert">{{ form.errors.occasion }}</small>
                </label>
            </div>
            <div class="form-columns">
                <label>Enlace <span class="optional">(opcional)</span>
                    <input v-model="form.product_url" type="url" maxlength="2048" placeholder="https://">
                    <small v-if="form.errors.product_url" class="field-error" role="alert">{{ form.errors.product_url }}</small>
                </label>
                <label>Precio en MXN <span class="optional">(opcional)</span>
                    <input v-model="form.price" inputmode="decimal" maxlength="10" placeholder="0.00">
                    <small v-if="form.errors.price" class="field-error" role="alert">{{ form.errors.price }}</small>
                </label>
            </div>
            <label>Foto <span class="optional">(opcional)</span>
                <input type="file" accept="image/jpeg,image/png,image/webp" @change="form.image = $event.target.files[0] ?? null">
                <small>JPG, PNG o WebP, hasta 5 MB.</small>
                <small v-if="form.errors.image" class="field-error" role="alert">{{ form.errors.image }}</small>
            </label>
            <label v-if="wish?.image" class="checkbox"><input v-model="form.remove_image" type="checkbox"> Quitar foto actual</label>
            <div class="actions">
                <button type="submit" class="primary" :disabled="form.processing">{{ form.processing ? 'Guardando…' : 'Guardar deseo' }}</button>
                <button type="button" class="secondary" :disabled="form.processing" @click="emit('close')">Cancelar</button>
            </div>
        </form>
    </section>
</template>
