import '../css/app.css';
import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import Layout from './Layout.vue';

const pages = import.meta.glob('./pages/*.vue', { eager: true });

createInertiaApp({
    title: title => title ? `${title} · WishZoo` : 'WishZoo',
    resolve(name) {
        const page = pages[`./pages/${name}.vue`].default;
        page.layout ??= Layout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#694b92' },
});
