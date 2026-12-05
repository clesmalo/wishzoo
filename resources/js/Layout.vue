<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <a class="skip" href="#contenido">Saltar al contenido</a>
    <header class="topbar">
        <div class="topbar-inner">
            <Link href="/" class="brand"><span class="brand-icon" aria-hidden="true">✿</span> WishZoo</Link>
            <nav v-if="page.props.viewer" aria-label="Navegación principal">
                <Link href="/" :aria-current="page.url === '/' ? 'page' : undefined">Familia</Link>
                <Link :href="`/familia/${page.props.viewer.id}`" :aria-current="page.url === `/familia/${page.props.viewer.id}` ? 'page' : undefined">Mi lista</Link>
                <Link href="/mis-regalos" :aria-current="page.url === '/mis-regalos' ? 'page' : undefined">Mis regalos</Link>
            </nav>
            <Link v-if="page.props.viewer" href="/salir" method="post" as="button" class="signout">Salir</Link>
        </div>
    </header>

    <main id="contenido" class="shell" tabindex="-1">
        <p v-if="page.props.notice" class="notice" role="status">{{ page.props.notice }}</p>
        <p v-if="page.props.errors?.reservation" class="notice error" role="alert">{{ page.props.errors.reservation }}</p>
        <slot />
    </main>
</template>
