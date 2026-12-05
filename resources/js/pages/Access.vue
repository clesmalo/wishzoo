<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ mode: { type: String, required: true } });
const invited = computed(() => props.mode === 'invite');
const form = useForm({ username: '', code: '', password: '', password_confirmation: '' });

function submit() {
    form.post(invited.value ? '/invitacion' : '/entrar', {
        onError: () => form.reset('password', 'password_confirmation'),
    });
}
</script>

<template>
    <Head :title="invited ? 'Activar perfil' : 'Entrar'" />
    <section class="access-card">
        <div class="access-mark" aria-hidden="true">🎁</div>
        <h1>{{ invited ? 'Activa tu perfil' : 'Bienvenidos a WishZoo' }}</h1>
        <p>{{ invited ? 'Escribe tu código privado y elige una contraseña.' : 'Una familia, ocho criaturas y muchísimas razones para consentirnos.' }}</p>
        <form @submit.prevent="submit" class="stack">
            <label v-if="invited">Código de invitación
                <input v-model="form.code" name="code" autocomplete="off" autocapitalize="none" maxlength="80" required>
                <small v-if="form.errors.code" class="field-error" role="alert">{{ form.errors.code }}</small>
            </label>
            <label v-else>Usuario
                <input v-model="form.username" name="username" autocomplete="username" autocapitalize="none" maxlength="40" required>
                <small v-if="form.errors.username" class="field-error" role="alert">{{ form.errors.username }}</small>
            </label>
            <label>Contraseña
                <input v-model="form.password" name="password" type="password" :autocomplete="invited ? 'new-password' : 'current-password'" :minlength="invited ? 12 : undefined" maxlength="72" required>
                <small v-if="form.errors.password" class="field-error" role="alert">{{ form.errors.password }}</small>
            </label>
            <label v-if="invited">Confirma tu contraseña
                <input v-model="form.password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            </label>
            <button class="primary" :disabled="form.processing" type="submit">{{ form.processing ? 'Un momento…' : invited ? 'Activar perfil' : 'Entrar' }}</button>
        </form>
        <Link class="text-link" :href="invited ? '/entrar' : '/invitacion'">{{ invited ? 'Ya tengo acceso' : 'Tengo una invitación' }}</Link>
    </section>
</template>
