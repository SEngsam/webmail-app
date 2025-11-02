// import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'  
import 'simplebar/dist/simplebar.min.css';
import BootstrapVue3 from "bootstrap-vue-3";

import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/inertia-vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { ZiggyVue } from "ziggy-js";
import { Ziggy } from "./ziggy";
import { VueEditor } from "vue2-editor"; // If using vue2-editor

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue")
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .component("vue-editor", VueEditor) 
            .use(BootstrapVue3)
            .use(ZiggyVue, Ziggy)
            .mount(el);
    },
});
